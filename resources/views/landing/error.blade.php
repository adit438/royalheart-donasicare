@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">Halaman Tidak Ditemukan (404)</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Beranda</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Error 404</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Error Section Starts -->
  <section class="error py-5">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6">
          <div class="error-left text-center">
            <img src="{{ asset('landing/images/error1.png') }}" alt="Halaman tidak ditemukan" class="img-fluid mx-auto" style="max-height: 360px; object-fit: contain;">
          </div>
        </div>
        <div class="col-lg-6">
          <div class="error-right text-center text-lg-start">
            <span class="h5 playfair blue fw-bold">Error 404</span>
            <h2 class="mb-3 mt-1">Maaf! Halaman Tidak Ditemukan</h2>
            <p class="text-muted mb-4">Halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau alamat URL yang dimasukkan kurang tepat.</p>

            <form action="{{ route('pages.search-result') }}" method="GET" class="mb-4">
              <div class="input-group">
                <input type="search" name="keyword" placeholder="Cari program donasi atau kegiatan..." class="form-control p-3 bg-light border">
                <button type="submit" class="btn-primary border-0 px-4"><i class="fa fa-search" aria-hidden="true"></i></button>
              </div>
            </form>

            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
              <a href="{{ route('home') }}" class="btn-secondary text-decoration-none"><i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda</a>
              <a href="{{ route('causes.index') }}" class="btn btn-outline-primary py-2 px-4 fw-semibold">Lihat Program Donasi</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Error Section Ends -->
@endsection
