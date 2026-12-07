@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Kotak Pesan</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Pesan Masuk dari Pengunjung</li>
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

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-12 col-md-6">
                <h5 class="mb-0 fw-bold">Pesan & Pertanyaan Masuk</h5>
                <p class="mb-0 text-secondary font-13">Pesan yang dikirimkan masyarakat atau calon mitra melalui form kontak website</p>
            </div>
            <div class="col-12 col-md-6">
                <form action="{{ route('admin.contacts') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                    <select name="status" class="form-select form-select-sm" style="max-width: 150px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                        <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                        <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Sudah Dibalas</option>
                    </select>
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama / email..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 font-14">
                <thead class="table-light">
                    <tr>
                        <th>Pengirim</th>
                        <th>Subjek / Topik</th>
                        <th>Pesan Singkat</th>
                        <th>Status</th>
                        <th>Waktu Masuk</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $msg)
                        <tr class="{{ $msg->status === 'unread' ? 'table-warning bg-opacity-25' : '' }}">
                            <td>
                                <div>
                                    <h6 class="mb-0 font-14 fw-bold">{{ $msg->name }}</h6>
                                    <span class="text-secondary font-12">{{ $msg->email }} {{ $msg->phone ? '• ' . $msg->phone : '' }}</span>
                                </div>
                            </td>
                            <td><strong class="font-13 text-dark">{{ $msg->subject ?? 'Pesan Umum' }}</strong></td>
                            <td><span class="text-secondary font-13">{{ Str::limit($msg->message, 60) }}</span></td>
                            <td>
                                @if($msg->status === 'unread')
                                    <span class="badge bg-warning text-dark">Baru</span>
                                @elseif($msg->status === 'read')
                                    <span class="badge bg-info text-dark">Dibaca</span>
                                @else
                                    <span class="badge bg-success">Dibalas</span>
                                @endif
                            </td>
                            <td class="font-12 text-secondary">{{ $msg->created_at->diffForHumans() }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#viewMsgModal{{ $msg->id }}">
                                        <i class="bi bi-envelope-open-fill"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-5 px-2" data-bs-toggle="modal" data-bs-target="#delMsgModal{{ $msg->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="viewMsgModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Pesan dari: {{ $msg->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="p-3 bg-light rounded mb-3 font-14">
                                            <div class="mb-1"><strong>Email:</strong> <a href="mailto:{{ $msg->email }}">{{ $msg->email }}</a></div>
                                            @if($msg->phone)
                                                <div class="mb-1"><strong>WhatsApp:</strong> <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $msg->phone) }}" target="_blank">{{ $msg->phone }}</a></div>
                                            @endif
                                            <div><strong>Subjek:</strong> {{ $msg->subject }}</div>
                                        </div>
                                        <div class="p-3 border rounded bg-white font-14">
                                            <strong>Isi Pesan:</strong>
                                            <p class="mt-2 mb-0 text-secondary" style="white-space: pre-line;">{{ $msg->message }}</p>
                                        </div>
                                        <hr>
                                        <form action="{{ route('admin.contacts.status', $msg->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            <label class="font-13 fw-semibold text-secondary">Ubah Status:</label>
                                            <select name="status" class="form-select form-select-sm" style="max-width: 160px;" onchange="this.form.submit()">
                                                <option value="unread" {{ $msg->status === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                                                <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                                                <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>Sudah Dibalas</option>
                                            </select>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        @if($msg->email)
                                            <a href="mailto:{{ $msg->email }}?subject=Balasan:%20{{ urlencode($msg->subject) }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-reply-fill me-1"></i>Balas via Email
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="delMsgModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.contacts.destroy', $msg->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Hapus Pesan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="font-14 text-secondary">Apakah Anda yakin ingin menghapus pesan dari <strong>{{ $msg->name }}</strong>?</p>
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
                            <td colspan="6" class="text-center py-4 text-secondary">Tidak ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="font-13 text-secondary">Menampilkan {{ $contacts->firstItem() ?? 0 }} - {{ $contacts->lastItem() ?? 0 }} dari {{ $contacts->total() }} pesan</span>
            {{ $contacts->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
