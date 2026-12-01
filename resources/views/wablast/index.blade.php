@extends('layouts.admin')

@section('content')
<style>
    .wa-header-banner {
        background: linear-gradient(135deg, #075E54 0%, #128C7E 100%);
        color: #FFFFFF;
        border-radius: 16px 16px 0 0;
        padding: 18px 24px;
    }

    .wa-phone-frame {
        background: #EFEAE2;
        background-image: radial-gradient(#D1C7B8 0.8px, transparent 0.8px);
        background-size: 16px 16px;
        border-radius: 18px;
        border: 1px solid #CBD5E1;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }

    .wa-phone-topbar {
        background: #075E54;
        color: #FFFFFF;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .wa-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #25D366;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #FFFFFF;
        font-size: 1.1rem;
    }

    .wa-chat-area {
        padding: 20px 18px;
        min-height: 265px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .wa-bubble {
        background: #D9FDD3;
        color: #111B21;
        border-radius: 12px 12px 2px 12px;
        padding: 12px 15px;
        font-size: 0.85rem;
        line-height: 1.5;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        max-width: 94%;
        align-self: flex-end;
        white-space: pre-line;
    }

    .wa-meta {
        font-size: 0.7rem;
        color: #667781;
        text-align: right;
        margin-top: 6px;
    }

    .saved-status-box {
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        border-left: 5px solid #16A34A;
        border-radius: 14px;
        padding: 18px 22px;
    }
</style>

<div class="page-header-box">
    <div>
        <h1 class="page-title">Notifikasi Jadwal Layanan (WhatsApp Blast)</h1>
        <p class="page-subtitle">Kirim pengingat jadwal pemeriksaan langsung ke WhatsApp pasien & catat ke database riwayat</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('wablast.riwayat') }}" class="btn btn-outline-primary">
            <i class="fas fa-history me-1"></i> Riwayat & Monitoring Pasien
            <span class="badge bg-primary ms-1">{{ $totalRiwayat ?? 0 }}</span>
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Form Pengiriman -->
    <div class="col-lg-7">
        <div class="modern-card p-0 overflow-hidden mb-0 h-100" style="border-radius: 16px; border-bottom: 1px solid #E2E8F0;">
            <div class="wa-header-banner d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold"><i class="fab fa-whatsapp me-2"></i>Formulir Kirim Notifikasi Pasien</h5>
                    <small class="opacity-75">Klik Kirim untuk langsung membuka WhatsApp & menyimpan riwayat</small>
                </div>
                <button type="button" id="fillDummyBtn" class="btn btn-sm btn-light text-success fw-bold">
                    <i class="fas fa-magic me-1"></i> Isi Contoh Data
                </button>
            </div>

            <div class="p-4">
                <form id="waSendForm" action="{{ route('wablast.send') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-bold text-muted">Nomor WhatsApp Pasien</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-phone text-success"></i></span>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="081234567890" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="cabangSelect" class="form-label small fw-bold text-muted">Unit Rumah Sakit (Pengirim)</label>
                            <select id="cabangSelect" name="cabang" class="form-select">
                                <option value="RSU Queen Latifa Yogyakarta">RSU Queen Latifa Yogyakarta</option>
                                <option value="RSU Queen Latifa Kulon Progo">RSU Queen Latifa Kulon Progo</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-bold text-muted">Nama Lengkap Pasien</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-primary"></i></span>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Ahsanu Nadiyya" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="appointment_date" class="form-label small fw-bold text-muted">Tanggal & Jam Jadwal Periksa</label>
                            <input type="datetime-local" class="form-control" id="appointment_date" name="appointment_date" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small text-muted">
                            <i class="fas fa-external-link-alt text-success me-1"></i> Langsung terhubung ke WhatsApp Web / Aplikasi WA
                        </span>
                        <button type="submit" class="btn btn-success px-4 py-2">
                            <i class="fab fa-whatsapp me-2"></i> Kirim Pesan WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Live Preview WhatsApp -->
    <div class="col-lg-5">
        <div class="wa-phone-frame h-100 d-flex flex-column">
            <div class="wa-phone-topbar">
                <div class="wa-avatar"><i class="fas fa-hospital"></i></div>
                <div>
                    <div class="fw-bold" style="font-size: 0.92rem;">RSU Queen Latifa <i class="fas fa-check-circle text-info ms-1" style="font-size: 0.75rem;"></i></div>
                    <div style="font-size: 0.72rem; opacity: 0.85;" id="previewRecipient">Penerima: Belum diisi</div>
                </div>
            </div>

            <div class="wa-chat-area flex-grow-1">
                <div class="wa-bubble">
                    <div id="messagePreview">Halo Bapak/Ibu <strong>[Nama Pasien]</strong>,

Mengingatkan jadwal pemeriksaan Anda di <strong>RSU Queen Latifa Yogyakarta</strong> pada:
📅 <strong>[Tanggal & Jam]</strong>

Mohon hadir 30 menit sebelum jadwal pelayanan untuk proses verifikasi antrean JKN/BPJS. Terima kasih.</div>
                    <div class="wa-meta">Baru saja <i class="fas fa-check-double text-primary ms-1"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BANNER PENUH MENTOK KIRI-KANAN DI BAWAH FORM & PREVIEW -->
@if(session('saved_notification'))
    @php $saved = session('saved_notification'); @endphp
    <div class="saved-status-box shadow-sm w-100 mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold text-success mb-1">
                    <i class="fas fa-check-circle me-1"></i> Data Pengiriman Berhasil Disimpan ke Database Riwayat!
                </h6>
                <p class="small text-dark mb-0">
                    Notifikasi jadwal periksa untuk pasien <strong>{{ $saved['name'] }}</strong> (<code>{{ $saved['phone'] }}</code>) di <strong>{{ $saved['cabang'] }}</strong> pada <strong>{{ $saved['jadwal'] }}</strong> telah tercatat di log monitoring sistem.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $saved['wa_url'] }}" target="_blank" class="btn btn-outline-success">
                    <i class="fab fa-whatsapp me-1"></i> Buka Ulang Chat WA
                </a>
                <a href="{{ route('wablast.riwayat') }}" class="btn btn-primary">
                    <i class="fas fa-list-alt me-1"></i> Buka Halaman Riwayat & Monitoring
                </a>
            </div>
        </div>
    </div>
@else
    <div class="mt-4 p-3 px-4 rounded-4 bg-white border shadow-sm w-100 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="small text-muted">
            <i class="fas fa-database text-primary me-2"></i> Semua pesan yang dikirim otomatis tercatat pada menu <strong>Riwayat & Monitoring WA</strong> (Reminder H-5 menit, konfirmasi hadir, & penanganan keterlambatan).
        </div>
        <a href="{{ route('wablast.riwayat') }}" class="btn btn-outline-primary">
            Lihat Semua Riwayat ({{ $totalRiwayat ?? 0 }}) <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
@endif

<script>
    const phoneInput = document.getElementById('phone');
    const nameInput = document.getElementById('name');
    const dateInput = document.getElementById('appointment_date');
    const cabangSelect = document.getElementById('cabangSelect');
    const previewBox = document.getElementById('messagePreview');
    const previewRecipient = document.getElementById('previewRecipient');

    function normalizePhoneJS(raw) {
        let clean = raw.replace(/[^0-9]/g, '');
        if (clean.startsWith('0')) {
            clean = '62' + clean.substring(1);
        }
        return clean;
    }

    function formatDateIndoJS(dtValue) {
        if (!dtValue) return '[Tanggal & Jam]';
        const d = new Date(dtValue);
        if (isNaN(d.getTime())) return dtValue.replace('T', ' pukul ') + ' WIB';
        const tgl = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        const jam = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false }).replace('.', ':');
        return `${tgl} pukul ${jam} WIB`;
    }

    function buildPlainMessage() {
        const nama = nameInput.value.trim() || '[Nama Pasien]';
        const rs = cabangSelect.value;
        const tgl = formatDateIndoJS(dateInput.value);
        return `Halo Bapak/Ibu ${nama},\n\nMengingatkan jadwal pemeriksaan Anda di *${rs}* pada:\n📅 *${tgl}*\n\nMohon hadir 30 menit sebelum jadwal pelayanan untuk proses verifikasi antrean JKN/BPJS. Terima kasih.`;
    }

    function updatePreview() {
        const nama = nameInput.value.trim() || '[Nama Pasien]';
        const hp = phoneInput.value.trim() || 'Belum diisi';
        const rs = cabangSelect.value;
        const tgl = formatDateIndoJS(dateInput.value);

        previewRecipient.textContent = `Kepada: ${nama} (${hp})`;
        previewBox.innerHTML = `Halo Bapak/Ibu <strong>${nama}</strong>,\n\nMengingatkan jadwal pemeriksaan Anda di <strong>${rs}</strong> pada:\n📅 <strong>${tgl}</strong>\n\nMohon hadir 30 menit sebelum jadwal pelayanan untuk proses verifikasi antrean JKN/BPJS. Terima kasih.`;
    }

    phoneInput.addEventListener('input', updatePreview);
    nameInput.addEventListener('input', updatePreview);
    dateInput.addEventListener('input', updatePreview);
    cabangSelect.addEventListener('change', updatePreview);

    document.getElementById('fillDummyBtn').addEventListener('click', function () {
        phoneInput.value = '082178253252';
        nameInput.value = 'Ahsanu Nadiyya';
        const now = new Date();
        now.setMinutes(now.getMinutes() + 4 - now.getTimezoneOffset());
        dateInput.value = now.toISOString().slice(0, 16);
        updatePreview();
    });

    document.getElementById('waSendForm').addEventListener('submit', function () {
        const targetPhone = normalizePhoneJS(phoneInput.value);
        const textMsg = buildPlainMessage();
        if (targetPhone) {
            const waUrl = `https://api.whatsapp.com/send?phone=${targetPhone}&text=${encodeURIComponent(textMsg)}`;
            window.open(waUrl, '_blank');
        }
    });

    const isAutoGatewayActive = {{ !empty(env('FONNTE_TOKEN')) ? 'true' : 'false' }};

    document.getElementById('waSendForm').addEventListener('submit', function () {
        if (isAutoGatewayActive) return; // Langsung kirim otomatis di backend tanpa pindah ke WA!

        const targetPhone = normalizePhoneJS(phoneInput.value);
        const textMsg = buildPlainMessage();
        if (targetPhone) {
            const waUrl = `https://api.whatsapp.com/send?phone=${targetPhone}&text=${encodeURIComponent(textMsg)}`;
            window.open(waUrl, '_blank');
        }
    });
</script>
@endsection