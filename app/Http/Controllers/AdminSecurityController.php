<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSecurityController extends Controller
{
    public function index()
    {
        $currentAdmin = Auth::user();
        $admins = User::orderBy('created_at', 'asc')->get();
        $auditLogs = DB::table('admin_audit_logs')
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        return view('security.index', compact('currentAdmin', 'admins', 'auditLogs'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'min:8', 'confirmed'],
        ]);

        $phone = $request->phone ? preg_replace('/[^0-9]/', '', $request->phone) : null;
        if ($phone && str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $data = [
            'name' => $request->name,
            'phone' => $phone,
            'two_factor_enabled' => $request->boolean('two_factor_enabled'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        DB::table('admin_audit_logs')->insert([
            'user_id' => $user->id,
            'email' => $user->email,
            'action' => 'SETTINGS_UPDATED',
            'status' => 'SUCCESS',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'description' => 'Admin memperbarui pengaturan keamanan profil / 2FA.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Pengaturan keamanan akun admin berhasil diperbarui.');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email', 'ends_with:@queenlatifa.id'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'min:8'],
        ], [
            'email.ends_with' => 'Email admin baru wajib menggunakan domain resmi @queenlatifa.id.',
        ]);

        $phone = $request->phone ? preg_replace('/[^0-9]/', '', $request->phone) : null;
        if ($phone && str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $newAdmin = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'role' => 'admin',
            'phone' => $phone,
            'is_active' => true,
            'two_factor_enabled' => true,
            'password' => Hash::make($request->password),
        ]);

        DB::table('admin_audit_logs')->insert([
            'user_id' => Auth::id(),
            'email' => Auth::user()->email,
            'action' => 'ADMIN_CREATED',
            'status' => 'SUCCESS',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'description' => "Menambahkan akun admin resmi baru: {$newAdmin->email}",
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Akun admin resmi {$newAdmin->email} berhasil ditambahkan.");
    }

    public function toggleStatus(Request $request, $id)
    {
        $target = User::findOrFail($id);
        if ($target->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang aktif.');
        }

        $target->update(['is_active' => !$target->is_active]);
        $statusText = $target->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        DB::table('admin_audit_logs')->insert([
            'user_id' => Auth::id(),
            'email' => Auth::user()->email,
            'action' => 'ADMIN_STATUS_CHANGED',
            'status' => 'WARNING',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'description' => "Akun {$target->email} {$statusText}.",
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Akses akun {$target->email} berhasil {$statusText}.");
    }
}