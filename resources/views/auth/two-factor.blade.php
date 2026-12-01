<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2FA Admin — RSU Queen Latifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #092247 0%, #0F346B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .otp-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 36px 32px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .otp-input {
            letter-spacing: 0.55em;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            padding: 12px;
        }
    </style>
</head>
<body>
    <div class="otp-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary mb-3" style="width: 56px; height: 56px; font-size: 1.4rem;">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Verifikasi Keamanan 2 Faktor (2FA)</h5>
            <p class="small text-muted mb-0">Akun terdeteksi: <strong>{{ $user->email }}</strong></p>
        </div>

        @if(session('otp_info'))
            <div class="alert alert-info small rounded-3 py-2">
                <i class="fas fa-info-circle me-1"></i> {{ session('otp_info') }}
                @if(session('dev_otp'))
                    <div class="mt-1 pt-1 border-top border-info-subtle">
                        <strong>Kode OTP Testing Lokal:</strong> <span class="badge bg-dark fs-6">{{ session('dev_otp') }}</span>
                    </div>
                @endif
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small rounded-3 py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('2fa.verify') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Masukkan 6 Digit Kode OTP</label>
                <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" class="form-control otp-input rounded-3" placeholder="••••••" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3" style="background: #0284C7; border: none;">
                <i class="fas fa-check-circle me-1"></i> Verifikasi & Masuk Dashboard
            </button>
        </form>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <form action="{{ route('2fa.resend') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0 fw-semibold">
                    <i class="fas fa-rotate-right me-1"></i> Kirim Ulang OTP
                </button>
            </form>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0">
                    Batal & Keluar
                </button>
            </form>
        </div>
    </div>
</body>
</html>