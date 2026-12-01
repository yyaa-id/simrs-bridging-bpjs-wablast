<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdminAnd2FA
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 1. Blokir keras jika bukan role admin, akun nonaktif, atau bukan domain resmi RS
        if ($user->role !== 'admin' || !$user->is_active || !str_ends_with(strtolower($user->email), '@queenlatifa.id')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akses ditolak. Hanya akun Admin resmi @queenlatifa.id yang diizinkan.',
            ]);
        }

        // 2. Wajib lolos verifikasi 2FA sebelum masuk ke halaman mana pun
        if ($user->two_factor_enabled && !$request->session()->get('2fa_verified', false)) {
            return redirect()->route('2fa.index');
        }

        return $next($request);
    }
}