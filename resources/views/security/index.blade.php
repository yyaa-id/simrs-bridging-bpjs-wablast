@extends('layouts.admin')

@section('content')
<div class="page-header-box">
    <div>
        <h1 class="page-title">Pengaturan Keamanan Admin & Audit Trail</h1>
        <p class="page-subtitle">Kontrol akses berbasis domain @queenlatifa.id, autentikasi 2FA, dan log aktivitas masuk sistem</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
            <i class="fas fa-user-shield me-1"></i> Sesi Aktif: <strong>{{ $currentAdmin->email }}</strong>
        </span>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any() || session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') ?? $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4 mb-4">
    <!-- Pengaturan Akun Admin yang Sedang Login -->
    <div class="col-lg-6">
        <div class="modern-card h-100" style="border-radius: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 20px;">
            <h6 class="fw-bold mb-3" style="color: #0B2A59;"><i class="fas fa-id-badge text-primary me-2"></i>Profil & Keamanan 2FA Saya</h6>
            <form action="{{ route('security.profile') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Email Admin (Terkunci Domain Resmi)</label>
                    <input type="text" class="form-control bg-light" value="{{ $currentAdmin->email }}" readonly>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Nama Petugas</label>
                        <input type="text" name="name" class="form-control" value="{{ $currentAdmin->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">No. WhatsApp Penerima OTP 2FA</label>
                        <input type="text" name="phone" class="form-control" value="{{ $currentAdmin->phone }}" placeholder="082178253252">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi">
                    </div>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="two_factor_enabled" value="1" id="switch2fa" {{ $currentAdmin->two_factor_enabled ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="switch2fa">Wajibkan Verifikasi 2 Faktor (OTP 6-Digit) saat Login</label>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Pengaturan Keamanan
                </button>
            </form>
        </div>
    </div>

    <!-- Manajemen Daftar Admin Resmi RS -->
    <div class="col-lg-6">
        <div class="modern-card h-100" style="border-radius: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: #0B2A59;"><i class="fas fa-users-cog text-warning me-2"></i>Daftar Akun Admin Terotorisasi</h6>
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="fas fa-user-plus me-1"></i> Tambah Admin
                </button>
            </div>

            <div class="table-responsive" style="max-height: 270px; overflow-y: auto !important;">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Admin & Email</th>
                            <th class="text-center">2FA</th>
                            <th class="text-center">Login Terakhir</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $adm)
                            <tr>
                                <td>
                                    <div class="fw-bold small">{{ $adm->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $adm->email }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $adm->two_factor_enabled ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $adm->two_factor_enabled ? 'Aktif' : 'Off' }}
                                    </span>
                                </td>
                                <td class="text-center small text-muted">
                                    {{ $adm->last_login_at ? $adm->last_login_at->format('d/m/Y H:i') : 'Belum pernah' }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('security.toggle', $adm->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $adm->is_active ? 'btn-success' : 'btn-outline-danger' }}" style="font-size: 0.72rem; padding: 3px 8px;">
                                            {{ $adm->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Log Audit Keamanan & Percobaan Masuk -->
<div class="modern-card" style="padding-bottom: 16px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color: #0B2A59;"><i class="fas fa-clipboard-check text-danger me-2"></i>Jejak Audit Keamanan & Riwayat Autentikasi (100 Terakhir)</h6>
    </div>
    <div class="table-responsive" style="max-height: 360px; overflow-y: auto !important;">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu</th>
                    <th style="width: 210px;">Email</th>
                    <th class="text-center" style="width: 140px;">Status</th>
                    <th>Keterangan Aktivitas</th>
                    <th style="width: 130px;">Alamat IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                    <tr>
                        <td class="small">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i:s') }}</td>
                        <td class="small fw-semibold">{{ $log->email }}</td>
                        <td class="text-center">
                            @if($log->status === 'SUCCESS')
                                <span class="badge bg-success">{{ $log->action }}</span>
                            @elseif($log->status === 'WARNING')
                                <span class="badge bg-warning text-dark">{{ $log->action }}</span>
                            @else
                                <span class="badge bg-danger">{{ $log->action }}</span>
                            @endif
                        </td>
                        <td class="small">{{ $log->description }}</td>
                        <td class="small font-monospace text-muted">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada catatan aktivitas keamanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Admin Baru -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-user-shield me-2"></i>Tambah Akun Admin Resmi RS</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('security.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap Petugas</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Resmi (@queenlatifa.id)</label>
                        <input type="email" name="email" class="form-control" placeholder="nama.petugas@queenlatifa.id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor WhatsApp (Untuk OTP 2FA)</label>
                        <input type="text" name="phone" class="form-control" placeholder="081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kata Sandi Awal</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Akun Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection