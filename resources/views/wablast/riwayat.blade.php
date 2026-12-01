@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

<style>
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .action-btn-group .btn {
        padding: 5px 10px;
        font-size: 0.78rem;
        border-radius: 8px;
        white-space: nowrap;
    }
</style>

<div class="page-header-box">
    <div>
        <h1 class="page-title">Riwayat & Monitoring Kedatangan Pasien (WA Blast)</h1>
        <p class="page-subtitle">Pantau pasien yang belum hadir, kirim reminder H-5 menit, atau terapkan tindakan keterlambatan</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('wablast.index') }}" class="btn btn-success">
            <i class="fab fa-whatsapp me-1"></i> Kirim Pesan WA Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="modern-card">
    <div class="table-responsive">
        <table id="wa_riwayat_table" class="table table-hover table-bordered align-middle w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 48px;">No</th>
                    <th style="min-width: 190px;">Pasien & Nomor WA</th>
                    <th style="min-width: 175px;">Unit Rumah Sakit</th>
                    <th class="text-center" style="min-width: 175px;">Jadwal Periksa</th>
                    <th class="text-center" style="min-width: 150px;">Status Kedatangan</th>
                    <th style="min-width: 180px;">Tindakan / Catatan</th>
                    <th class="text-center" style="min-width: 310px;">Aksi Monitoring</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $index => $log)
                    @php
                        $jadwal = \Carbon\Carbon::parse($log->appointment_date);
                        $sekarang = \Carbon\Carbon::now();
                        $selisihMenit = $sekarang->diffInMinutes($jadwal, false);
                        $isTerlambatWaktu = $selisihMenit < 0 && $log->status_kedatangan === 'Belum Datang';
                        $isMendekati5Menit = $selisihMenit >= 0 && $selisihMenit <= 5 && $log->status_kedatangan === 'Belum Datang';
                    @endphp
                    <tr>
                        <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $log->name }}</div>
                            <div class="small text-muted mt-1">
                                <i class="fab fa-whatsapp text-success me-1"></i>{{ $log->phone }}
                            </div>
                        </td>
                        <td class="small fw-medium text-secondary">{{ $log->cabang }}</td>
                        <td class="text-center">
                            <div class="fw-semibold text-dark">{{ $jadwal->format('d M Y, H:i') }} WIB</div>
                            @if($log->status_kedatangan === 'Belum Datang')
                                @if($isTerlambatWaktu)
                                    <span class="badge bg-danger mt-1">Terlambat {{ abs($selisihMenit) }} menit</span>
                                @elseif($isMendekati5Menit)
                                    <span class="badge bg-warning text-dark mt-1">⏰ {{ $selisihMenit }} menit lagi</span>
                                @else
                                    <span class="badge bg-info-subtle text-info border border-info-subtle mt-1">Menunggu Jadwal</span>
                                @endif
                            @endif
                        </td>
                        <td class="text-center">
                            @if($log->status_kedatangan === 'Hadir')
                                <span class="badge bg-success px-3 py-1"><i class="fas fa-check me-1"></i> Sudah Hadir</span>
                            @elseif($log->status_kedatangan === 'Terlambat')
                                <span class="badge bg-danger px-3 py-1"><i class="fas fa-clock me-1"></i> Terlambat</span>
                            @elseif($log->status_kedatangan === 'Dijadwal Ulang')
                                <span class="badge bg-warning text-dark px-3 py-1"><i class="fas fa-calendar-alt me-1"></i> Dijadwal Ulang</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border px-3 py-1">Belum Datang</span>
                            @endif

                            @if($log->reminder_count > 0)
                                <div class="small text-primary mt-1 fw-semibold">
                                    <i class="fas fa-bell me-1"></i>Reminder: {{ $log->reminder_count }}x
                                </div>
                            @endif
                        </td>
                        <td class="small">
                            @if($log->tindakan_terlambat)
                                <span class="text-danger fw-semibold"><i class="fas fa-exclamation-triangle me-1"></i>{{ $log->tindakan_terlambat }}</span>
                            @else
                                <span class="text-muted">Belum ada catatan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-btn-group">
                                @if($log->status_kedatangan === 'Belum Datang')
                                    <form action="{{ route('wablast.reminder', $log->id) }}" method="POST" class="d-inline"
                                          onsubmit="window.open('https://api.whatsapp.com/send?phone={{ $log->phone }}&text=' + encodeURIComponent('⏰ REMINDER H-5 MENIT: Halo Bapak/Ibu {{ $log->name }}, jadwal periksa Anda di {{ $log->cabang }} dimulai 5 menit lagi ({{ $jadwal->format('H:i') }} WIB). Mohon segera menuju poli.'), '_blank')">
                                        @csrf
                                        <button type="submit" class="btn btn-warning text-dark" title="Kirim Reminder H-5 Menit">
                                            <i class="fas fa-bell me-1"></i> H-5m
                                        </button>
                                    </form>

                                    <form action="{{ route('wablast.hadir', $log->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" title="Konfirmasi Pasien Hadir">
                                            <i class="fas fa-user-check me-1"></i> Hadir
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#lateModal{{ $log->id }}" title="Tindakan Pasien Terlambat">
                                        <i class="fas fa-user-clock me-1"></i> Terlambat
                                    </button>
                                @endif

                                <a href="https://api.whatsapp.com/send?phone={{ $log->phone }}&text={{ urlencode($log->pesan) }}" target="_blank" class="btn btn-outline-success" title="Buka Chat WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>

                                <form action="{{ route('wablast.destroy', $log->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus riwayat pesan atas nama {{ $log->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-secondary" title="Hapus Riwayat">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Modal Pilihan Tindakan Terlambat -->
                            <div class="modal fade text-start" id="lateModal{{ $log->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4">
                                        <div class="modal-header bg-danger text-white">
                                            <h6 class="modal-title fw-bold"><i class="fas fa-user-clock me-2"></i>Tindakan Keterlambatan Pasien</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('wablast.terlambat', $log->id) }}" method="POST"
                                              onsubmit="const t = this.querySelector('select[name=tindakan]').value; window.open('https://api.whatsapp.com/send?phone={{ $log->phone }}&text=' + encodeURIComponent('⚠️ INFORMASI KETERLAMBATAN: Halo Bapak/Ibu {{ $log->name }}, jadwal periksa Anda melewati batas toleransi. Tindakan sistem: ' + t + '. Silakan konfirmasi ke bagian Admisi.'), '_blank')">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="small text-muted mb-3">
                                                    Pasien <strong>{{ $log->name }}</strong> melewati jadwal periksa (<strong>{{ $jadwal->format('H:i') }} WIB</strong>). Pilih tindakan penyesuaian antrean:
                                                </p>
                                                <label class="form-label small fw-bold">Pilih Tindakan SOP Pelayanan:</label>
                                                <select name="tindakan" class="form-select" required>
                                                    <option value="Digeser ke Akhir Sesi Antrean Poli">1. Geser ke Akhir Sesi Antrean Poli (Tetap Dilayani Hari Ini)</option>
                                                    <option value="Jadwalkan Ulang ke Sesi Berikutnya">2. Jadwalkan Ulang ke Sesi / Hari Berikutnya</option>
                                                    <option value="Pembatalan Otomatis Kode Booking JKN (Tidak Hadir)">3. Batalkan Otomatis Kode Booking JKN (No-Show)</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Simpan & Kirim Info ke WA</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#wa_riwayat_table').DataTable({
        responsive: false,
        searching: true,
        ordering: true,
        pageLength: 10,
        language: {
            emptyTable: "Belum ada riwayat pengiriman pesan WhatsApp."
        },
        columnDefs: [
            { targets: [0, 6], orderable: false, searchable: false }
        ]
    });
});
</script>
@endsection