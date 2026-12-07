@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Manajemen Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Donatur</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-6">
                <h5 class="mb-0 fw-bold">Daftar Donatur DonasiCare</h5>
                <p class="mb-0 text-secondary font-13">Data donatur terdaftar berdasarkan riwayat kontribusi donasi terverifikasi</p>
            </div>
            <div class="col-12 col-md-6">
                <form action="{{ route('admin.donors') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                    <div class="input-group input-group-sm" style="max-width: 320px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama / email donatur..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.donors') }}" class="btn btn-light btn-sm"><i class="bi bi-x-circle"></i></a>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Donatur</th>
                        <th>Kontak</th>
                        <th>Frekuensi Donasi</th>
                        <th>Total Kontribusi</th>
                        <th>Donasi Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donors as $index => $donor)
                        <tr>
                            <td>{{ $donors->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-fill font-18"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 font-14 fw-bold">{{ $donor->donor_name }}</h6>
                                        <span class="text-secondary font-12"><i class="bi bi-envelope me-1"></i>{{ $donor->donor_email ?? 'Tidak ada email' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="font-13 text-secondary"><i class="bi bi-whatsapp text-success me-1"></i>{{ $donor->donor_phone ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border font-13 px-2 py-1">{{ $donor->total_donations }} kali</span>
                            </td>
                            <td class="fw-bold text-success font-15">
                                Rp {{ number_format($donor->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="font-13 text-secondary">
                                {{ \Carbon\Carbon::parse($donor->last_donation_at)->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada data donatur yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $donors->firstItem() ?? 0 }} - {{ $donors->lastItem() ?? 0 }} dari {{ $donors->total() }} donatur</span>
            {{ $donors->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
