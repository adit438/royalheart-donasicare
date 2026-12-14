@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">Relawan Kami</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Beranda</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Relawan</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Volunteer Section Starts -->
  <section class="volunteer py-5">
    <div class="container">
      <div class="row align-items-center gx-lg-5 gy-5">
        <div class="col-lg-6 order-2 order-lg-1">
          <div class="row gy-4">
            @php
              $volunteers = [
                ['name' => 'Aisyah Putri', 'role' => 'Koordinator Lapangan', 'img' => 'landing/images/aisyahputri.jpg'],
                ['name' => 'Budi Pratama', 'role' => 'Logistik & Distribusi', 'img' => 'landing/images/budipratama.jpg'],
                ['name' => 'Citra Kirana', 'role' => 'Fasilitator Edukasi', 'img' => 'landing/images/citrakirana.jpg'],
                ['name' => 'Dian Rahayu', 'role' => 'Pelayanan Medis', 'img' => 'landing/images/dianrahayu.jpg'],
              ];
            @endphp
            @foreach ($volunteers as $v)
              <div class="col-sm-6">
                <div class="volunteer-box position-relative overflow-hidden rounded-3 shadow-sm">
                  <div class="volunteer-img">
                    <img src="{{ asset($v['img']) }}" alt="{{ $v['name'] }}" class="w-100" style="height: 300px; object-fit: cover; object-position: top;">
                  </div>
                  <div class="overlay"></div>
                  <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                    <h4 class="mb-1">{{ $v['name'] }}</h4>
                    <span class="white small">{{ $v['role'] }}</span>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="col-lg-6 order-1 order-lg-2">
          <div class="text-center text-lg-start">
            <span class="h4 fw-bold blue playfair">Bergabung Bersama Kami</span>
            <h2 class="mt-2 mb-3">Jadilah Bagian dari Relawan Kemanusiaan DonasiCare</h2>
            <p class="text-muted mb-4">
              Setiap detik waktu, tenaga, dan kepedulian yang Anda berikan membantu mempercepat penyaluran bantuan pendidikan, pangan, kesehatan, dan logistik bencana ke masyarakat yang membutuhkan.
            </p>
            <div class="row g-3 mb-4 text-start">
              <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                  <h6 class="fw-bold blue mb-1"><i class="fas fa-hands-helping primary me-2"></i>Aksi Lapangan</h6>
                  <p class="small text-muted mb-0">Terlibat langsung dalam distribusi bantuan dan bakti sosial di berbagai kota.</p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                  <h6 class="fw-bold blue mb-1"><i class="fas fa-certificate primary me-2"></i>Sertifikat Relawan</h6>
                  <p class="small text-muted mb-0">Dapatkan pengalaman sosial nyata serta sertifikat resmi keikutsertaan.</p>
                </div>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
              <a href="{{ route('events.index') }}" class="btn-primary text-decoration-none">Lihat Jadwal Kegiatan</a>
              <a href="{{ route('contact') }}" class="btn btn-outline-primary py-2 px-4 fw-semibold">Daftar Relawan</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Volunteer Section Ends -->
@endsection
