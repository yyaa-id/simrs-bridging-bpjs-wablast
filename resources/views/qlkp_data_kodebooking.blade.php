@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

<div class="page-header-box">
    <div>
        <h1 class="page-title">Data Kode Booking — QL Kulon Progo</h1>
        <p class="page-subtitle">Log transaksi pendaftaran antrean JKN/BPJS dan payload JSON cabang Kulon Progo</p>
    </div>
    <div>
        <a href="{{ route('export_qlkp_kodebooking') }}" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> Download Excel
        </a>
    </div>
</div>

<div class="modern-card">
    <!-- Filter Bar -->
    <form id="filterForm" action="{{ route('qlkp_data_kodebooking') }}" method="GET" class="d-flex flex-wrap align-items-end gap-3 mb-4 pb-3 border-bottom">
        <div>
            <label for="start_date" class="form-label small fw-bold text-muted mb-1">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div>
            <label for="end_date" class="form-label small fw-bold text-muted mb-1">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" id="filter" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
            <a href="{{ route('qlkp_data_kodebooking') }}" id="reset" class="btn btn-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table id="qlkp_data_kodebooking" class="table table-hover table-bordered w-100">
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
                @foreach($qlkp_data_kodebooking as $item)
                    @php
                        $response = json_decode($item->response);
                    @endphp
                    <tr>
                        <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center fw-bold text-primary">{{ $item->norm }}</td>
                        <td class="text-center">{{ $item->tanggalperiksa }}</td>
                        <td class="text-center">
                            @if($item->code == '200')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">200 OK</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">{{ $item->code ?? 'ERR' }}</span>
                            @endif
                        </td>
                        <td>{{ $response->metadata->message ?? 'No message available' }}</td>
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
    $('#qlkp_data_kodebooking tbody tr').each(function () {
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

    var table = $('#qlkp_data_kodebooking').DataTable({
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
                targets: [5],
                searchable: false
            }
        ]
    });

    $.fn.dataTable.ext.search.push(function (settings, data) {
        if (settings.nTable.id !== 'qlkp_data_kodebooking') return true;
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();
        var date = data[2];

        if ((startDate === "" && endDate === "") ||
            (startDate === "" && date <= endDate) ||
            (startDate <= date && endDate === "") ||
            (startDate <= date && date <= endDate)) {
            return true;
        }
        return false;
    });

    table.draw();
});
</script>
@endsection