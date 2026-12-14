@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">Testimoni</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Beranda</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Testimoni</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Testimonial Section Starts -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="h4 fw-bold blue playfair">Testimoni Donatur &amp; Relawan</span>
        <h2 class="mt-1 mb-0">Cerita &amp; Kepercayaan Mereka Bersama DonasiCare</h2>
      </div>

      @php
        $testimonials = [
          [
            'name' => 'Rizky Pratama',
            'role' => 'Donatur Tetap',
            'image' => 'landing/images/review1.jpg',
            'quote' => 'Proses donasinya sangat cepat dan transparan. Begitu selesai bayar lewat Midtrans, nota resi langsung muncul di web dan masuk ke email saya.',
          ],
          [
            'name' => 'Siti Nurhaliza',
            'role' => 'Relawan Pendidikan',
            'image' => 'landing/images/review2.jpg',
            'quote' => 'Bergabung sebagai relawan di DonasiCare memberi pengalaman luar biasa. Penyaluran bantuan pendidikan anak-anak benar-benar tepat sasaran.',
          ],
          [
            'name' => 'Hendra Wijaya',
            'role' => 'Mitra Kemanusiaan',
            'image' => 'landing/images/review3.jpg',
            'quote' => 'Laporan progres dana setiap kampanye sangat jelas dan mudah dipantau. Kami percaya penuh menyalurkan CSR perusahaan melalui DonasiCare.',
          ],
          [
            'name' => 'Nadia Kusuma',
            'role' => 'Donatur & Penggerak Komunitas',
            'image' => 'landing/images/profil1.jpg',
            'quote' => 'Tampilan websitenya rapi dan informatif. Setiap kegiatan sosial juga terdokumentasi dengan baik sehingga donatur merasa tenang.',
          ],
          [
            'name' => 'Bagus Santoso',
            'role' => 'Relawan Tanggap Bencana',
            'image' => 'landing/images/profil2.jpg',
            'quote' => 'Tim lapangan DonasiCare selalu sigap menyalurkan logistik bantuan pangan dan air bersih ke wilayah yang membutuhkan.',
          ],
          [
            'name' => 'Dewi Anggraini',
            'role' => 'Donatur Pendidikan',
            'image' => 'landing/images/profil3.jpg',
            'quote' => 'Senang sekali bisa ikut berkontribusi membantu perlengkapan sekolah adik-adik di pelosok. Semoga DonasiCare terus berkembang.',
          ],
        ];
      @endphp

      <div class="row gy-4">
        @foreach ($testimonials as $item)
          <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-4 h-100 bg-white d-flex flex-column justify-content-between">
              <div>
                <div class="mb-3">
                  <img src="{{ asset('landing/images/quote.png') }}" alt="ikon kutipan" style="width: 32px; height: 32px; object-fit: contain;">
                </div>
                <p class="text-muted mb-3">"{{ $item['quote'] }}"</p>
                <div class="mb-3">
                  @for ($i = 0; $i < 5; $i++)
                    <i class="fas fa-star primary small"></i>
                  @endfor
                </div>
              </div>
              <div class="d-flex align-items-center gap-3 pt-3 border-top">
                <img src="{{ asset($item['image']) }}"
                     alt="{{ $item['name'] }}"
                     class="rounded-circle object-fit-cover"
                     style="width: 56px; height: 56px; object-position: top;">
                <div>
                  <h6 class="fw-bold blue mb-0">{{ $item['name'] }}</h6>
                  <small class="text-muted">{{ $item['role'] }}</small>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  <!-- Testimonial Section Ends -->
@endsection
