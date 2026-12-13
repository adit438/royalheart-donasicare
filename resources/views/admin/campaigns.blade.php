@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kampanye Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Kampanye</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm rounded-5 px-3">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kampanye
        </a>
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
                <h5 class="mb-0 fw-bold">Program & Kampanye Donasi</h5>
                <p class="mb-0 text-secondary font-13">Kelola program penggalangan dana kemanusiaan</p>
            </div>
            <div class="col-12 col-md-8">
                <form action="{{ route('admin.campaigns') }}" method="GET" class="row g-2 justify-content-md-end">
                    <div class="col-auto">
                        <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Cari judul..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    @if(request('category_id') || request('status') || request('search'))
                        <div class="col-auto">
                            <a href="{{ route('admin.campaigns') }}" class="btn btn-light btn-sm"><i class="bi bi-x-circle"></i></a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Kampanye</th>
                        <th>Kategori</th>
                        <th>Target Dana</th>
                        <th>Terkumpul</th>
                        <th>Progres</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $c)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @php
                                        $campaignBanner = $c->banner_image;
                                        if ($campaignBanner && \Illuminate\Support\Str::startsWith($campaignBanner, ['http://', 'https://'])) {
                                            $campaignImageUrl = $campaignBanner;
                                        } elseif ($campaignBanner && \Illuminate\Support\Str::startsWith($campaignBanner, 'campaigns/')) {
                                            $campaignImageUrl = asset('storage/' . $campaignBanner);
                                        } elseif ($campaignBanner) {
                                            $campaignImageUrl = asset($campaignBanner);
                                        } else {
                                            $campaignImageUrl = asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg');
                                        }
                                    @endphp
                                    <img src="{{ $campaignImageUrl }}" class="rounded me-3 object-fit-cover" width="60" height="45" alt="Foto {{ $c->title }}" onerror="this.onerror=null;this.src='{{ asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg') }}';">
                                    <div>
                                        <h6 class="mb-0 font-14 fw-bold">
                                            <a href="{{ route('admin.campaigns.edit', $c->id) }}" class="text-dark">{{ $c->title }}</a>
                                        </h6>
                                        <span class="text-secondary font-12">{{ $c->verified_donations_count }} donasi terverifikasi</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $c->category->name ?? '-' }}</span></td>
                            <td class="font-13">Rp {{ number_format($c->target_amount, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success font-13">Rp {{ number_format($c->collected_amount, 0, ',', '.') }}</td>
                            <td style="min-width: 140px;">
                                <div class="d-flex justify-content-between font-12 mb-1">
                                    <span>{{ $c->progress_percentage }}%</span>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $c->progress_percentage }}%;"></div>
                                </div>
                            </td>
                            <td class="font-12 text-secondary">
                                {{ $c->start_date ? $c->start_date->format('d/m/y') : '-' }} s/d {{ $c->end_date ? $c->end_date->format('d/m/y') : '-' }}
                            </td>
                            <td>
                                @if($c->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($c->status === 'completed')
                                    <span class="badge bg-primary">Selesai</span>
                                @elseif($c->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.campaigns.edit', $c->id) }}" class="btn btn-sm btn-outline-primary rounded-5 px-2" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#delModal{{ $c->id }}" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="delModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.campaigns.destroy', $c->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Konfirmasi Hapus Kampanye</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menghapus kampanye <strong>"{{ $c->title }}"</strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">Belum ada kampanye yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $campaigns->firstItem() ?? 0 }} - {{ $campaigns->lastItem() ?? 0 }} dari {{ $campaigns->total() }} kampanye</span>
            {{ $campaigns->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
