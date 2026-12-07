@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Manajemen Admin</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengguna & Administrator</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <button type="button" class="btn btn-primary btn-sm rounded-5 px-3" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus-fill me-1"></i>Tambah Admin Baru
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
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-6">
                <h5 class="mb-0 fw-bold">Daftar Akun Administrator DonasiCare</h5>
                <p class="mb-0 text-secondary font-13">Kelola hak akses dan staf operasional sistem DonasiCare</p>
            </div>
            <div class="col-12 col-md-6">
                <form action="{{ route('admin.users') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                    <div class="input-group input-group-sm" style="max-width: 300px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Administrator</th>
                        <th>Email</th>
                        <th>WhatsApp / Telepon</th>
                        <th>Peran (Role)</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset($u->avatar ?? 'admin/images/avatars/01.png') }}" class="rounded-circle me-3" width="38" height="38" alt="">
                                    <div>
                                        <h6 class="mb-0 font-14 fw-bold">{{ $u->name }}</h6>
                                        <span class="text-secondary font-12">{{ $u->role === 'superadmin' ? 'Pemilik Sistem' : 'Staf Pengelola' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->phone ?? '-' }}</td>
                            <td>
                                @if($u->role === 'superadmin')
                                    <span class="badge bg-danger">Super Admin</span>
                                @elseif($u->role === 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @elseif($u->role === 'donatur')
                                    <span class="badge bg-info text-dark">Donatur</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($u->role) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($u->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="font-12 text-secondary">{{ $u->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    @if($u->role !== 'superadmin')
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#delUserModal{{ $u->id }}" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.users.update', $u->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Akun Admin: {{ $u->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $u->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                                                <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Password Baru (Kosongkan bila tidak diubah)</label>
                                                <div class="position-relative">
                                                    <input type="password"
                                                           id="editPasswordInput{{ $u->id }}"
                                                           name="password"
                                                           class="form-control pe-5"
                                                           autocomplete="new-password"
                                                           placeholder="••••••••">
                                                    <button type="button"
                                                            class="btn btn-link text-secondary position-absolute top-50 end-0 translate-middle-y text-decoration-none px-3 toggle-password-btn"
                                                            data-target="editPasswordInput{{ $u->id }}"
                                                            aria-label="Tampilkan atau sembunyikan password">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Nomor Telepon/WA</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $u->phone }}">
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label font-13 fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="superadmin" {{ $u->role === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                        <option value="donatur" {{ $u->role === 'donatur' ? 'selected' : '' }}>Donatur</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label font-13 fw-semibold">Status Akun <span class="text-danger">*</span></label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="active" {{ $u->status === 'active' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="inactive" {{ $u->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                                    </select>
                                                </div>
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

                        @if($u->role !== 'superadmin')
                        <div class="modal fade" id="delUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Konfirmasi Hapus Admin</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menghapus akun admin <strong>{{ $u->name }}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Tidak ada akun admin yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} admin</span>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Administrator Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="admin@royalheart.test" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password"
                                   id="createPasswordInput"
                                   name="password"
                                   class="form-control pe-5"
                                   autocomplete="new-password"
                                   placeholder="Minimal 6 karakter"
                                   minlength="6"
                                   required>
                            <button type="button"
                                    class="btn btn-link text-secondary position-absolute top-50 end-0 translate-middle-y text-decoration-none px-3 toggle-password-btn"
                                    data-target="createPasswordInput"
                                    aria-label="Tampilkan atau sembunyikan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label font-13 fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="admin" selected>Admin</option>
                                <option value="donatur">Donatur</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label font-13 fw-semibold">Status Akun <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" selected>Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');

            if (icon) {
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            }
        });
    });
});
</script>
@endsection