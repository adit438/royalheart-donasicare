@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Pengaturan Website</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Konfigurasi DonasiCare</li>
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

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-globe2 me-2 text-primary"></i>Informasi Umum Yayasan</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-13 fw-semibold">Nama Platform / Yayasan</label>
                            <input type="text" name="app_name" class="form-control" value="{{ $settings['app_name'] ?? 'DonasiCare' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-13 fw-semibold">Tagline Platform</label>
                            <input type="text" name="app_tagline" class="form-control" value="{{ $settings['app_tagline'] ?? 'Platform Donasi & Kebaikan Terpercaya' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-13 fw-semibold">Email Kontak Resmi</label>
                            <input type="email" name="app_email" class="form-control" value="{{ $settings['app_email'] ?? 'info@donasicare.com' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-13 fw-semibold">Nomor Telepon / Hotline</label>
                            <input type="text" name="app_phone" class="form-control" value="{{ $settings['app_phone'] ?? '+62 812-3456-7890' }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-13 fw-semibold">Alamat Kantor Yayasan</label>
                            <textarea name="app_address" class="form-control" rows="2">{{ $settings['app_address'] ?? 'Jl. Kebaikan Bersama No. 45, Jakarta Selatan' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Profil Tentang Kami & Visi Misi</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Judul Halaman Tentang Kami</label>
                        <input type="text" name="about_title" class="form-control" value="{{ $settings['about_title'] ?? 'Membangun Harapan Melalui Kebaikan Nyata' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Deskripsi Profil DonasiCare</label>
                        <textarea name="about_description" class="form-control" rows="3">{{ $settings['about_description'] ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Visi DonasiCare</label>
                        <textarea name="vision" class="form-control" rows="2">{{ $settings['vision'] ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Misi DonasiCare</label>
                        <textarea name="mission" class="form-control" rows="3">{{ $settings['mission'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2 text-primary"></i>Rekening Resmi Donasi</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Nama Bank Penerima</label>
                        <input type="text" name="bank_name" class="form-control" value="{{ $settings['bank_name'] ?? 'Bank Central Asia (BCA)' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Nomor Rekening</label>
                        <input type="text" name="bank_account_number" class="form-control" value="{{ $settings['bank_account_number'] ?? '123-456-7890' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Atas Nama Pemilik Rekening</label>
                        <input type="text" name="bank_account_name" class="form-control" value="{{ $settings['bank_account_name'] ?? 'Yayasan DonasiCare Indonesia' }}">
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-save me-1"></i>Simpan Semua Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
