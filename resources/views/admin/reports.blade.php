@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Laporan & Statistik</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Keuangan Donasi</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-5 px-3" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.reports') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label font-13 fw-semibold">Mulai Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label font-13 fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Filter Laporan Periode
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <div class="col">
        <div class="card radius-10 border-0 border-start border-success border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Total Donasi Terkumpul Periode Ini</p>
                <h4 class="mb-0 text-success fw-bold">Rp {{ number_format($totalPeriod, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-primary border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Jumlah Transaksi Sukses</p>
                <h4 class="mb-0 text-primary fw-bold">{{ $countPeriod }} Transaksi</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-info border-4 shadow-sm mb-0">
            <div class="card-body">
                <p class="mb-1 text-secondary font-13">Rata-Rata Donasi per Transaksi</p>
                <h4 class="mb-0 text-info fw-bold">
                    Rp {{ number_format($countPeriod > 0 ? $totalPeriod / $countPeriod : 0, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Distribusi Metode Pembayaran</h6>
                <div class="d-flex flex-column gap-3">
                    @forelse($byMethod as $m)
                        <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light">
                            <div>
                                <span class="fw-bold font-14">{{ $m->payment_method }}</span>
                                <span class="text-secondary d-block font-12">{{ $m->count }} Transaksi</span>
                            </div>
                            <span class="fw-bold text-success font-14">Rp {{ number_format($m->total, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-secondary font-13">Tidak ada data transaksi pada periode ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Detail Transaksi Masuk</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle font-13 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Donatur</th>
                                <th>Kampanye</th>
                                <th>Nominal</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($donations as $don)
                                <tr>
                                    <td><span class="badge bg-light text-dark border">{{ $don->donation_code }}</span></td>
                                    <td>{{ $don->is_anonymous ? 'Hamba Allah' : $don->donor_name }}</td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 160px;">
                                            {{ $don->campaign->title ?? 'Donasi Umum' }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-success">Rp {{ number_format($don->amount, 0, ',', '.') }}</td>
                                    <td class="text-secondary font-12">{{ $don->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-secondary">Belum ada donasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $donations->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
