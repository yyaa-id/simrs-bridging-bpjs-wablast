<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && session('2fa_verified')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = strtolower(trim($request->email));
        $throttleKey = Str::transliterate($email . '|' . $request->ip());

        // Proteksi Brute-Force: Maksimal 5x percobaan gagal dalam 15 menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->recordAudit(null, $email, 'LOGIN_LOCKED', 'BLOCKED', $request, "Akun dikunci sementara karena terlalu banyak percobaan gagal ({$seconds} detik).");
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login gagal. Coba lagi dalam " . ceil($seconds / 60) . " menit.",
            ])->onlyInput('email');
        }

        // Validasi Domain Resmi Rumah Sakit
        if (!str_ends_with($email, '@queenlatifa.id')) {
            RateLimiter::hit($throttleKey, 900);
            $this->recordAudit(null, $email, 'UNAUTHORIZED_DOMAIN', 'BLOCKED', $request, 'Percobaan masuk menggunakan email di luar domain resmi @queenlatifa.id.');
            return back()->withErrors([
                'email' => 'Akses ditolak! Hanya email resmi domain @queenlatifa.id yang diizinkan.',
            ])->onlyInput('email');
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey, 900);
            $this->recordAudit($user?->id, $email, 'LOGIN_FAILED', 'WARNING', $request, 'Kombinasi email atau kata sandi salah.');
            return back()->withErrors([
                'email' => 'Email atau kata sandi admin tidak valid.',
            ])->onlyInput('email');
        }

        if (!$user->is_active || $user->role !== 'admin') {
            $this->recordAudit($user->id, $email, 'INACTIVE_ACCOUNT', 'BLOCKED', $request, 'Akun berstatus nonaktif atau bukan administrator.');
            return back()->withErrors([
                'email' => 'Akun ini telah dinonaktifkan oleh Administrator Utama.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Jika 2FA aktif, buat kode OTP 6 digit dan tahan sesi di halaman verifikasi 2FA
        if ($user->two_factor_enabled) {
            $request->session()->put('2fa_verified', false);
            $otp = (string) random_int(100000, 999999);

            $user->update([
                'otp_code' => Hash::make($otp),
                'otp_expires_at' => now()->addMinutes(5),
            ]);

            $deliveryInfo = $this->sendOtpToAdmin($user, $otp);
            $this->recordAudit($user->id, $user->email, 'OTP_SENT', 'SUCCESS', $request, "Kode OTP 2FA dikirim ({$deliveryInfo}).");

            return redirect()->route('2fa.index')
                ->with('otp_info', $deliveryInfo)
                ->with('dev_otp', app()->environment('local') ? $otp : null);
        }

        $request->session()->put('2fa_verified', true);
        $user->update(['last_login_at' => now(), 'last_login_ip' => $request->ip()]);
        $this->recordAudit($user->id, $user->email, 'LOGIN_SUCCESS', 'SUCCESS', $request, 'Admin berhasil masuk ke dashboard.');

        return redirect()->intended('/dashboard');
    }

    public function show2FA()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (session('2fa_verified')) {
            return redirect()->route('dashboard');
        }
        return view('auth.two-factor', ['user' => Auth::user()]);
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->otp_code || !$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            $this->recordAudit($user->id, $user->email, 'OTP_EXPIRED', 'WARNING', $request, 'Kode OTP 2FA sudah kedaluwarsa.');
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.']);
        }

        if (!Hash::check($request->otp, $user->otp_code)) {
            $this->recordAudit($user->id, $user->email, 'OTP_INVALID', 'WARNING', $request, 'Admin memasukkan kode OTP 2FA yang salah.');
            return back()->withErrors(['otp' => 'Kode OTP 6 digit tidak sesuai.']);
        }

        // Lolos 2FA
        $user->update([
            'otp_code' => null,
            'otp_expires_at' => null,
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->put('2fa_verified', true);
        $this->recordAudit($user->id, $user->email, 'LOGIN_SUCCESS_2FA', 'SUCCESS', $request, 'Verifikasi 2FA berhasil. Admin masuk ke sistem.');

        return redirect()->intended('/dashboard');
    }

    public function resend2FA(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        $deliveryInfo = $this->sendOtpToAdmin($user, $otp);
        $this->recordAudit($user->id, $user->email, 'OTP_RESENT', 'SUCCESS', $request, "Kirim ulang OTP 2FA ({$deliveryInfo}).");

        return back()
            ->with('otp_info', $deliveryInfo)
            ->with('dev_otp', app()->environment('local') ? $otp : null);
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->recordAudit($user->id, $user->email, 'LOGOUT', 'SUCCESS', $request, 'Admin keluar dari sistem (Logout).');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function sendOtpToAdmin(User $user, string $otp): string
    {
        $fonnteToken = env('FONNTE_TOKEN');
        if (!empty($fonnteToken) && !empty($user->phone)) {
            try {
                $client = new \GuzzleHttp\Client(['timeout' => 4]);
                $client->post('https://api.fonnte.com/send', [
                    'headers' => ['Authorization' => $fonnteToken],
                    'form_params' => [
                        'target' => $user->phone,
                        'message' => "🔐 *KODE VERIFIKASI 2FA RSU QUEEN LATIFA*\n\nKode OTP Admin Anda: *{$otp}*\nBerlaku selama 5 menit. Jangan berikan kode ini kepada siapa pun.",
                    ],
                ]);
                return "Terkirim via WhatsApp ke {$user->phone}";
            } catch (\Exception $e) {
                // fallback ke mode lokal
            }
        }

        return 'Mode Keamanan Lokal (OTP aktif selama 5 menit)';
    }

    private function recordAudit($userId, string $email, string $action, string $status, Request $request, string $description): void
    {
        DB::table('admin_audit_logs')->insert([
            'user_id' => $userId,
            'email' => $email,
            'action' => $action,
            'status' => $status,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'description' => $description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}