@extends('landing.layouts.app')

@section('title', 'Edit Profil - RoyalHeart')

@php
    $user = $user ?? Auth::user();
    $hasCustomAvatar = !empty($user->avatar) || !empty($user->foto) || !empty($user->photo);
@endphp

@section('content')
<style>
    .profile-edit-section {
        background-color: #f8f9fa;
        padding: 48px 0 72px;
    }
    .profile-edit-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 36px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
        max-width: 680px;
        margin: 0 auto;
    }
    .profile-avatar-box {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #e9ecef;
        background-color: #e9ecef;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-avatar-box img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block !important;
    }
    .profile-edit-card .form-control {
        display: block !important;
        width: 100% !important;
        min-height: 44px !important;
        padding: 10px 14px !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        color: #1f2937 !important;
        background-color: #ffffff !important;
        border: 1px solid #ced4da !important;
        border-radius: 8px !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    .profile-edit-card .form-control:focus {
        border-color: #ff6b1a !important;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 26, 0.15) !important;
        outline: none !important;
    }
    .profile-edit-card .form-control[readonly],
    .profile-edit-card .form-control:disabled {
        background-color: #f1f3f5 !important;
        color: #374151 !important;
        opacity: 1 !important;
        -webkit-text-fill-color: #374151 !important;
    }
    .btn-save-profile {
        background-color: #ff6b1a !important;
        border: 1px solid #ff6b1a !important;
        color: #ffffff !important;
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 8px;
    }
    .btn-save-profile:hover {
        background-color: #e55a0e !important;
        border-color: #e55a0e !important;
        color: #ffffff !important;
    }
</style>

<section class="profile-edit-section">
    <div class="container">
        <div class="profile-edit-card">
            <h1 class="h3 fw-bold mb-4" style="color: #ff6b1a;">Edit Profil</h1>

            @if (session('status') === 'profile-updated' || session('success'))
                <div class="alert alert-success py-2 small mb-4">
                    {{ session('success') ?? 'Profil berhasil diperbarui.' }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileUpdateForm">
                @csrf
                {{-- Jika route('profile.update') memakai PUT/PATCH di web.php, ubah @method('PATCH') sesuai route --}}
                @method('PATCH')

                <input type="hidden" name="remove_avatar" id="removeAvatarInput" value="0">

                <div class="text-center mb-4">
                    <div class="profile-avatar-box mb-3">
                        <img id="avatarPreview"
                             src="{{ $user->avatar_url ?? asset('admin/images/avatars/default.png') }}"
                             data-default-src="{{ $user->avatar_url ?? asset('admin/images/avatars/default.png') }}"
                             alt="{{ $user->name }}">
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <label for="avatarInput" class="btn btn-sm btn-outline-secondary px-3 py-2 mb-0" style="cursor: pointer; border-radius: 7px;">
                            Pilih Foto Profil
                        </label>

                        @if ($hasCustomAvatar)
                            <button type="button"
                                    id="btnRemoveAvatar"
                                    class="btn btn-sm btn-outline-danger px-3 py-2"
                                    style="border-radius: 7px;">
                                <i class="fas fa-trash-alt me-1"></i> Hapus Foto
                            </button>
                        @endif
                    </div>

                    <input type="file"
                           id="avatarInput"
                           name="avatar"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="d-none">
                    <div class="form-text small text-muted mt-2">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </div>
                    @error('avatar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold text-dark">Nama Lengkap</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap"
                           required>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold text-dark">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ $user->email }}"
                           class="form-control"
                           readonly>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
                       class="btn btn-outline-secondary px-4 py-2"
                       style="border-radius: 8px;">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-save-profile">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const removeAvatarInput = document.getElementById('removeAvatarInput');
        const btnRemoveAvatar = document.getElementById('btnRemoveAvatar');

        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    if (removeAvatarInput) {
                        removeAvatarInput.value = '0';
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        if (btnRemoveAvatar && avatarPreview && removeAvatarInput) {
            btnRemoveAvatar.addEventListener('click', function () {
                removeAvatarInput.value = '1';
                if (avatarInput) {
                    avatarInput.value = '';
                }
                avatarPreview.src = "{{ asset('admin/images/avatars/default.png') }}";
                btnRemoveAvatar.classList.add('d-none');
            });
        }
    });
</script>
@endsection