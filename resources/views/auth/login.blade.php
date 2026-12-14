@extends('landing.layouts.app')

@section('title', 'Masuk - DonasiCare')

@php
    $loginBgImage = asset('images/bencana.jpg');
@endphp

@section('content')
<style>
    .auth-login-wrapper {
        padding: 48px 0 72px;
        background-color: #f8f9fa;
    }
    .auth-split-card {
        display: flex;
        min-height: 540px;
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.06);
    }
    .auth-left-panel {
        flex: 0 0 46%;
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 44px 36px;
        color: #ffffff;
    }
    .auth-left-panel::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(11, 37, 69, 0.72), rgba(255, 107, 26, 0.55));
        z-index: 1;
    }
    .auth-left-content {
        position: relative;
        z-index: 2;
    }
    .auth-right-panel {
        flex: 1;
        padding: 44px 48px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .auth-right-panel .form-control {
        position: relative;
        z-index: 2;
        color: #1f2937 !important;
        background-color: #ffffff !important;
        opacity: 1 !important;
        -webkit-text-fill-color: #1f2937 !important;
    }
    .auth-right-panel .form-control::placeholder {
        color: #9ca3af !important;
        -webkit-text-fill-color: #9ca3af !important;
        opacity: 1 !important;
    }
    .auth-right-panel .form-control:-webkit-autofill,
    .auth-right-panel .form-control:-webkit-autofill:hover,
    .auth-right-panel .form-control:-webkit-autofill:focus,
    .auth-right-panel .form-control:-webkit-autofill:active {
        -webkit-text-fill-color: #1f2937 !important;
        -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
        caret-color: #1f2937 !important;
        transition: background-color 5000s ease-in-out 0s;
    }
    .btn-login-orange {
        background-color: #ff6b1a !important;
        border: 1px solid #ff6b1a !important;
        color: #ffffff !important;
        font-weight: 600;
        padding: 11px 16px;
        border-radius: 7px;
    }
    .btn-login-orange:hover {
        background-color: #e55a0e !important;
        border-color: #e55a0e !important;
        color: #ffffff !important;
    }
    @media (max-width: 991.98px) {
        .auth-split-card {
            flex-direction: column;
            min-height: auto;
        }
        .auth-left-panel {
            flex: none;
            min-height: 240px;
            padding: 32px 24px;
        }
        .auth-right-panel {
            padding: 32px 24px;
        }
    }
</style>

<section class="auth-login-wrapper">
    <div class="container">
        <div class="auth-split-card">
            {{-- Panel Kiri: Background Foto --}}
            <div class="auth-left-panel" style="background-image: url('{{ $loginBgImage }}');">
                <div class="auth-left-content">
                    <h2 class="h2 fw-bold text-white mb-3">Masuk &amp; Lihat Dampak Kebaikan Anda</h2>
                    <p class="mb-0 text-white" style="opacity: 0.92; line-height: 1.65;">
                        Masuk ke akun Anda untuk melanjutkan donasi dan memantau perjalanan kebaikan yang telah Anda mulai bersama DonasiCare.
                    </p>
                </div>
            </div>

            {{-- Panel Kanan: Form Login --}}
            <div class="auth-right-panel">
                <div class="d-flex justify-content-end mb-2">
                    <a href="{{ route('home') }}" class="text-decoration-none fw-bold fs-5" style="color: #0b2545;">
                        Donasi<span style="color: #ff6b1a;">Care</span>
                    </a>
                </div>

                <h1 class="h3 fw-bold text-dark mb-1">Masuk</h1>
                <p class="text-muted small mb-4">Akses akun Anda dan lanjutkan kontribusi untuk masa depan.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Masukkan email"
                               autocomplete="email"
                               required
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleLoginPassword(this)" aria-label="Lihat password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-login-orange w-100">
                        Masuk
                    </button>
                </form>

                <div class="text-center my-3 small text-muted">Atau</div>

                <a href="{{ route('auth.google') }}"
                   class="btn btn-outline-dark w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2 mb-2"
                   style="border-radius: 7px; border-color: #dadce0;">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.37 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>

                <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100 py-2 fw-semibold" style="border-radius: 7px;">
                    Buat Akun
                </a>

                <div class="text-center mt-4 small text-muted">
                    &copy; DonasiCare {{ date('Y') }} - All Rights Reserved
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function toggleLoginPassword(btn) {
        const input = document.getElementById('password');
        const icon = btn.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }
</script>
@endsection