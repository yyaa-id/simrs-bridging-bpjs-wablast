<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemantauan Data Bridging BPJS - RSU Queen Latifa</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('dist/img/favicon.ico') }}">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
        :root {
            --ql-navy: #0B2A59;
            --ql-navy-light: #133E7C;
            --ql-blue: #0284C7;
            --ql-gold: #F59E0B;
            --ql-bg: #F1F5F9;
            --ql-surface: #FFFFFF;
            --ql-text: #1E293B;
            --ql-muted: #64748B;
            --ql-border: #E2E8F0;
        }

        html, body {
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            overscroll-behavior: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--ql-bg);
            color: var(--ql-text);
        }

        .content-wrapper {
            margin-left: 270px;
            height: 100vh;
            max-height: 100vh;
            overflow-y: auto;
            overscroll-behavior: contain;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
            padding: 18px 26px 0 26px;
        }

        /* Khusus halaman yang memiliki tabel DataTables, kunci total agar tidak ikut scroll */
        .content-wrapper.has-fixed-table {
            overflow: hidden !important;
        }

        @media (max-width: 991.98px) {
            .content-wrapper {
                margin-left: 0;
                padding: 14px 14px 0 14px;
            }
        }

        .page-header-box {
            background: var(--ql-surface);
            border: 1px solid var(--ql-border);
            border-radius: 16px;
            padding: 16px 22px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .page-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--ql-navy);
            margin: 0;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            font-size: 0.83rem;
            color: var(--ql-muted);
            margin: 3px 0 0 0;
        }

        .modern-card {
            background: var(--ql-surface);
            border: 1px solid var(--ql-border);
            border-bottom: none;
            border-radius: 16px 16px 0 0;
            padding: 18px 22px 0 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
            margin-bottom: 0;
        }

        .btn {
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 10px;
            padding: 7px 14px;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--ql-blue);
            border-color: var(--ql-blue);
        }

        .btn-primary:hover {
            background-color: #0369A1;
            border-color: #0369A1;
        }

        .btn-success {
            background-color: #059669;
            border-color: #059669;
        }

        .btn-success:hover {
            background-color: #047857;
            border-color: #047857;
        }

        .btn-secondary {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            color: #475569;
        }

        .btn-secondary:hover {
            background-color: #E2E8F0;
            border-color: #94A3B8;
            color: #1E293B;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #CBD5E1;
            font-size: 0.85rem;
            padding: 7px 13px;
            color: var(--ql-text);
        }

        .form-select,
        .dataTables_length select {
            border-radius: 10px !important;
            border: 1px solid #CBD5E1 !important;
            font-size: 0.85rem !important;
            padding: 7px 36px 7px 13px !important;
            background-position: right 11px center !important;
            color: var(--ql-text);
            min-width: 76px;
        }

        .dataTables_length label,
        .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: var(--ql-muted);
            margin-bottom: 12px;
        }

        .dataTables_filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: wrap;
        }

        .dataTables_filter input {
            border-radius: 10px !important;
            border: 1px solid #CBD5E1 !important;
            padding: 6px 12px !important;
        }

        .form-control:focus, .form-select:focus, .dataTables_filter input:focus {
            border-color: var(--ql-blue) !important;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15) !important;
            outline: none;
        }

        /* ================= AREA SCROLL TABEL TERKUNCI MATI ================= */
        .table-responsive {
            border: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .dataTables_wrapper {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
        }

        .dataTables_wrapper > .row:first-child,
        .dataTables_wrapper > .row:last-child {
            flex-shrink: 0;
            margin-left: 0;
            margin-right: 0;
        }

        /* Hanya bagian tengah tabel (isi data) yang bisa di-scroll, tanpa bocor ke luar */
        .dataTables_wrapper > .row:nth-child(2) {
            flex: 1 1 auto;
            min-height: 0;
            overflow: auto !important;
            overscroll-behavior: contain;
            margin-left: 0;
            margin-right: 0;
        }

        .dataTables_wrapper > .row:nth-child(2) > div {
            padding-left: 0;
            padding-right: 0;
        }

        .dataTables_wrapper > .row:last-child {
            background-color: var(--ql-surface);
            border-top: 1px solid var(--ql-border);
            padding: 12px 4px;
            align-items: center;
        }

        .table {
            font-size: 0.86rem;
            vertical-align: middle;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
            background-color: var(--ql-navy) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 13px 12px;
            border-top: none !important;
            border-bottom: none !important;
            border-right: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 3px 6px rgba(11, 42, 89, 0.2);
        }

        .table thead th:first-child { border-top-left-radius: 10px; }
        .table thead th:last-child { border-top-right-radius: 10px; border-right: none !important; }

        .table tbody td {
            padding: 11px 12px;
            border-color: var(--ql-border);
            background-color: #FFFFFF;
        }

        .table-hover tbody tr:hover td {
            background-color: #F8FAFC;
        }

        pre {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.74rem;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 9px;
            margin: 0;
            max-height: 140px;
            overflow-y: auto;
            color: #334155;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidenav')

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Jika halaman memiliki tabel DataTables, kunci scroll luar agar tetap diam di layar
    setTimeout(function () {
        if (document.querySelector('.dataTables_wrapper')) {
            document.querySelector('.content-wrapper')?.classList.add('has-fixed-table');
        }

        // Tambahkan tombol Filter & Reset di samping kotak Search pada semua tabel DataTables
        document.querySelectorAll('.dataTables_filter').forEach(function (filterBox) {
            if (filterBox.querySelector('.dt-btn-group')) return;

            const input = filterBox.querySelector('input');
            const tableId = filterBox.id.replace('_filter', '');

            const btnGroup = document.createElement('div');
            btnGroup.className = 'dt-btn-group d-inline-flex gap-1 ms-1 mb-2';
            btnGroup.innerHTML = `
                <button type="button" class="btn btn-sm btn-primary dt-filter-btn">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <button type="button" class="btn btn-sm btn-secondary dt-reset-btn">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </button>
            `;

            filterBox.appendChild(btnGroup);

            btnGroup.querySelector('.dt-filter-btn').addEventListener('click', function () {
                if (window.jQuery && $.fn.DataTable.isDataTable('#' + tableId)) {
                    $('#' + tableId).DataTable().search(input.value).draw();
                }
            });

            btnGroup.querySelector('.dt-reset-btn').addEventListener('click', function () {
                input.value = '';
                if (window.jQuery && $.fn.DataTable.isDataTable('#' + tableId)) {
                    $('#' + tableId).DataTable().search('').columns().search('').draw();
                }
            });
        });
    }, 300);
});
</script>

</body>

</html>