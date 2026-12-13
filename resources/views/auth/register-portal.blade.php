@extends('landing.layouts.app')

@section('title', 'Daftar Akun Donatur - RoyalHeart')

@push('styles')
<style>
    .portal-section {
        background-color: #f8f9fa;
        padding: 48px 0 72px;
    }
    .portal-card-main {
        background: #ffffff;
        border-radius: 10px;
        padding: 40px 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }
    .role-choice-card {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        min-height: 205px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        text-decoration: none;
        color: inherit;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
        max-width: 560px;
        margin: 0 auto;
    }
    .role-choice-card:hover {
        border-color: #ff6b1a;
        box-shadow: 0 10px 24px rgba(255, 107, 26, 0.12);
        transform: translateY(-3px);
    }
    .role-text {
        position: relative;
        z-index: 2;
        max-width: 75%;
    }
    .role-watermark {
        position: absolute;
        right: 16px;
        top: 14px;
        opacity: 0.16;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<section class="portal-section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Register</li>
            </ol>
        </nav>

        <div class="portal-card-main">
            <h1 class="h3 fw-bold text-center text-dark mb-2">Bergabung sebagai Donatur RoyalHeart</h1>
            <p class="text-muted text-center mx-auto mb-5" style="max-width: 620px;">
                Lanjutkan ke halaman pendaftaran akun donatur untuk mulai berdonasi, berkontribusi, dan memantau riwayat kebaikan Anda.
            </p>

            <a href="{{ route('register.role', ['role' => 'donatur']) }}" class="role-choice-card">
                <div class="role-text">
                    <h3 class="h5 fw-bold text-dark mb-2">Lanjutkan Pendaftaran Donatur</h3>
                    <p class="small text-muted mb-0">
                        Berdonasi secara reguler, berkontribusi, dan tetap terhubung dengan perjalanan RoyalHeart.
                    </p>
                </div>
                <div class="role-watermark">
                    <i class="fas fa-hand-holding-heart fa-5x text-secondary"></i>
                </div>
            </a>

            <div class="text-center mt-4 small text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #ff6b1a;">Masuk di sini</a>
            </div>
        </div>
    </div>
</section>
@endsection