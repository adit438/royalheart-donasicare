@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">Galeri Kegiatan</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Beranda</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Galeri</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Gallery Section Starts -->
  <section class="gallery-masonary py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="h4 fw-bold blue playfair">Galeri Kami</span>
        <h2 class="mt-1 mb-0">Dokumentasi Penyaluran Bantuan &amp; Aksi Sosial</h2>
      </div>

      @php
        $galleryImages = [
          ['src' => 'landing/images/programpendidikananak.jpg', 'title' => 'Program Pendidikan Anak'],
          ['src' => 'landing/images/pantiasuhan-bunda-serayu.jpg', 'title' => 'Santunan Panti Asuhan'],
          ['src' => 'landing/images/relawan.jpeg', 'title' => 'Aksi Relawan Lapangan'],
          ['src' => 'landing/images/donation.jpeg', 'title' => 'Penyaluran Donasi Kemanusiaan'],
          ['src' => 'landing/images/bergabung.jpg', 'title' => 'Tim Relawan DonasiCare'],
          ['src' => 'landing/images/banner.jpeg', 'title' => 'Kegiatan Bakti Sosial'],
          ['src' => 'landing/images/volunteers-packing-clothes-2021-09-01-15-27-23-utc.jpg', 'title' => 'Pengumpulan Donasi Pakaian'],
          ['src' => 'landing/images/volunteers-filling-cardboard-boxes-2021-08-30-02-11-37-utc.jpg', 'title' => 'Pengemasan Paket Sembako'],
          ['src' => 'landing/images/volunteer-with-garbage-outdoors-2021-08-28-11-56-56-utc.jpg', 'title' => 'Bakti Sosial Kebersihan Lingkungan'],
        ];
      @endphp

      <div class="row g-4">
        @foreach ($galleryImages as $img)
          <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100 bg-white">
              <a href="{{ asset($img['src']) }}" data-lightbox="gallery" class="d-block overflow-hidden">
                <img src="{{ asset($img['src']) }}"
                     alt="{{ $img['title'] }}"
                     class="w-100"
                     style="height: 250px; object-fit: cover;">
              </a>
              <div class="p-3 text-center">
                <h6 class="fw-bold blue mb-0">{{ $img['title'] }}</h6>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  <!-- Gallery Section Ends -->
@endsection
