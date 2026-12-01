@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">

<div class="page-header-box">
    <div>
        <h1 class="page-title">Rekap Data Task ID — QL Yogyakarta</h1>
        <p class="page-subtitle">Ringkasan jumlah pengiriman Task ID sukses maupun yang memerlukan retry</p>
    </div>
</div>

<div class="modern-card">
    <!-- Filter by Date Form -->
    <form method="GET" action="{{ route('rekap_taskid') }}" class="d-flex flex-wrap align-items-end gap-3 mb-4 pb-3 border-bottom">
        <div>
            <label for="start_date" class="form-label small fw-bold text-muted mb-1">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date', date('Y-m-d')) }}">
        </div>
        <div>
            <label for="end_date" class="form-label small fw-bold text-muted mb-1">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date', date('Y-m-d')) }}">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
            <a href="{{ route('rekap_taskid') }}" class="btn btn-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</a>
        </div>
    </form>

    <!-- Table displaying the data -->
    <div class="table-responsive">
        <table id="data_kodebooking" class="table table-hover table-bordered align-middle">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">No</th>
                    <th>Status / Message Task ID</th>
                    <th class="text-center" style="width: 140px;">Total</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $startDate = request('start_date', date('Y-m-d'));
                    $endDate = request('end_date', date('Y-m-d'));
                    $counter = 1;
                @endphp
                @forelse($TaskID as $row)
                    <tr>
                        <td class="text-center fw-semibold">{{ $counter++ }}</td>
                        <td>
                            @if(strtolower(trim($row->message)) === 'success')
                                <span class="badge bg-success me-2">Terkirim</span>
                            @else
                                <span class="badge bg-warning text-dark me-2">Retry</span>
                            @endif
                            <a href="{{ route('TaskID', ['message' => $row->message, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                                class="text-decoration-none fw-semibold text-dark">
                                {{ $row->message }}
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-1">{{ $row->total }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('TaskID', ['message' => $row->message, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list me-1"></i> Lihat Task
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Tidak ada data rekap Task ID pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection