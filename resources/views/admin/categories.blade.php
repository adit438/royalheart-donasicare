@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kampanye Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.campaigns') }}">Kampanye</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategori Donasi</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <button type="button" class="btn btn-primary btn-sm rounded-5 px-3" data-bs-toggle="modal" data-bs-target="#createCatModal">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
    <div class="text-white">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
    <div class="text-white">{{ session('error') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-1 fw-bold">Daftar Kategori Donasi</h5>
        <p class="mb-4 text-secondary font-13">Kategori untuk mengelompokkan kampanye dan memudahkan pencarian donatur</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Ikon & Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Kampanye</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $cat)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                        <i class="bi {{ $cat->icon ?? 'bi-tag-fill' }}"></i>
                                    </div>
                                    <span class="fw-bold">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td><code>{{ $cat->slug }}</code></td>
                            <td><span class="text-secondary font-13">{{ $cat->description ?? '-' }}</span></td>
                            <td><span class="badge bg-light text-primary border font-13">{{ $cat->campaigns_count }} Program</span></td>
                            <td>
                                @if($cat->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $cat->id }}" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#delCatModal{{ $cat->id }}" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editCatModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Kategori Donasi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Ikon Bootstrap Icons</label>
                                                <input type="text" name="icon" class="form-control" value="{{ $cat->icon }}" placeholder="bi-heart-fill">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Deskripsi</label>
                                                <textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active{{ $cat->id }}" {{ $cat->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label font-13" for="active{{ $cat->id }}">Status Aktif</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="delCatModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Hapus Kategori</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menghapus kategori <strong>"{{ $cat->name }}"</strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Belum ada kategori donasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createCatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kategori Donasi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Pemberdayaan UMKM" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Ikon Bootstrap Icons</label>
                        <input type="text" name="icon" class="form-control" placeholder="Contoh: bi-briefcase-fill" value="bi-tag-fill">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat kategori program..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
