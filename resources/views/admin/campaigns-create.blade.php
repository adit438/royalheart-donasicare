@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kampanye Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.campaigns') }}">Kampanye</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Kampanye Baru</li>
            </ol>
        </nav>
    </div>
</div>

@if(isset($errors) && $errors->any())
<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
    <ul class="text-white mb-0">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h5 class="mb-4 fw-bold">Formulir Tambah Kampanye Donasi Baru</h5>
        <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-lg-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Judul Kampanye Donasi <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Bantuan Beasiswa Pendidikan Anak Dhuafa" value="{{ old('title') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Ringkasan Singkat (Short Description) <span class="text-danger">*</span></label>
                        <textarea name="short_description" class="form-control" rows="2" placeholder="Jelaskan ringkasan kampanye dalam 1-2 kalimat menarik..." required>{{ old('short_description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Deskripsi Lengkap Program <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="8" placeholder="Ceritakan latar belakang masalah, rencana penggunaan dana, dan dampak kebaikan program..." required>{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card border bg-light mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Pengaturan Program</h6>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Kategori Donasi <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Target Dana (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="target_amount" class="form-control" placeholder="10000000" min="100000" value="{{ old('target_amount') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Tanggal Berakhir <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Foto Banner Kampanye</label>
                                <input type="file" name="banner_image" class="form-control" accept="image/*">
                                <span class="font-11 text-muted">Format: JPG, PNG, WebP (Maks: 4MB)</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Status Kampanye <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ old('is_featured') ? 'checked' : '' }}>
                                <label class="form-check-label font-13" for="isFeatured">
                                    Jadikan Kampanye Unggulan
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.campaigns') }}" class="btn btn-outline-secondary w-50">Batal</a>
                        <button type="submit" class="btn btn-primary w-50">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
