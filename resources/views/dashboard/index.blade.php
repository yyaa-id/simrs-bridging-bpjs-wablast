@extends('layouts.admin')

@section('content')
<style>
    .kpi-card {
        border-radius: 16px;
        padding: 20px;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.08);
        position: relative;
        overflow: hidden;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
    }

    .kpi-card::after {
        content: '';
        position: absolute;
        right: -15px;
        bottom: -20px;
        width: 90px;
        height: 90px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
    }

    .kpi-blue { background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%); }
    .kpi-indigo { background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%); }
    .kpi-emerald { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
    .kpi-amber { background: linear-gradient(135deg, #D97706 0%, #B45309 100%); }

    .kpi-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
    }

    .kpi-title {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.9;
        margin-bottom: 4px;
    }

    .kpi-value {
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .kpi-sub {
        font-size: 0.72rem;
        opacity: 0.85;
        margin-top: 4px;
    }

    .chart-box {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .chart-header {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0B2A59;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .chart-container {
        height: 270px;
        position: relative;
    }

    .info-summary-panel {
        background: #F8FAFC;
        border: 1px solid #CBD5E1;
        border-left: 5px solid #0284C7;
        border-radius: 14px;
        padding: 20px 24px;
        margin-top: 24px;
    }

    .glossary-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 12px 14px;
        height: 100%;
    }

    .hidden {
        display: none !important;
    }
</style>

<!-- Header & Controls -->
<div class="page-header-box">
    <div>
        <h1 class="page-title">Dashboard Pemantauan Bridging BPJS</h1>
        <p class="page-subtitle">Ringkasan akumulasi keseluruhan & analitik harian antrean JKN / Task ID</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="input-group" style="width: 210px;">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control border-start-0 search-input" placeholder="Cari metrik..." />
        </div>

        <select id="regionSelector" class="form-select fw-semibold" style="width: auto; min-width: 245px; border-color: #0284C7;">
            <option value="yogyakarta">🏥 Queen Latifa Yogyakarta</option>
            <option value="kulonprogo">🏥 Queen Latifa Kulon Progo</option>
        </select>

        <a href="{{ route('wablast.index') }}" id="sendButton" class="btn btn-success">
            <i class="fab fa-whatsapp me-1"></i> Kirim Pesan WA
        </a>
    </div>
</div>

<!-- ==================== YOGYAKARTA SECTION ==================== -->
<div id="yogyakarta" class="region-content">
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('data_kodebooking') }}" class="text-decoration-none">
                <div class="kpi-card kpi-blue">
                    <div>
                        <div class="kpi-title card-title">Kode Booking</div>
                        <div class="kpi-value">{{ number_format($totalKodebooking) }}</div>
                        <div class="kpi-sub">Total Keseluruhan Antrean</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-bookmark"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('rekap_kodebooking') }}" class="text-decoration-none">
                <div class="kpi-card kpi-indigo">
                    <div>
                        <div class="kpi-title card-title">Rekap Kode Booking</div>
                        <div class="kpi-value">{{ number_format($rekapKodebooking) }}</div>
                        <div class="kpi-sub">Total Kasus Perlu Evaluasi</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-layer-group"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('TaskID') }}" class="text-decoration-none">
                <div class="kpi-card kpi-emerald">
                    <div>
                        <div class="kpi-title card-title">Task ID</div>
                        <div class="kpi-value">{{ number_format($totalTaskId) }}</div>
                        <div class="kpi-sub">Total Log Tahapan (Task 1–5)</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-tasks"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('rekap_taskid') }}" class="text-decoration-none">
                <div class="kpi-card kpi-amber">
                    <div>
                        <div class="kpi-title card-title">Rekap Task ID</div>
                        <div class="kpi-value">{{ number_format($rekapTaskId) }}</div>
                        <div class="kpi-sub">Total Task Gagal / Retry</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-clipboard-check"></i></div>
                </div>
            </a>
        </div>
    </div>

    <div class="modern-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom gap-2">
            <div>
                <div class="fw-bold text-dark">
                    <i class="fas fa-chart-line text-primary me-2"></i>Analitik Harian Bridging — Queen Latifa Yogyakarta
                </div>
                <small class="text-muted">Kedua grafik di bawah otomatis menyesuaikan tanggal yang dipilih</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label for="filterDateYogyakarta" class="text-muted small fw-bold mb-0">Pilih Tanggal Grafik:</label>
                <input type="date" id="filterDateYogyakarta" class="form-control form-control-sm" style="width: 165px; border-color: #0284C7;" />
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="chart-box">
                    <div class="chart-header">
                        <span><i class="fas fa-chart-bar text-primary me-1"></i> Perbandingan Harian Bridging</span>
                        <span class="badge bg-primary-subtle text-primary" id="badgeDateJogja">Memuat...</span>
                    </div>
                    <div class="chart-container">
                        <canvas id="patientChartOverall"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="chart-box">
                    <div class="chart-header">
                        <span><i class="fas fa-chart-pie text-success me-1"></i> Proporsi Harian Data</span>
                        <span class="badge bg-success-subtle text-success" id="badgePieDateJogja">Per Tanggal</span>
                    </div>
                    <div class="chart-container">
                        <canvas id="patientPieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- KETERANGAN LENGKAP DI BAWAH GRAFIK (YOGYAKARTA) -->
        <div class="info-summary-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-bold mb-0" style="color: #0B2A59;">
                    <i class="fas fa-info-circle text-primary me-2"></i>Keterangan Data yang Ditampilkan — Tanggal: <span class="text-primary" id="textDateJogja">-</span>
                </h6>
                <span class="badge bg-white text-dark border px-3 py-1" id="dailyStatBadgeJogja">
                    Kode Booking Harian: 0 | Task ID Harian: 0
                </span>
            </div>

            <p class="small text-dark mb-3" id="dailyNarrativeJogja">
                Sedang mengambil data tanggal terpilih...
            </p>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-primary mb-1"><i class="fas fa-bookmark me-1"></i>Apa itu Kode Booking?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Nomor identitas unik pendaftaran antrean pasien JKN/BPJS saat mengambil nomor poli. Angka <strong>{{ number_format($totalKodebooking) }}</strong> pada kartu atas adalah akumulasi seluruh periode.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-success mb-1"><i class="fas fa-tasks me-1"></i>Apa itu Task ID (1–5)?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Catatan waktu layanan (<em>timestamp</em>) tiap tahapan pasien: <strong>Task 1–2</strong> (Admisi), <strong>Task 3–4</strong> (Poli Dokter), dan <strong>Task 5</strong> (Farmasi/Pulang). 1 pasien menghasilkan hingga 5 Task ID.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-warning mb-1"><i class="fas fa-sync-alt me-1"></i>Apa itu Rekap / Retry?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Pengelompokan log pengiriman yang mengalami kendala jaringan/validasi BPJS (kode selain <code>200</code>) dan masuk antrean kirim ulang otomatis (<em>Auto-Retry</em>).
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small mb-1" style="color: #4F46E5;"><i class="fas fa-chart-pie me-1"></i>Cara Membaca Grafik</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            <strong>Grafik Batang</strong> menampilkan jumlah transaksi Kode Booking vs Task ID pada tanggal terpilih, sedangkan <strong>Grafik Lingkaran (Pie)</strong> menunjukkan persentase proporsinya pada tanggal yang sama.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== KULON PROGO SECTION ==================== -->
<div id="kulonprogo" class="region-content hidden">
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('qlkp_data_kodebooking') }}" class="text-decoration-none">
                <div class="kpi-card kpi-blue">
                    <div>
                        <div class="kpi-title card-title">Kode Booking</div>
                        <div class="kpi-value">{{ number_format($qlkptotalKodebooking ?? 0) }}</div>
                        <div class="kpi-sub">Total Keseluruhan Antrean</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-bookmark"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('qlkp_rekap_kodebooking') }}" class="text-decoration-none">
                <div class="kpi-card kpi-indigo">
                    <div>
                        <div class="kpi-title card-title">Rekap Kode Booking</div>
                        <div class="kpi-value">{{ number_format($qlkprekapKodebooking ?? 0) }}</div>
                        <div class="kpi-sub">Total Kasus Perlu Evaluasi</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-layer-group"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('qlkp_TaskID') }}" class="text-decoration-none">
                <div class="kpi-card kpi-emerald">
                    <div>
                        <div class="kpi-title card-title">Task ID</div>
                        <div class="kpi-value">{{ number_format($qlkptotalTaskId ?? 0) }}</div>
                        <div class="kpi-sub">Total Log Tahapan (Task 1–5)</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-tasks"></i></div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3 card-wrapper">
            <a href="{{ route('qlkp_rekap_taskid') }}" class="text-decoration-none">
                <div class="kpi-card kpi-amber">
                    <div>
                        <div class="kpi-title card-title">Rekap Task ID</div>
                        <div class="kpi-value">{{ number_format($qlkprekapTaskId ?? 0) }}</div>
                        <div class="kpi-sub">Total Task Gagal / Retry</div>
                    </div>
                    <div class="kpi-icon-box"><i class="fas fa-clipboard-check"></i></div>
                </div>
            </a>
        </div>
    </div>

    <div class="modern-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom gap-2">
            <div>
                <div class="fw-bold text-dark">
                    <i class="fas fa-chart-line text-info me-2"></i>Analitik Harian Bridging — Queen Latifa Kulon Progo
                </div>
                <small class="text-muted">Kedua grafik di bawah otomatis menyesuaikan tanggal yang dipilih</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label for="filterDateKulonProgo" class="text-muted small fw-bold mb-0">Pilih Tanggal Grafik:</label>
                <input type="date" id="filterDateKulonProgo" class="form-control form-control-sm" style="width: 165px; border-color: #0284C7;" />
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="chart-box">
                    <div class="chart-header">
                        <span><i class="fas fa-chart-bar text-primary me-1"></i> Perbandingan Harian Bridging</span>
                        <span class="badge bg-primary-subtle text-primary" id="badgeDateQlkp">Memuat...</span>
                    </div>
                    <div class="chart-container">
                        <canvas id="patientChartKulonProgoOverall"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="chart-box">
                    <div class="chart-header">
                        <span><i class="fas fa-chart-pie text-success me-1"></i> Proporsi Harian Data</span>
                        <span class="badge bg-success-subtle text-success" id="badgePieDateQlkp">Per Tanggal</span>
                    </div>
                    <div class="chart-container">
                        <canvas id="patientPieChartKulonProgo"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- KETERANGAN LENGKAP DI BAWAH GRAFIK (KULON PROGO) -->
        <div class="info-summary-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-bold mb-0" style="color: #0B2A59;">
                    <i class="fas fa-info-circle text-primary me-2"></i>Keterangan Data yang Ditampilkan — Tanggal: <span class="text-primary" id="textDateQlkp">-</span>
                </h6>
                <span class="badge bg-white text-dark border px-3 py-1" id="dailyStatBadgeQlkp">
                    Kode Booking Harian: 0 | Task ID Harian: 0
                </span>
            </div>

            <p class="small text-dark mb-3" id="dailyNarrativeQlkp">
                Sedang mengambil data tanggal terpilih...
            </p>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-primary mb-1"><i class="fas fa-bookmark me-1"></i>Apa itu Kode Booking?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Nomor identitas unik pendaftaran antrean pasien JKN/BPJS saat mengambil nomor poli. Angka <strong>{{ number_format($qlkptotalKodebooking ?? 0) }}</strong> pada kartu atas adalah akumulasi seluruh periode.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-success mb-1"><i class="fas fa-tasks me-1"></i>Apa itu Task ID (1–5)?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Catatan waktu layanan (<em>timestamp</em>) tiap tahapan pasien: <strong>Task 1–2</strong> (Admisi), <strong>Task 3–4</strong> (Poli Dokter), dan <strong>Task 5</strong> (Farmasi/Pulang). 1 pasien menghasilkan hingga 5 Task ID.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small text-warning mb-1"><i class="fas fa-sync-alt me-1"></i>Apa itu Rekap / Retry?</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Pengelompokan log pengiriman yang mengalami kendala jaringan/validasi BPJS (kode selain <code>200</code>) dan masuk antrean kirim ulang otomatis (<em>Auto-Retry</em>).
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="glossary-item">
                        <div class="fw-bold small mb-1" style="color: #4F46E5;"><i class="fas fa-chart-pie me-1"></i>Cara Membaca Grafik</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            <strong>Grafik Batang</strong> menampilkan jumlah transaksi Kode Booking vs Task ID pada tanggal terpilih, sedangkan <strong>Grafik Lingkaran (Pie)</strong> menunjukkan persentase proporsinya pada tanggal yang sama.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    // Daftarkan plugin datalabels agar angka & persen tampil permanen di grafik
    Chart.register(ChartDataLabels);

    function formatTanggalIndo(isoDate) {
        if (!isoDate) return '-';
        const [year, month, day] = isoDate.split('-').map(Number);
        const dateObj = new Date(year, month - 1, day);
        return dateObj.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function getLocalTodayISO() {
        const now = new Date();
        const offset = now.getTimezoneOffset() * 60000;
        return new Date(now.getTime() - offset).toISOString().split('T')[0];
    }

    // Plugin kustom untuk menulis Total Harian di tengah lubang Doughnut Chart
    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            if (chart.config.type !== 'doughnut') return;
            const { ctx, chartArea: { left, right, top, bottom } } = chart;
            const centerX = (left + right) / 2;
            const centerY = (top + bottom) / 2;
            const totalReal = chart.config.options.plugins.centerText?.total ?? 0;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            ctx.font = '600 12px "Plus Jakarta Sans", sans-serif';
            ctx.fillStyle = '#64748B';
            ctx.fillText('Total Harian', centerX, centerY - 12);

            ctx.font = '800 20px "Plus Jakarta Sans", sans-serif';
            ctx.fillStyle = '#0B2A59';
            ctx.fillText(totalReal.toLocaleString('id-ID'), centerX, centerY + 10);
            ctx.restore();
        }
    };

    // ==================== CHART YOGYAKARTA ====================
    let patientChartOverall;
    let patientPieChart;

    function renderChartsJogja(labels, values) {
        if (patientChartOverall) patientChartOverall.destroy();
        if (patientPieChart) patientPieChart.destroy();

        const ctxBar = document.getElementById('patientChartOverall').getContext('2d');
        patientChartOverall = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Transaksi Harian',
                    data: values,
                    backgroundColor: ['#0284C7', '#059669'],
                    borderRadius: 8,
                    maxBarThickness: 65
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 24 } },
                plugins: {
                    legend: { display: false },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#0B2A59',
                        font: { weight: '700', size: 12 },
                        formatter: (val) => val.toLocaleString('id-ID')
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const total = (values[0] || 0) + (values[1] || 0);
        const pieValues = total > 0 ? values : [1, 1];
        const pieColors = total > 0 ? ['#0284C7', '#059669'] : ['#E2E8F0', '#CBD5E1'];

        const ctxPie = document.getElementById('patientPieChart').getContext('2d');
        patientPieChart = new Chart(ctxPie, {
            type: 'doughnut',
            plugins: [centerTextPlugin],
            data: {
                labels: labels,
                datasets: [{
                    data: pieValues,
                    backgroundColor: pieColors,
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    centerText: { total: total },
                    legend: { position: 'bottom' },
                    datalabels: {
                        color: '#FFFFFF',
                        font: { weight: '700', size: 11 },
                        textAlign: 'center',
                        formatter: (value, ctx) => {
                            if (total === 0) return '0';
                            const realVal = values[ctx.dataIndex] || 0;
                            const pct = ((realVal / total) * 100).toFixed(1);
                            return `${realVal.toLocaleString('id-ID')}\n(${pct}%)`;
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                if (total === 0) return ' Tidak ada data pada tanggal ini';
                                const val = values[context.dataIndex] || 0;
                                const pct = ((val / total) * 100).toFixed(1);
                                return ` ${context.label}: ${val.toLocaleString('id-ID')} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function fetchDataForDate(selectedDate) {
        const tglIndo = formatTanggalIndo(selectedDate);
        document.getElementById('badgeDateJogja').textContent = tglIndo;
        document.getElementById('badgePieDateJogja').textContent = selectedDate;
        document.getElementById('textDateJogja').textContent = tglIndo;

        fetch(`/get-patient-data?date=${selectedDate}`)
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(data => {
                const kbCount = Number(data.values?.[0] ?? 0);
                const taskCount = Number(data.values?.[1] ?? 0);
                const totalHarian = kbCount + taskCount;

                renderChartsJogja(data.labels || ['Kode Booking', 'Task ID'], [kbCount, taskCount]);

                document.getElementById('dailyStatBadgeJogja').innerHTML =
                    `Kode Booking: <strong>${kbCount.toLocaleString('id-ID')}</strong> &nbsp;|&nbsp; Task ID: <strong>${taskCount.toLocaleString('id-ID')}</strong> &nbsp;|&nbsp; Total: <strong>${totalHarian.toLocaleString('id-ID')}</strong>`;

                if (totalHarian === 0) {
                    document.getElementById('dailyNarrativeJogja').innerHTML =
                        `Pada tanggal <strong>${tglIndo}</strong> belum tercatat transaksi bridging Kode Booking maupun pengiriman Task ID di <strong>RSU Queen Latifa Yogyakarta</strong>. Sementara itu, keempat kartu KPI di bagian atas tetap menampilkan total akumulasi keseluruhan periode.`;
                } else {
                    const rataTask = kbCount > 0 ? (taskCount / kbCount).toFixed(1) : 0;
                    const pctKb = ((kbCount / totalHarian) * 100).toFixed(1);
                    const pctTask = ((taskCount / totalHarian) * 100).toFixed(1);

                    document.getElementById('dailyNarrativeJogja').innerHTML =
                        `Kedua grafik di atas menampilkan aktivitas bridging khusus pada tanggal <strong>${tglIndo}</strong> di <strong>RSU Queen Latifa Yogyakarta</strong> dengan total <strong>${totalHarian.toLocaleString('id-ID')} log</strong>, terdiri dari <strong>${kbCount.toLocaleString('id-ID')} Kode Booking (${pctKb}%)</strong> dan <strong>${taskCount.toLocaleString('id-ID')} log Task ID (${pctTask}%)</strong> (rata-rata <strong>${rataTask} tahapan layanan</strong> per pasien). Adapun 4 kartu KPI di atas tetap menampilkan akumulasi keseluruhan periode.`;
                }
            })
            .catch(err => {
                console.error(err);
                renderChartsJogja(['Kode Booking', 'Task ID'], [0, 0]);
            });
    }

    document.getElementById('filterDateYogyakarta').addEventListener('change', (event) => {
        if (event.target.value) fetchDataForDate(event.target.value);
    });

    const todayLocal = getLocalTodayISO();
    document.getElementById('filterDateYogyakarta').value = todayLocal;
    fetchDataForDate(todayLocal);

    // ==================== CHART KULON PROGO ====================
    let patientChartKulonProgoOverall;
    let patientPieChartKulonProgo;

    function renderChartsQlkp(labels, values) {
        if (patientChartKulonProgoOverall) patientChartKulonProgoOverall.destroy();
        if (patientPieChartKulonProgo) patientPieChartKulonProgo.destroy();

        const ctxBar = document.getElementById('patientChartKulonProgoOverall').getContext('2d');
        patientChartKulonProgoOverall = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Transaksi Harian',
                    data: values,
                    backgroundColor: ['#0284C7', '#059669'],
                    borderRadius: 8,
                    maxBarThickness: 65
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 24 } },
                plugins: {
                    legend: { display: false },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#0B2A59',
                        font: { weight: '700', size: 12 },
                        formatter: (val) => val.toLocaleString('id-ID')
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const total = (values[0] || 0) + (values[1] || 0);
        const pieValues = total > 0 ? values : [1, 1];
        const pieColors = total > 0 ? ['#0284C7', '#059669'] : ['#E2E8F0', '#CBD5E1'];

        const ctxPie = document.getElementById('patientPieChartKulonProgo').getContext('2d');
        patientPieChartKulonProgo = new Chart(ctxPie, {
            type: 'doughnut',
            plugins: [centerTextPlugin],
            data: {
                labels: labels,
                datasets: [{
                    data: pieValues,
                    backgroundColor: pieColors,
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    centerText: { total: total },
                    legend: { position: 'bottom' },
                    datalabels: {
                        color: '#FFFFFF',
                        font: { weight: '700', size: 11 },
                        textAlign: 'center',
                        formatter: (value, ctx) => {
                            if (total === 0) return '0';
                            const realVal = values[ctx.dataIndex] || 0;
                            const pct = ((realVal / total) * 100).toFixed(1);
                            return `${realVal.toLocaleString('id-ID')}\n(${pct}%)`;
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                if (total === 0) return ' Tidak ada data pada tanggal ini';
                                const val = values[context.dataIndex] || 0;
                                const pct = ((val / total) * 100).toFixed(1);
                                return ` ${context.label}: ${val.toLocaleString('id-ID')} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function fetchDataForDateKulonProgo(selectedDate) {
        const tglIndo = formatTanggalIndo(selectedDate);
        document.getElementById('badgeDateQlkp').textContent = tglIndo;
        document.getElementById('badgePieDateQlkp').textContent = selectedDate;
        document.getElementById('textDateQlkp').textContent = tglIndo;

        fetch(`/get-patient-data-kulonprogo?date=${selectedDate}`)
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(data => {
                const kbCount = Number(data.values?.[0] ?? 0);
                const taskCount = Number(data.values?.[1] ?? 0);
                const totalHarian = kbCount + taskCount;

                renderChartsQlkp(data.labels || ['Kode Booking', 'Task ID'], [kbCount, taskCount]);

                document.getElementById('dailyStatBadgeQlkp').innerHTML =
                    `Kode Booking: <strong>${kbCount.toLocaleString('id-ID')}</strong> &nbsp;|&nbsp; Task ID: <strong>${taskCount.toLocaleString('id-ID')}</strong> &nbsp;|&nbsp; Total: <strong>${totalHarian.toLocaleString('id-ID')}</strong>`;

                if (totalHarian === 0) {
                    document.getElementById('dailyNarrativeQlkp').innerHTML =
                        `Pada tanggal <strong>${tglIndo}</strong> belum tercatat transaksi bridging Kode Booking maupun pengiriman Task ID di <strong>RSU Queen Latifa Kulon Progo</strong>. Sementara itu, keempat kartu KPI di bagian atas tetap menampilkan total akumulasi keseluruhan periode.`;
                } else {
                    const rataTask = kbCount > 0 ? (taskCount / kbCount).toFixed(1) : 0;
                    const pctKb = ((kbCount / totalHarian) * 100).toFixed(1);
                    const pctTask = ((taskCount / totalHarian) * 100).toFixed(1);

                    document.getElementById('dailyNarrativeQlkp').innerHTML =
                        `Kedua grafik di atas menampilkan aktivitas bridging khusus pada tanggal <strong>${tglIndo}</strong> di <strong>RSU Queen Latifa Kulon Progo</strong> dengan total <strong>${totalHarian.toLocaleString('id-ID')} log</strong>, terdiri dari <strong>${kbCount.toLocaleString('id-ID')} Kode Booking (${pctKb}%)</strong> dan <strong>${taskCount.toLocaleString('id-ID')} log Task ID (${pctTask}%)</strong> (rata-rata <strong>${rataTask} tahapan layanan</strong> per pasien). Adapun 4 kartu KPI di atas tetap menampilkan akumulasi keseluruhan periode.`;
                }
            })
            .catch(err => {
                console.error(err);
                renderChartsQlkp(['Kode Booking', 'Task ID'], [0, 0]);
            });
    }

    document.getElementById('filterDateKulonProgo').addEventListener('change', (event) => {
        if (event.target.value) fetchDataForDateKulonProgo(event.target.value);
    });

    document.getElementById('filterDateKulonProgo').value = todayLocal;
    fetchDataForDateKulonProgo(todayLocal);

    // Region Toggle
    document.getElementById('regionSelector').addEventListener('change', function () {
        var selectedRegion = this.value;
        document.querySelectorAll('.region-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(selectedRegion).classList.remove('hidden');
    });

    // Quick Search Cards
    document.querySelector('.search-input').addEventListener('input', function () {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.card-wrapper').forEach(wrapper => {
            const title = wrapper.querySelector('.card-title').textContent.toLowerCase();
            wrapper.style.display = title.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection