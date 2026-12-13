@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kegiatan Sosial</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Manajemen Kegiatan & Event</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <button type="button" class="btn btn-primary btn-sm rounded-5 px-3" data-bs-toggle="modal" data-bs-target="#createEventModal">
            <i class="bi bi-calendar-plus me-1"></i>Tambah Kegiatan
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
    <div class="text-white">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-6">
                <h5 class="mb-0 fw-bold">Daftar Kegiatan & Event Relawan</h5>
                <p class="mb-0 text-secondary font-13">Kelola program aksi lapangan dan partisipasi relawan kemanusiaan</p>
            </div>
            <div class="col-12 col-md-6">
                <form action="{{ route('admin.events') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                    <div class="input-group input-group-sm" style="max-width: 300px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul / lokasi..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Kegiatan</th>
                        <th>Lokasi</th>
                        <th>Tanggal Pelaksanaan</th>
                        <th>Target Relawan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $ev)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @php
                                        $eventBanner = $ev->banner_image;
                                        $eventFallback = asset('landing/images/volunteers-filling-cardboard-boxes-2021-08-30-02-11-37-utc.jpg');

                                        if (empty($eventBanner)) {
                                            $eventImageUrl = $eventFallback;
                                        } elseif (filter_var($eventBanner, FILTER_VALIDATE_URL)) {
                                            $eventImageUrl = $eventBanner;
                                        } elseif (str_starts_with($eventBanner, 'storage/')) {
                                            $eventImageUrl = asset($eventBanner);
                                        } elseif (str_starts_with($eventBanner, 'landing/')) {
                                            $eventImageUrl = asset($eventBanner);
                                        } else {
                                            // File upload Laravel disimpan di storage/app/public/events/...
                                            $eventImageUrl = asset('storage/' . ltrim($eventBanner, '/'));
                                        }
                                    @endphp
                                    <img src="{{ $eventImageUrl }}"
                                         class="rounded me-3 object-fit-cover"
                                         style="width:60px;height:45px;object-fit:cover;flex-shrink:0;"
                                         alt="Foto {{ $ev->title }}"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='{{ $eventFallback }}';">
                                    <div>
                                        <h6 class="mb-0 font-14 fw-bold">{{ $ev->title }}</h6>
                                        <span class="text-secondary font-12">{{ Str::limit($ev->description, 50) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-secondary font-13"><i class="bi bi-geo-alt text-danger me-1"></i>{{ $ev->location ?? '-' }}</span></td>
                            <td class="font-13">{{ $ev->event_date ? $ev->event_date->format('d M Y, H:i') : '-' }} WIB</td>
                            <td><span class="badge bg-light text-primary border font-13">{{ $ev->target_volunteers }} Relawan</span></td>
                            <td>
                                @if($ev->status === 'upcoming')
                                    <span class="badge bg-warning text-dark">Akan Datang</span>
                                @elseif($ev->status === 'ongoing')
                                    <span class="badge bg-success">Berlangsung</span>
                                @else
                                    <span class="badge bg-secondary">Selesai</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#editEventModal{{ $ev->id }}" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#delEventModal{{ $ev->id }}" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editEventModal{{ $ev->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.events.update', $ev->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Kegiatan: {{ $ev->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control" value="{{ $ev->title }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Lokasi <span class="text-danger">*</span></label>
                                                <input type="text" name="location" class="form-control" value="{{ $ev->location }}" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label font-13 fw-semibold">Waktu Kegiatan <span class="text-danger">*</span></label>
                                                    <input type="datetime-local" name="event_date" class="form-control" value="{{ $ev->event_date ? $ev->event_date->format('Y-m-d\TH:i') : '' }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label font-13 fw-semibold">Target Relawan</label>
                                                    <input type="number" name="target_volunteers" class="form-control" value="{{ $ev->target_volunteers }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Status Kegiatan</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="upcoming" {{ $ev->status === 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                                                    <option value="ongoing" {{ $ev->status === 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                                                    <option value="completed" {{ $ev->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                                                <textarea name="description" class="form-control" rows="3" required>{{ $ev->description }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label font-13 fw-semibold">Foto Banner</label>
                                                <input type="file" name="banner_image" class="form-control" accept="image/*">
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

                        <div class="modal fade" id="delEventModal{{ $ev->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.events.destroy', $ev->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Hapus Kegiatan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menghapus kegiatan <strong>"{{ $ev->title }}"</strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada kegiatan sosial yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} kegiatan</span>
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="createEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kegiatan Sosial Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Aksi Bersih Pantai & Tanam Pohon" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Pantai Tirang, Semarang" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label font-13 fw-semibold">Waktu Kegiatan <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="event_date" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime('+7 days')) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label font-13 fw-semibold">Target Relawan</label>
                            <input type="number" name="target_volunteers" class="form-control" placeholder="50" value="30">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Status Kegiatan</label>
                        <select name="status" class="form-select" required>
                            <option value="upcoming" selected>Akan Datang</option>
                            <option value="ongoing">Berlangsung</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Rincian kegiatan aksi sosial..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-13 fw-semibold">Foto Banner</label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Kegiatan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
