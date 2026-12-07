@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Manajemen Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Donasi</li>
            </ol>
        </nav>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
    <div class="text-white">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-4">
                <h5 class="mb-0 fw-bold">Seluruh Data Donasi</h5>
                <p class="mb-0 text-secondary font-13">Kelola dan pantau seluruh transaksi donasi masuk</p>
            </div>
            <div class="col-12 col-md-8">
                <form action="{{ route('admin.donations') }}" method="GET" class="row g-2 justify-content-md-end">
                    <div class="col-auto">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Berhasil (Verified)</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode / donatur..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    @if(request('status') || request('search'))
                        <div class="col-auto">
                            <a href="{{ route('admin.donations') }}" class="btn btn-light btn-sm"><i class="bi bi-x-circle"></i> Reset</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Donasi</th>
                        <th>Donatur</th>
                        <th>Program Kampanye</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                        <tr>
                            <td><strong class="text-primary">{{ $donation->donation_code }}</strong></td>
                            <td>
                                <div>
                                    <h6 class="mb-0 font-14">{{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : $donation->donor_name }}</h6>
                                    <span class="text-secondary font-12">{{ $donation->donor_email ?? $donation->donor_phone ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 220px;" title="{{ $donation->campaign->title ?? 'Donasi Umum' }}">
                                    {{ $donation->campaign->title ?? 'Donasi Umum' }}
                                </span>
                            </td>
                            <td class="fw-bold text-success font-14">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $donation->payment_method }}</span></td>
                            <td>
                                @if($donation->status === 'verified')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Verified</span>
                                @elseif($donation->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">Pending</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Rejected</span>
                                @endif
                            </td>
                            <td class="font-13 text-secondary">{{ $donation->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light dropdown-toggle dropdown-toggle-nocaret" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                        <li>
                                            <a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#detailModal{{ $donation->id }}">
                                                <i class="bi bi-eye text-primary me-2"></i>Lihat Detail
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.donations.status', $donation->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="dropdown-item text-success"><i class="bi bi-check-circle me-2"></i>Tandai Verified</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.donations.status', $donation->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-x-circle me-2"></i>Tandai Ditolak</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="detailModal{{ $donation->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Detail Donasi {{ $donation->donation_code }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <ul class="list-group list-group-flush font-14">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Nama Donatur</span>
                                                <span class="fw-bold">{{ $donation->donor_name }} {{ $donation->is_anonymous ? '(Ditampilkan Anonim)' : '' }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Email</span>
                                                <span>{{ $donation->donor_email ?? '-' }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Nomor WhatsApp</span>
                                                <span>{{ $donation->donor_phone ?? '-' }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Kampanye</span>
                                                <span class="fw-semibold text-end" style="max-width: 250px;">{{ $donation->campaign->title ?? 'Donasi Umum' }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Nominal</span>
                                                <span class="fw-bold text-success font-16">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Metode Pembayaran</span>
                                                <span>{{ $donation->payment_method }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span class="text-secondary">Status</span>
                                                <span>
                                                    @if($donation->status === 'verified')
                                                        <span class="badge bg-success">Verified</span>
                                                    @elseif($donation->status === 'pending')
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @endif
                                                </span>
                                            </li>
                                            @if($donation->message)
                                            <li class="list-group-item">
                                                <span class="text-secondary d-block mb-1">Doa / Pesan Kebaikan:</span>
                                                <div class="p-2 bg-light rounded text-dark fst-italic">"{{ $donation->message }}"</div>
                                            </li>
                                            @endif
                                            @if($donation->payment_proof)
                                            <li class="list-group-item">
                                                <span class="text-secondary d-block mb-1">Bukti Transfer:</span>
                                                <a href="{{ asset($donation->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-image me-1"></i>Buka Bukti Pembayaran
                                                </a>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">Tidak ada data donasi yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $donations->firstItem() ?? 0 }} - {{ $donations->lastItem() ?? 0 }} dari {{ $donations->total() }} data</span>
            {{ $donations->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
