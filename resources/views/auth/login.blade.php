<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — RSU Queen Latifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #092247;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-image: radial-gradient(circle at 15% 20%, rgba(2, 132, 199, 0.25) 0%, transparent 45%),
                              radial-gradient(circle at 85% 80%, rgba(245, 158, 11, 0.15) 0%, transparent 45%);
        }

        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 960px;
            background: #FFFFFF;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
        }

        .auth-banner {
            flex: 1.05;
            background: linear-gradient(155deg, #0B2A59 0%, #0F346B 55%, #0284C7 100%);
            color: #FFFFFF;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-banner::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            top: -70px;
            right: -70px;
        }

        .security-badge-item {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            backdrop-filter: blur(6px);
        }

        .security-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.2);
            color: #FBBF24;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .auth-form-side {
            flex: 1;
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control {
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #CBD5E1;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: #0284C7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.14);
        }

        .input-group-text {
            border-radius: 12px;
            border-color: #CBD5E1;
            background-color: #F8FAFC;
            color: #64748B;
        }

        .btn-login {
            background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            color: #FFFFFF;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.35);
            color: #FFFFFF;
        }

        @media (max-width: 767.98px) {
            .auth-banner { display: none; }
            .auth-form-side { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- Panel Kiri: Informasi Sistem & Standar Keamanan RS -->
        <div class="auth-banner">
            <div>
                <div class="d-inline-flex align-items-center bg-white rounded-4 px-3 py-2 mb-4 shadow-sm">
                    <img src="{{ asset('dist/img/logoqlheader.png') }}" alt="RSU Queen Latifa" style="height: 36px; object-fit: contain;">
                </div>
                <h3 class="fw-bold mb-2" style="line-height: 1.3;">Sistem Monitoring Antrean & Bridging BPJS</h3>
                <p class="small opacity-75 mb-4">
                    Pusat kendali integrasi JKN, pelacakan Task ID 1–5, dan notifikasi WhatsApp Blast pasien untuk unit Yogyakarta & Kulon Progo.
                </p>

                <div class="security-badge-item">
                    <div class="security-icon"><i class="fas fa-building-shield"></i></div>
                    <div>
                        <div class="fw-bold small">Akses Tertutup Domain RS</div>
                        <div style="font-size: 0.75rem; opacity: 0.8;">Hanya akun terverifikasi <code>@queenlatifa.id</code></div>
                    </div>
                </div>

                <div class="security-badge-item">
                    <div class="security-icon"><i class="fas fa-key"></i></div>
                    <div>
                        <div class="fw-bold small">Autentikasi 2 Faktor (2FA OTP)</div>
                        <div style="font-size: 0.75rem; opacity: 0.8;">Verifikasi 6-digit kode keamanan setiap sesi masuk</div>
                    </div>
                </div>

                <div class="security-badge-item mb-0">
                    <div class="security-icon"><i class="fas fa-clipboard-list"></i></div>
                    <div>
                        <div class="fw-bold small">Pencatatan Jejak Audit</div>
                        <div style="font-size: 0.75rem; opacity: 0.8;">Setiap aktivitas login & perubahan data terekam otomatis</div>
                    </div>
                </div>
            </div>

            <div class="small opacity-75 pt-4 border-top border-white border-opacity-10">
                &copy; {{ date('Y') }} Instalasi IT & SIMRS — RSU Queen Latifa
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="auth-form-side">
            <div class="mb-4">
                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-2 fw-semibold">
                    <i class="fas fa-lock me-1"></i> Portal Administrator
                </span>
                <h4 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h4>
                <p class="small text-muted mb-0">Silakan masuk menggunakan kredensial petugas IT / Admisi</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small rounded-3 py-2 px-3 d-flex align-items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Email Resmi Petugas</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@queenlatifa.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="input-group-text" id="togglePassword" style="cursor: pointer;" title="Tampilkan / Sembunyikan Sandi">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat perangkat ini</label>
                    </div>
                    <span class="small text-muted"><i class="fas fa-shield-alt text-success me-1"></i>2FA Aktif</span>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Lanjut ke Verifikasi 2FA <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
</body>
</html>