@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="page-header-box">
    <div>
        <h1 class="page-title">Data Task ID — QL Kulon Progo</h1>
        <p class="page-subtitle">Monitoring waktu tunggu layanan Task ID 1 s/d 5 beserta status pengiriman Kulon Progo</p>
    </div>
    <div>
        <a href="{{ route('export_qlkp_taskid') }}" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> Download Excel
        </a>
    </div>
</div>

<div class="modern-card">
    <div class="row g-3 align-items-end mb-4 pb-3 border-bottom">
        <div class="col-md-auto d-flex flex-wrap align-items-end gap-2">
            <div>
                <label for="start_date" class="form-label small fw-bold text-muted mb-1">Start Date</label>
                <input type="date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div>
                <label for="end_date" class="form-label small fw-bold text-muted mb-1">End Date</label>
                <input type="date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <button id="filter" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
            <button id="reset" class="btn btn-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</button>
        </div>

        <div class="col-md-auto ms-md-auto d-flex align-items-end gap-2">
            <div>
                <label for="taskid_filter" class="form-label small fw-bold text-muted mb-1">Cari Task ID (1–5)</label>
                <input type="text" id="taskid_filter" class="form-control" placeholder="Misal: 3" style="width: 130px;">
            </div>
            <button id="filter_taskid" class="btn btn-primary"><i class="fas fa-search me-1"></i> Filter Task</button>
        </div>
    </div>

    <div class="table-responsive">
        <table id="qlkp_table" class="table table-hover table-bordered w-100">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Kode Booking</th>
                    <th class="text-center">Waktu (ms)</th>
                    <th class="text-center">Task ID</th>
                    <th class="text-center">ID Pendaftaran</th>
                    <th class="text-center">Status</th>
                    <th>Message</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Jam</th>
                    <th>Request</th>
                    <th>Response</th>
                    <th class="text-center">Reupload</th>
                </tr>
            </thead>
            <tbody id="taskid-body">
                @foreach($qlkp_TaskID as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center fw-bold text-primary">{{ $item->kodebooking }}</td>
                        <td class="text-center text-muted small">{{ $item->waktu }}</td>
                        <td class="text-center"><span class="badge bg-primary">Task {{ $item->taskid }}</span></td>
                        <td class="text-center">{{ $item->idpendaftaran }}</td>
                        <td class="text-center">
                            @if($item->code == '200')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">200</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $item->code }}</span>
                            @endif
                        </td>
                        <td>{{ json_decode($item->response)->metadata->message ?? '' }}</td>
                        <td class="text-center">{{ $item->tanggal }}</td>
                        <td class="text-center">{{ $item->jam }}</td>
                        <td><pre>{{ json_encode(json_decode($item->request), JSON_PRETTY_PRINT) }}</pre></td>
                        <td><pre>{{ json_encode(json_decode($item->response), JSON_PRETTY_PRINT) }}</pre></td>
                        <td class="text-center">
                            @if($item->reupload == 1)
                                <span class="badge bg-warning text-dark">Retry</span>
                            @else
                                <span class="badge bg-light text-muted border">Normal</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    var table = $('#qlkp_table').DataTable({
        paging: true,
        lengthChange: true,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: false,
        pageLength: 10
    });

    function formatDateToISO(date) {
        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return null;
        return dateObj.toISOString().split('T')[0];
    }

    $.fn.dataTable.ext.search.push(function (settings, data) {
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();
        var tableDate = data[7];

        if (tableDate) {
            tableDate = formatDateToISO(tableDate.trim());
        }

        if (!startDate && !endDate) return true;
        if (startDate && !endDate) return tableDate >= startDate;
        if (!startDate && endDate) return tableDate <= endDate;
        if (startDate && endDate) return tableDate >= startDate && tableDate <= endDate;

        return true;
    });

    $('#filter').on('click', function () {
        table.draw();
    });

    $('#reset').on('click', function () {
        $('#start_date').val('');
        $('#end_date').val('');
        $('#taskid_filter').val('');
        table.search('').columns().search('').draw();
    });

    $('#filter_taskid').on('click', function () {
        var taskid = $('#taskid_filter').val().trim().toLowerCase();
        table.column(3).search(taskid).draw();
    });
});
</script>
@endsection