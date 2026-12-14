@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">Tanya Jawab (FAQ)</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Beranda</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">FAQ</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Faq Top Section Starts -->
  <section class="faq-top py-5">
    <div class="container">
      <div class="faq-top-inner">
        <div class="faq-top-title text-center mb-5">
          <span class="h4 fw-bold playfair blue">Tanya Jawab</span>
          <h2 class="mt-1 mb-0">Pertanyaan yang Sering Diajukan</h2>
        </div>
        <div class="faq-top-body">
          <div class="row gy-4 gx-lg-5 align-items-start">
            <div class="col-lg-8">
              <div class="accordion" id="accordionFaqPage">
                @php
                  $faqs = [
                    [
                      'q' => '01. Apa saja program kemanusiaan yang dijalankan DonasiCare?',
                      'a' => 'DonasiCare berfokus pada bantuan pendidikan anak, akses air bersih, layanan kesehatan, pemenuhan pangan keluarga prasejahtera, serta tanggap darurat bencana alam.',
                    ],
                    [
                      'q' => '02. Bagaimana cara berdonasi di website DonasiCare?',
                      'a' => 'Masuk ke akun Anda, buka halaman Donasi, pilih program dan nominal donasi, lalu selesaikan pembayaran melalui Midtrans (Virtual Account, QRIS / GoPay, atau Kartu Kredit/Debit) dalam batas waktu 5 menit.',
                    ],
                    [
                      'q' => '03. Apakah saya mendapatkan bukti pembayaran atau resi resmi?',
                      'a' => 'Ya. Segera setelah pembayaran berhasil (Settlement) di Midtrans, nota/resi resmi langsung tampil di halaman website untuk dicetak dan juga dikirimkan otomatis ke alamat email Anda.',
                    ],
                    [
                      'q' => '04. Bagaimana transparansi penyaluran dana donasi?',
                      'a' => 'Setiap donasi yang masuk tercatat dengan kode transaksi unik dan langsung menambah total dana terkumpul pada program kampanye terkait secara real-time.',
                    ],
                    [
                      'q' => '05. Bagaimana cara bergabung menjadi relawan DonasiCare?',
                      'a' => 'Anda dapat melihat jadwal kegiatan sosial terbaru pada menu Kegiatan, atau menghubungi tim kami melalui halaman Kontak untuk mendaftar sebagai relawan lapangan.',
                    ],
                  ];
                @endphp

                @foreach ($faqs as $idx => $faq)
                  <div class="accordion-item border-0 shadow-sm rounded-3 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                      <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }} bg-white fw-bold shadow-none p-4 h5 mb-0"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#faqCollapse{{ $idx }}"
                              aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                              aria-controls="faqCollapse{{ $idx }}">
                        {{ $faq['q'] }}
                      </button>
                    </h2>
                    <div id="faqCollapse{{ $idx }}"
                         class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                         data-bs-parent="#accordionFaqPage">
                      <div class="accordion-body text-muted pt-0 px-4 pb-4">
                        {{ $faq['a'] }}
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            <div class="col-lg-4">
              <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                <img src="{{ asset('landing/images/faqq.jpg') }}" alt="FAQ DonasiCare" class="w-100" style="height: 220px; object-fit: cover;">
                <div class="p-4">
                  <h4 class="blue fw-bold mb-2">Masih Ada Pertanyaan?</h4>
                  <p class="small text-muted mb-4">Tim layanan donatur kami siap membantu menjawab pertanyaan Anda seputar program, donasi, maupun kegiatan relawan.</p>
                  <div class="d-grid gap-2">
                    <a href="{{ route('contact') }}" class="btn btn-primary fw-semibold py-2">Hubungi Kami</a>
                    <a href="{{ route('donate') }}" class="btn btn-outline-primary fw-semibold py-2">Salurkan Donasi</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Faq Top Section Ends -->
@endsection
