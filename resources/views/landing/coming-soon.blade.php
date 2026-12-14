<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="id">
<head>
  @include('landing.layouts.head')
</head>
<body>

<section class="coming-soon position-relative min-vh-100 d-flex align-items-center">
  <div class="overlay"></div>
  <div class="container position-relative z-1 text-center py-5">
    <div class="coming-soon-inner white">
      <div class="coming-soon-title w-lg-75 m-auto mb-5">
        <span class="badge bg-warning text-dark px-3 py-2 mb-3 fw-bold">SEGERA HADIR</span>
        <h1 class="white mb-3">Fitur Baru Sedang Kami Siapkan</h1>
        <p class="h5 fw-normal mb-0 opacity-75">Halaman dan layanan baru DonasiCare sedang dalam tahap penyempurnaan untuk memberikan pengalaman berbagi yang lebih baik.</p>
      </div>
      <div class="countdown secondary w-lg-50 m-auto mb-5">
        <div class="row gy-4 justify-content-center">
          <div class="col-md-3 col-6">
            <div class="flip-card" id="days" data-num="14">
              <div class="label white">Hari</div>
              <div class="digit">
                <div class="top">14</div>
                <div class="bottom">14</div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="flip-card" id="hours" data-num="08">
              <div class="label white">Jam</div>
              <div class="digit">
                <div class="top">08</div>
                <div class="bottom">08</div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="flip-card" id="minutes" data-num="30">
              <div class="label white">Menit</div>
              <div class="digit">
                <div class="top">30</div>
                <div class="bottom">30</div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="flip-card" id="seconds" data-num="45">
              <div class="label white">Detik</div>
              <div class="digit">
                <div class="top">45</div>
                <div class="bottom">45</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-3 justify-content-center">
        <a href="{{ route('home') }}" class="btn-primary text-decoration-none">Kembali ke Beranda</a>
        <a href="{{ route('donate') }}" class="btn btn-outline-light py-2 px-4 fw-semibold">Donasi Sekarang</a>
      </div>
    </div>
  </div>
</section>

@include('landing.layouts.script')
</body>
</html>
