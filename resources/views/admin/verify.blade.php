@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Verifikasi Pembayaran</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Verifikasi Bukti Donasi</li>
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

@if(session('info'))
<div class="alert alert-info border-0 bg-info alert-dismissible fade show">
    <div class="text-dark">{{ session('info') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0 fw-bold">Menunggu Verifikasi Pembayaran</h5>
                <p class="mb-0 text-secondary font-13">Periksa bukti transfer dan lakukan konfirmasi donasi yang masuk</p>
            </div>
            <span class="badge bg-danger rounded-pill px-3 py-2 font-13">{{ $pendingDonations->total() }} Donasi Tertunda</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Donatur</th>
                        <th>Kampanye</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Bukti Transfer</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingDonations as $p)
                        <tr>
                            <td><strong class="text-primary">{{ $p->donation_code }}</strong></td>
                            <td>
                                <div>
                                    <h6 class="mb-0 font-14">{{ $p->donor_name }}</h6>
                                    <span class="text-secondary font-12">{{ $p->donor_phone ?? $p->donor_email ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 200px;">
                                    {{ $p->campaign->title ?? 'Donasi Umum' }}
                                </span>
                            </td>
                            <td class="fw-bold text-success font-15">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $p->payment_method }}</span></td>
                            <td>
                                @if($p->payment_proof)
                                    <a href="{{ asset($p->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-5">
                                        <i class="bi bi-file-earmark-image me-1"></i>Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-muted font-12">Tanpa Bukti</span>
                                @endif
                            </td>
                            <td class="font-12 text-secondary">{{ $p->created_at->diffForHumans() }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="verify">
                                        <button type="submit" class="btn btn-success btn-sm rounded-5 px-3">
                                            <i class="bi bi-check-lg me-1"></i>Terima
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-5" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $p->id }}">
                                        <i class="bi bi-x-lg me-1"></i>Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="rejectModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Tolak Donasi {{ $p->donation_code }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menolak donasi sebesar <strong>Rp {{ number_format($p->amount, 0, ',', '.') }}</strong> dari <strong>{{ $p->donor_name }}</strong>?</p>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Alasan Penolakan</label>
                                                <textarea name="reason" class="form-control" rows="3" placeholder="Contoh: Bukti transfer buram / nominal tidak sesuai / dana tidak masuk..." required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Konfirmasi Tolak</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="bi bi-check2-circle text-success font-40 d-block mb-2"></i>
                                Semua pembayaran telah selesai diverifikasi! Tidak ada antrean donasi tertunda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $pendingDonations->firstItem() ?? 0 }} - {{ $pendingDonations->lastItem() ?? 0 }} dari {{ $pendingDonations->total() }} data</span>
            {{ $pendingDonations->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
