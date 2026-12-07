@extends('landing.layouts.app')

@section('title', 'Buat Akun - RoyalHeart')

@php
    $selectedRole = in_array(old('role', $role ?? 'donatur'), ['donatur', 'admin'])
        ? old('role', $role ?? 'donatur')
        : 'donatur';
@endphp

@section('content')
<style>
    .register-section {
        background-color: #f8f9fa;
        padding: 48px 0 72px;
    }
    .register-card {
        background: #ffffff;
        border-radius: 10px;
        padding: 36px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.06);
        max-width: 500px;
        margin: 0 auto;
    }
    .role-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .role-option input[type="radio"] {
        display: none;
    }
    .role-option label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1.5px solid #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.9rem;
        color: #495057;
        transition: all 0.2s ease;
        background: #ffffff;
        margin-bottom: 0;
    }
    .role-option input[type="radio"]:checked + label {
        border-color: #ff6b1a;
        background-color: #fff5f0;
        color: #ff6b1a;
    }
    .btn-orange {
        background-color: #ff6b1a !important;
        color: #ffffff !important;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }
    .btn-orange:hover {
        background-color: #e55a0e !important;
    }
    .btn-toggle-pass {
        border-color: #ced4da;
        background: #ffffff;
        color: #6c757d;
        z-index: 5;
    }
    .btn-toggle-pass:hover {
        background: #f1f3f5;
        color: #212529;
    }
</style>

<section class="register-section">
    <div class="container">
        <div class="register-card">
            <h1 class="h4 fw-bold text-dark mb-1">Buat Akun Baru</h1>
            <p class="text-muted small mb-4">Pilih peran dan lengkapi data di bawah untuk bergabung bersama RoyalHeart.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-medium">Daftar Sebagai <span class="text-danger">*</span></label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" id="role_donatur" name="role" value="donatur" {{ $selectedRole === 'donatur' ? 'checked' : '' }}>
                            <label for="role_donatur">
                                <i class="fas fa-hand-holding-heart"></i> Donatur
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_admin" name="role" value="admin" {{ $selectedRole === 'admin' ? 'checked' : '' }}>
                            <label for="role_admin">
                                <i class="fas fa-user-shield"></i> Admin
                            </label>
                        </div>
                    </div>
                    @error('role')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label small fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap"
                           required
                           autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-medium">Email <span class="text-danger">*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter"
                               required>
                        <button type="button" class="btn btn-outline-secondary btn-toggle-pass" onclick="togglePassword('password', this)" aria-label="Lihat password">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-medium">Konfirmasi Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                        <button type="button" class="btn btn-outline-secondary btn-toggle-pass" onclick="togglePassword('password_confirmation', this)" aria-label="Lihat konfirmasi password">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-orange w-100">
                    Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-3 small text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #ff6b1a;">Masuk</a>
            </div>
        </div>
    </div>
</section>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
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