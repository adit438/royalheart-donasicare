@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Manajemen Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <div class="col">
        <div class="card radius-10 border-0 border-start border-success border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Total Transaksi Terverifikasi</p>
                <h4 class="mb-0 text-success fw-bold">Rp {{ number_format($sumVerified, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-primary border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Total Catatan Transaksi</p>
                <h4 class="mb-0 text-primary fw-bold">{{ $transactions->total() }} Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-info border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Metode Pembayaran</p>
                <h5 class="mb-0 text-info fw-bold">Transfer Bank & QRIS</h5>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.transactions') }}" method="GET" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-md-3">
                <label class="form-label font-12 text-secondary mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label font-12 text-secondary mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label font-12 text-secondary mb-1">Status Pembayaran</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified (Berhasil)</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-filter me-1"></i>Filter</button>
                @if(request('start_date') || request('end_date') || request('status'))
                    <a href="{{ route('admin.transactions') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0 font-13">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Kode Referensi</th>
                        <th>Donatur</th>
                        <th>Kampanye Penerima</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td>{{ $t->created_at->format('d/m/Y H:i:s') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $t->donation_code }}</span></td>
                            <td>{{ $t->is_anonymous ? 'Hamba Allah (Anonim)' : $t->donor_name }}</td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 220px;">
                                    {{ $t->campaign->title ?? 'Donasi Umum' }}
                                </span>
                            </td>
                            <td>{{ $t->payment_method }}</td>
                            <td class="fw-bold {{ $t->status === 'verified' ? 'text-success' : 'text-secondary' }}">
                                Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($t->status === 'verified')
                                    <span class="badge bg-success">Verified</span>
                                @elseif($t->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Tidak ada transaksi pada filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi</span>
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
