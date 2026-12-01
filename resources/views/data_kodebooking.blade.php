@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

<div class="page-header-box">
    <div>
        <h1 class="page-title">Data Kode Booking — QL Yogyakarta</h1>
        <p class="page-subtitle">Log transaksi pendaftaran antrean JKN/BPJS dan payload JSON</p>
    </div>
    <div>
        <a href="{{ url('export-kodebooking') }}" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> Download Excel
        </a>
    </div>
</div>

<div class="modern-card">
    <!-- Filter Bar -->
    <div class="d-flex flex-wrap align-items-end gap-3 mb-4 pb-3 border-bottom">
        <div>
            <label for="start_date" class="form-label small fw-bold text-muted mb-1">Start Date</label>
            <input type="date" id="start_date" class="form-control" value="{{ $start_date }}">
        </div>
        <div>
            <label for="end_date" class="form-label small fw-bold text-muted mb-1">End Date</label>
            <input type="date" id="end_date" class="form-control" value="{{ $end_date }}">
        </div>
        <div class="d-flex gap-2">
            <button id="filter" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
            <button id="reset" class="btn btn-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</button>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table id="data_kodebooking" class="table table-hover table-bordered w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 45px;">No</th>
                    <th class="text-center">No RM</th>
                    <th class="text-center">Check Date</th>
                    <th class="text-center">Status</th>
                    <th>Message</th>
                    <th style="min-width: 240px;">Request JSON</th>
                    <th style="min-width: 220px;">Response JSON</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_kodebooking as $item)
                    <tr>
                        <td class="text-center fw-semibold"></td>
                        <td class="text-center fw-bold text-primary">{{ $item->norm }}</td>
                        <td class="text-center">{{ $item->tanggalperiksa }}</td>
                        <td class="text-center">
                            @if($item->code == '200')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">200 OK</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">{{ $item->code }}</span>
                            @endif
                        </td>
                        <td>{{ json_decode($item->response)->metadata->message ?? '' }}</td>
                        <td>{{ $item->request }}</td>
                        <td>{{ $item->response }}</td>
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
    $('#data_kodebooking tbody tr').each(function () {
        [5, 6].forEach(colIdx => {
            const cell = $(this).find('td').eq(colIdx);
            const raw = cell.text().trim();
            try {
                const formatted = JSON.stringify(JSON.parse(raw), null, 2);
                cell.html($('<pre></pre>').text(formatted));
            } catch (e) {
                if (!raw) cell.text('NULL');
            }
        });
    });

    var table = $('#data_kodebooking').DataTable({
        responsive: false,
        searching: true,
        ordering: true,
        pageLength: 10,
        columnDefs: [
            {
                targets: 0,
                searchable: false,
                orderable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                // Jangan ikutkan kolom Request JSON (indeks 5) agar pencarian kata "ok" tidak tertipu kata "kodepoli"
                targets: [5],
                searchable: false
            }
        ]
    });

    $('#filter').click(function () {
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();
        window.location.href = `?start_date=${startDate}&end_date=${endDate}`;
    });

    $('#reset').click(function () {
        var today = new Date().toISOString().split('T')[0];
        $('#start_date').val(today);
        $('#end_date').val(today);
        $('#filter').click();
    });
});
</script>
@endsection