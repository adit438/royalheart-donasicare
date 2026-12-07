@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Pusat Bantuan</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Panduan Penggunaan Sistem</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="avatar-lg bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="bi bi-question-circle-fill font-26"></i>
            </div>
            <div>
                <h4 class="mb-1 fw-bold">Panduan Administrator DonasiCare</h4>
                <p class="mb-0 text-secondary font-14">Petunjuk operasional lengkap untuk staf pengelola platform DonasiCare</p>
            </div>
        </div>

        <div class="accordion" id="helpAccordion">
            <div class="accordion-item border rounded-3 mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#help1">
                        1. Bagaimana Cara Memverifikasi Pembayaran Donasi?
                    </button>
                </h2>
                <div id="help1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
                    <div class="accordion-body font-14 text-secondary">
                        <ol class="mb-0">
                            <li>Buka menu <strong>Verifikasi Pembayaran</strong> pada sidebar.</li>
                            <li>Klik tombol <strong>Lihat Bukti</strong> untuk melihat foto struk transfer yang dikirim donatur.</li>
                            <li>Bila mutasi rekening yayasan sudah sesuai, klik tombol <strong>Terima</strong>. Sistem akan otomatis mengubah status donasi menjadi <em>Verified</em> dan menambah jumlah dana terkumpul pada kampanye terkait.</li>
                            <li>Bila bukti tidak valid atau dana belum masuk, klik tombol <strong>Tolak</strong> dan masukkan alasan penolakan.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="accordion-item border rounded-3 mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#help2">
                        2. Bagaimana Cara Menambahkan Kampanye Donasi Baru?
                    </button>
                </h2>
                <div id="help2" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                    <div class="accordion-body font-14 text-secondary">
                        <ol class="mb-0">
                            <li>Akses menu <strong>Kampanye Donasi &gt; Tambah Kampanye</strong>.</li>
                            <li>Isi judul, ringkasan, deskripsi lengkap, target dana, dan tanggal berakhirnya program.</li>
                            <li>Pilih kategori program yang relevan dan upload banner foto yang menarik dan berkualitas baik.</li>
                            <li>Pilih status <strong>Aktif</strong> agar langsung tampil di website publik DonasiCare, lalu klik <strong>Simpan</strong>.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="accordion-item border rounded-3 mb-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#help3">
                        3. Bagaimana Menambah dan Mengatur Hak Akses Admin?
                    </button>
                </h2>
                <div id="help3" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                    <div class="accordion-body font-14 text-secondary">
                        <p class="mb-2">Akses menu <strong>Manajemen Admin</strong>. Klik tombol <strong>Tambah Admin Baru</strong> untuk membuat staf pengelola baru.</p>
                        <ul>
                            <li><strong>Super Admin</strong>: Memiliki kontrol penuh atas seluruh pengaturan, manajemen admin, dan sistem.</li>
                            <li><strong>Admin</strong>: Dapat mengelola kampanye, verifikasi pembayaran, pesan, dan laporan donasi.</li>
                            <li><strong>Staf</strong>: Membantu operasional verifikasi transaksi dan pengecekan donasi harian.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border rounded-3 mb-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#help4">
                        4. Keamanan dan Audit Log Aktivitas
                    </button>
                </h2>
                <div id="help4" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                    <div class="accordion-body font-14 text-secondary">
                        Seluruh tindakan penting (seperti verifikasi donasi, pembuatan kampanye, perubahan status, dan penghapusan data) tercatat secara otomatis pada menu <strong>Aktivitas Admin</strong> lengkap dengan nama admin, modul, deskripsi aksi, waktu, dan IP Address untuk menjamin integritas serta transparansi.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
