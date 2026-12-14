@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Transaksi Midtrans</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Monitoring Pembayaran Midtrans</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <span class="badge {{ $isProduction ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
            {{ $isProduction ? 'Midtrans Production Aktif' : 'Midtrans Sandbox Aktif' }}
        </span>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
    <div class="text-white">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('info'))
<div class="alert alert-info border-0 bg-info alert-dismissible fade show">
    <div class="text-dark">{{ session('info') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-secondary font-13">Lunas (Settlement)</p>
                    <h4 class="mb-0 fw-bold text-success">{{ $totalSettlement }}</h4>
                </div>
                <span class="badge bg-success-subtle text-success p-3 rounded-circle"><i class="bi bi-check2-circle fs-5"></i></span>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-secondary font-13">Menunggu Pembayaran (Pending)</p>
                    <h4 class="mb-0 fw-bold text-warning">{{ $totalPending }}</h4>
                </div>
                <span class="badge bg-warning-subtle text-warning p-3 rounded-circle"><i class="bi bi-hourglass-split fs-5"></i></span>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-secondary font-13">Expired / Gagal</p>
                    <h4 class="mb-0 fw-bold text-danger">{{ $totalFailed }}</h4>
                </div>
                <span class="badge bg-danger-subtle text-danger p-3 rounded-circle"><i class="bi bi-x-circle fs-5"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="mb-0 fw-bold">Monitoring Pembayaran Otomatis Midtrans</h5>
                <p class="mb-0 text-secondary font-13">Pembayaran diverifikasi otomatis oleh Midtrans dan resi dikirim langsung ke email donatur</p>
            </div>
            <form method="GET" action="{{ route('admin.payments.verification') }}" class="d-flex flex-wrap gap-2">
                <select name="status" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Lunas (Settlement)</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Expired / Gagal</option>
                </select>
                <div class="input-group input-group-sm" style="width: 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari order ID / resi / donatur...">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Order ID / Resi</th>
                        <th>Donatur</th>
                        <th>Kampanye</th>
                        <th>Nominal</th>
                        <th>Channel Midtrans</th>
                        <th>Status Midtrans</th>
                        <th>Email Resi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingDonations as $p)
                        <tr>
                            <td>
                                <strong class="text-primary d-block">{{ $p->midtrans_order_id ?? $p->donation_code }}</strong>
                                @if($p->receipt_number)
                                    <span class="badge bg-light text-dark border font-11">{{ $p->receipt_number }}</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-0 font-14">{{ $p->donor_name }}</h6>
                                    <span class="text-secondary font-12">{{ $p->donor_email ?? $p->donor_phone ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 180px;">
                                    {{ $p->campaign->title ?? 'Donasi Umum' }}
                                </span>
                            </td>
                            <td class="fw-bold text-success font-15">Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $p->payment_channel ?? $p->payment_method }}</span>
                            </td>
                            <td>
                                @if($p->status === 'verified')
                                    <span class="badge bg-success">Settlement / Lunas</span>
                                @elseif($p->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">{{ strtoupper($p->midtrans_transaction_status ?? 'Expired') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($p->receipt_sent_at)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-envelope-check me-1"></i>Terkirim
                                    </span>
                                @else
                                    <span class="text-muted font-12">Belum dikirim</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center flex-wrap gap-1">
                                    @if($p->status === 'verified')
                                        <a href="{{ route('donate.receipt', $p->donation_code) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-5">
                                            <i class="bi bi-receipt me-1"></i>Lihat Resi
                                        </a>
                                        <form action="{{ route('admin.payments.resend-receipt', $p->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm rounded-5" title="Kirim ulang nota/resi ke email donatur">
                                                <i class="bi bi-envelope me-1"></i>Kirim Ulang Resi
                                            </button>
                                        </form>
                                    @elseif($p->status === 'pending')
                                        <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="btn btn-primary btn-sm rounded-5 px-3">
                                                <i class="bi bi-arrow-repeat me-1"></i>Cek Status Midtrans
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-5">
                                                <i class="bi bi-x-lg me-1"></i>Expire
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted font-12">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="bi bi-credit-card text-primary font-40 d-block mb-2"></i>
                                Belum ada transaksi pembayaran Midtrans yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $pendingDonations->firstItem() ?? 0 }} - {{ $pendingDonations->lastItem() ?? 0 }} dari {{ $pendingDonations->total() }} transaksi</span>
            {{ $pendingDonations->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
