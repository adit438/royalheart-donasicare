@extends('landing.layouts.app')

@section('content')
  @php
    $activeSlug = request()->query('event') ?? request()->route('slug') ?? 'bakti-sosial';

    $eventsCatalog = [
      'bakti-sosial' => [
        'title' => 'Bakti Sosial Bersih Lingkungan & Edukasi Sampah',
        'date' => '15 Desember 2026',
        'time' => '08:00 - 14:00 WIB',
        'location' => 'Jakarta Pusat',
        'quota' => '150 Peserta',
        'image' => 'landing/images/volunteers-with-garbage-outdoors-2021-08-28-11-56-56-utc.jpg',
        'description' => 'Aksi gotong royong pembersihan aliran sungai dan workshop pemilahan sampah plastik bersama komunitas lokal. Selain aksi bersih-bersih, peserta juga mendapatkan edukasi pemilahan sampah organik dan anorganik serta praktik daur ulang sederhana.',
        'form_url' => 'https://docs.google.com/forms/d/e/1FAIpQLSewyRQ3_O0Zd0ICHHhjVyXhE5nBa2RJoNXBKiXv69HODQyspA/viewform?usp=dialog',
        'rundown' => [
          ['time' => '08:00 - 08:30', 'agenda' => 'Registrasi & Pengambilan Perlengkapan', 'note' => 'Kaos, sarung tangan, trash bag disediakan panitia'],
          ['time' => '08:30 - 09:00', 'agenda' => 'Briefing & Pembagian Kelompok Aksi', 'note' => 'Dipandu oleh koordinator lapangan'],
          ['time' => '09:00 - 12:00', 'agenda' => 'Aksi Bersih Lingkungan & Pemilahan Sampah', 'note' => 'Penyisiran area target dan pemilahan sampah plastik'],
          ['time' => '12:00 - 13:00', 'agenda' => 'Makan Siang & Istirahat', 'note' => 'Disediakan konsumsi oleh panitia'],
          ['time' => '13:00 - 14:00', 'agenda' => 'Workshop Edukasi Daur Ulang & Penutupan', 'note' => 'Sesi tanya jawab dan pembagian sertifikat relawan'],
        ],
      ],
      'packing-bantuan' => [
        'title' => 'Packing & Distribusi Bantuan Pakaian Musim Dingin',
        'date' => '22 Desember 2026',
        'time' => '09:00 - 16:00 WIB',
        'location' => 'Bandung',
        'quota' => '100 Peserta',
        'image' => 'landing/images/young-volunteers-packing-clothes-2021-09-01-15-27-23-utc.jpg',
        'description' => 'Mempersiapkan ribuan selimut, baju hangat, dan paket sembako untuk disalurkan ke korban bencana alam. Relawan akan membantu proses sortir, pengemasan, serta penyiapan logistik pengiriman secara tertib dan terukur.',
        'form_url' => 'https://docs.google.com/forms/d/e/1FAIpQLSewyRQ3_O0Zd0ICHHhjVyXhE5nBa2RJoNXBKiXv69HODQyspA/viewform?usp=dialog',
        'rundown' => [
          ['time' => '09:00 - 09:30', 'agenda' => 'Registrasi Relawan & Briefing Posko', 'note' => 'Pembagian tugas sortir, packing, dan pendataan'],
          ['time' => '09:30 - 12:00', 'agenda' => 'Sortir Baju Hangat, Selimut & Sembako', 'note' => 'Pengecekan kelayakan barang dan pengelompokan jenis'],
          ['time' => '12:00 - 13:00', 'agenda' => 'Istirahat & Makan Siang', 'note' => 'Disediakan konsumsi oleh panitia'],
          ['time' => '13:00 - 15:00', 'agenda' => 'Pengemasan Paket Bantuan & Pelabelan', 'note' => 'Penyusunan dus bantuan sesuai kebutuhan distribusi'],
          ['time' => '15:00 - 16:00', 'agenda' => 'Pemuatan Logistik & Penutupan', 'note' => 'Pengecekan akhir jumlah paket dan dokumentasi'],
        ],
      ],
      'konser-amal' => [
        'title' => 'Konser Amal & Penggalangan Dana Peduli Anak',
        'date' => '05 Januari 2027',
        'time' => '10:00 - 15:00 WIB',
        'location' => 'Surabaya',
        'quota' => '200 Peserta',
        'image' => 'landing/images/male-volunteer-holding-cardboard-box-2021-09-01-15-27-23-utc.jpg',
        'description' => 'Pertunjukan seni dan pelelangan karya seni amal demi mengumpulkan dana operasional rumah singgah. Seluruh dukungan dan partisipasi hadirin ditujukan untuk menunjang kebutuhan harian dan pembinaan anak-anak di rumah singgah.',
        'form_url' => 'https://docs.google.com/forms/d/e/1FAIpQLSewyRQ3_O0Zd0ICHHhjVyXhE5nBa2RJoNXBKiXv69HODQyspA/viewform?usp=dialog',
        'rundown' => [
          ['time' => '10:00 - 10:30', 'agenda' => 'Registrasi Peserta & Pembukaan Acara', 'note' => 'Sambutan panitia dan pemaparan program rumah singgah'],
          ['time' => '10:30 - 12:00', 'agenda' => 'Pertunjukan Seni & Penampilan Amal', 'note' => 'Penampilan seni musik dan kreativitas peserta'],
          ['time' => '12:00 - 13:00', 'agenda' => 'Istirahat & Kunjungan Area Karya', 'note' => 'Peninjauan karya seni yang akan dilelang'],
          ['time' => '13:00 - 14:30', 'agenda' => 'Pelelangan Karya Seni & Penggalangan Dana', 'note' => 'Sesi lelang terbuka dan pengumpulan donasi'],
          ['time' => '14:30 - 15:00', 'agenda' => 'Rekapitulasi Sementara & Penutupan', 'note' => 'Penutupan acara dan dokumentasi bersama'],
        ],
      ],
    ];

    $detail = $eventsCatalog[$activeSlug] ?? $eventsCatalog['bakti-sosial'];
  @endphp

  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Event Details</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li><a href="{{ route('events.index') }}" class="white">Events</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">{{ $detail['title'] }}</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Event Detail Section Start -->
  <section class="event-detail-section py-5">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-8">
          <img src="{{ asset($detail['image']) }}"
               alt="{{ $detail['title'] }}"
               class="w-100 rounded mb-4"
               style="max-height: 440px; object-fit: cover;">

          <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded mb-4 text-muted small">
            <div><i class="far fa-calendar-alt primary me-1"></i> Tanggal: <strong>{{ $detail['date'] }}</strong></div>
            <div><i class="far fa-clock primary me-1"></i> Waktu: <strong>{{ $detail['time'] }}</strong></div>
            <div><i class="fas fa-map-marker-alt primary me-1"></i> Lokasi: <strong>{{ $detail['location'] }}</strong></div>
            <div><i class="fas fa-users primary me-1"></i> Kuota: <strong>{{ $detail['quota'] }}</strong></div>
          </div>

          <h2 class="mb-3">{{ $detail['title'] }}</h2>
          <p class="text-muted leading-relaxed mb-4">{{ $detail['description'] }}</p>

          <h4 class="mb-3">Jadwal Susunan Acara (Rundown):</h4>
          <div class="table-responsive mb-4">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th style="width: 160px;">Waktu</th>
                  <th>Agenda Kegiatan</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($detail['rundown'] as $item)
                  <tr>
                    <td>{{ $item['time'] }}</td>
                    <td>{{ $item['agenda'] }}</td>
                    <td>{{ $item['note'] }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- Sidebar Registration -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm p-4 bg-light">
            <h4 class="blue mb-3 pb-2 border-bottom">Daftar Sebagai Peserta</h4>
            <p class="small text-muted mb-4">Pendaftaran terbuka untuk umum dan tidak dipungut biaya apapun (Gratis). Silakan isi formulir pendaftaran melalui Google Form.</p>

            <a href="{{ $detail['form_url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary w-100 py-2 fw-bold text-decoration-none">
              Daftar via Google Form <i class="fas fa-external-link-alt ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Event Detail Section End -->
@endsection