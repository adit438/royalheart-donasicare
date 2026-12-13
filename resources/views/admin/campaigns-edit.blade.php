@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kampanye Donasi</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.campaigns') }}">Kampanye</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Kampanye</li>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">Edit Kampanye: {{ $campaign->title }}</h5>
            <span class="badge bg-primary-subtle text-primary font-14">Terkumpul: Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }} ({{ $campaign->progress_percentage }}%)</span>
        </div>

        <form action="{{ route('admin.campaigns.update', $campaign->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-lg-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Judul Kampanye <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $campaign->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Ringkasan Singkat (Short Description) <span class="text-danger">*</span></label>
                        <textarea name="short_description" class="form-control" rows="2" required>{{ old('short_description', $campaign->short_description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold font-14">Deskripsi Lengkap Program <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="8" required>{{ old('description', $campaign->description) }}</textarea>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card border bg-light mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Pengaturan Program</h6>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Kategori Donasi <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $campaign->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Target Dana (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="target_amount" class="form-control" value="{{ old('target_amount', (int)$campaign->target_amount) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $campaign->start_date ? $campaign->start_date->format('Y-m-d') : '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Tanggal Berakhir <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Foto Banner</label>
                                @if($campaign->banner_image)
                                    @php
                                        $editBanner = $campaign->banner_image;
                                        if (\Illuminate\Support\Str::startsWith($editBanner, ['http://', 'https://'])) {
                                            $editImageUrl = $editBanner;
                                        } elseif (\Illuminate\Support\Str::startsWith($editBanner, 'campaigns/')) {
                                            $editImageUrl = asset('storage/' . $editBanner);
                                        } else {
                                            $editImageUrl = asset($editBanner);
                                        }
                                    @endphp
                                    <div class="mb-2">
                                        <img src="{{ $editImageUrl }}" class="rounded w-100 object-fit-cover" style="height: 120px;" alt="Foto {{ $campaign->title }}" onerror="this.onerror=null;this.src='{{ asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg') }}';">
                                    </div>
                                @endif
                                <input type="file" name="banner_image" class="form-control" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-13 fw-semibold">Status Kampanye <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="draft" {{ old('status', $campaign->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="completed" {{ old('status', $campaign->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="cancelled" {{ old('status', $campaign->status) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ old('is_featured', $campaign->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label font-13" for="isFeatured">
                                    Jadikan Kampanye Unggulan
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.campaigns') }}" class="btn btn-outline-secondary w-50">Batal</a>
                        <button type="submit" class="btn btn-primary w-50">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
