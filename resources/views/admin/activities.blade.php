@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Aktivitas Admin</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Log Audit & Aktivitas</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-5">
                <h5 class="mb-0 fw-bold">Riwayat Aktivitas & Audit Trail</h5>
                <p class="mb-0 text-secondary font-13">Pencatatan tindakan administrator dalam pengelolaan sistem DonasiCare</p>
            </div>
            <div class="col-12 col-md-7">
                <form action="{{ route('admin.activities') }}" method="GET" class="row g-2 justify-content-md-end">
                    <div class="col-auto">
                        <select name="module" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Modul</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Cari aksi / deskripsi..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    @if(request('module') || request('search'))
                        <div class="col-auto">
                            <a href="{{ route('admin.activities') }}" class="btn btn-light btn-sm"><i class="bi bi-x-circle"></i></a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Waktu Kejadian</th>
                        <th>Administrator</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Detail Keterangan</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $act)
                        <tr>
                            <td class="font-13 text-secondary">{{ $act->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person-badge-fill"></i>
                                    </div>
                                    <span class="fw-semibold">{{ $act->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">{{ $act->action }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $act->module }}</span></td>
                            <td class="font-13 text-dark">{{ $act->description }}</td>
                            <td><code>{{ $act->ip_address ?? '127.0.0.1' }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada catatan aktivitas admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $activities->firstItem() ?? 0 }} - {{ $activities->lastItem() ?? 0 }} dari {{ $activities->total() }} log</span>
            {{ $activities->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
