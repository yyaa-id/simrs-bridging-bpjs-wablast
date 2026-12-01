@extends('layouts.admin')

@section('content')
<div class="page-header-box">
    <div>
        <h1 class="page-title">Rekap Kode Booking — QL Kulon Progo</h1>
        <p class="page-subtitle">Ringkasan pengelompokan status respons bridging berdasarkan pesan BPJS cabang Kulon Progo</p>
    </div>
    @if(isset($messageFilter))
        <div>
            <a href="{{ route('qlkp_rekap_kodebooking', ['filter_date' => request('filter_date')]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Rekap
            </a>
        </div>
    @endif
</div>

<div class="modern-card">
    <!-- Form untuk memilih tanggal -->
    <form method="GET" action="{{ route('qlkp_rekap_kodebooking') }}" class="d-flex flex-wrap align-items-end gap-3 mb-4 pb-3 border-bottom">
        <div>
            <label for="start_date" class="form-label small fw-bold text-muted mb-1">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', request('start_date', date('Y-m-d'))) }}">
        </div>
        <div>
            <label for="end_date" class="form-label small fw-bold text-muted mb-1">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', request('end_date', date('Y-m-d'))) }}">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
            <a href="{{ route('qlkp_rekap_kodebooking') }}" class="btn btn-secondary"><i class="fas fa-rotate-left me-1"></i> Reset</a>
        </div>
    </form>

    @if(isset($messageFilter))
        <div class="alert alert-info d-flex align-items-center mb-3">
            <i class="fas fa-info-circle me-2"></i>
            <span>Menampilkan detail transaksi untuk pesan: <strong>{{ $messageFilter }}</strong></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th class="text-center">No RM</th>
                        <th class="text-center">Check Date</th>
                        <th class="text-center">Status</th>
                        <th>Message</th>
                        <th>Request JSON</th>
                        <th>Response JSON</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailData as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center fw-bold text-primary">{{ $item->norm }}</td>
                            <td class="text-center">{{ $item->tanggalperiksa }}</td>
                            <td class="text-center">
                                @if($item->code == '200')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">200</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $item->code }}</span>
                                @endif
                            </td>
                            <td>{{ json_decode($item->response)->metadata->message ?? '' }}</td>
                            <td><pre>{{ json_encode(json_decode($item->request), JSON_PRETTY_PRINT) }}</pre></td>
                            <td><pre>{{ json_encode(json_decode($item->response), JSON_PRETTY_PRINT) }}</pre></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Keterangan / Message Respons BPJS</th>
                        <th class="text-center" style="width: 140px;">Total Kasus</th>
                        <th class="text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                @if(strtolower(trim($item->message_all)) === 'ok')
                                    <span class="badge bg-success me-2">Sukses</span>
                                @else
                                    <span class="badge bg-danger me-2">Kendala</span>
                                @endif
                                <a href="{{ route('qlkp_rekap_kodebooking', ['filter_date' => request('filter_date'), 'message' => $item->message_all]) }}"
                                    class="text-decoration-none fw-semibold text-dark">
                                    {{ $item->message_all }}
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-1">{{ $item->total }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('qlkp_rekap_kodebooking', ['filter_date' => request('filter_date'), 'message' => $item->message_all]) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Tidak ada data rekap pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection