@extends('landing.layouts.app')
@section('content')
  <!-- Banner Section Start -->
  <section class="banner overflow-hidden p-0">
    <div class="banner-slider">
      @if(isset($featuredCampaigns) && $featuredCampaigns->count() > 0)
        @foreach($featuredCampaigns->take(3) as $campaign)
          @php
            $bannerImg = $campaign->banner_image;
            if ($bannerImg && \Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://'])) {
              $slideBg = $bannerImg;
            } elseif ($bannerImg && \Illuminate\Support\Str::startsWith($bannerImg, 'campaigns/')) {
              $slideBg = asset('storage/' . $bannerImg);
            } elseif ($bannerImg) {
              $slideBg = asset($bannerImg);
            } else {
              $slideBg = asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg');
            }
          @endphp
          <div class="slide position-relative" style="background-image: url('{{ $slideBg }}'); background-size: cover; background-position: center;">
            <div class="overlay"></div>
            <div class="slide-info white position-absolute start-50 translate-middle text-center">
              <h1 class="white mb-4">{{ $campaign->title }}</h1>
              <p class="mb-5">{{ Str::limit($campaign->short_description ?: $campaign->description, 150) }}</p>
              <a href="{{ route('donate', ['campaign' => $campaign->id]) }}" class="btn-primary">Donasi Sekarang</a>
            </div>
          </div>
        @endforeach
      @else
        <div class="slide position-relative" style="background-image: url('{{ asset('landing/images/children-left-alone-after-hostilities-2021-09-24-02-51-49-utc.jpg') }}'); background-size: cover; background-position: center;">
          <div class="overlay"></div>
          <div class="slide-info white position-absolute start-50 translate-middle text-center">
            <h1 class="white mb-4">Pendidikan Berkualitas Penuh Kasih & Kepedulian</h1>
            <p class="mb-5">Bersama DonasiCare, wujudkan masa depan cerah bagi anak-anak Indonesia yang membutuhkan akses pendidikan layak dan fasilitas belajar yang memadai.</p>
            <a href="{{ route('donate') }}" class="btn-primary">Donasi Sekarang</a>
          </div>
        </div>
        <div class="slide position-relative" style="background-image: url('{{ asset('landing/images/indian-child-2021-09-03-12-46-58-utc.jpg') }}'); background-size: cover; background-position: center;">
          <div class="overlay"></div>
          <div class="slide-info white position-absolute start-50 translate-middle text-center">
            <h1 class="white mb-4">Membantu Sesama yang Membutuhkan di Seluruh Penjuru</h1>
            <p class="mb-5">Setiap uluran tangan Anda adalah secercah harapan bagi saudara-saudara kita yang berjuang melawan kemiskinan dan kesulitan hidup.</p>
            <a href="{{ route('about') }}" class="btn-primary">Pelajari Lebih Lanjut</a>
          </div>
        </div>
        <div class="slide position-relative" style="background-image: url('{{ asset('landing/images/serednie-ukraine-march-09-2011-romani-boy-and-little-girl-in-orange-pumpkin-style-dress-over-clothes_t20_dzoxaJ.jpg') }}'); background-size: cover; background-position: center;">
          <div class="overlay"></div>
          <div class="slide-info white position-absolute start-50 translate-middle text-center">
            <h1 class="white mb-4">Uluran Tangan Kebaikan Bersama DonasiCare</h1>
            <p class="mb-5">Salurkan kepedulian Anda secara aman, transparan, dan terpercaya melalui berbagai program bantuan sosial dan kemanusiaan.</p>
            <a href="{{ route('causes.index') }}" class="btn-primary">Lihat Program</a>
          </div>
        </div>
      @endif
    </div>
  </section>
  <!-- Banner Section End -->

  <!-- About Section Start -->
  <section class="about">
    <div class="container">
      <div class="about-inner mb-5">
        <div class="row align-items-center gx-lg-5 gy-5">
          <div class="col-lg-6">
            <div class="about-left position-relative">
              <img src="{{ asset('landing/images/banner.jpeg') }}" alt="about-image" class="w-100 rounded-3" style="height: 440px; object-fit: cover;">
              <div class="exp-box playfair border border-5 border-white bg-secondary white h3 mb-0 fw-bold position-absolute text-center text-md-start">
                <span>Pengabdian <span class="d-block"> Nyata</span></span>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about-right mb-0 ms-lg-2 text-center text-lg-start">
              <span class="blue playfair fw-bold h4">Peduli Sesama</span>
              <h2 class="mb-3 mt-1">Misi Kami Membantu Masyarakat yang Membutuhkan</h2>
              <p class="mb-2">DonasiCare adalah platform sosial yang berdedikasi untuk menciptakan perubahan positif berkelanjutan melalui program bantuan terstruktur dan transparan.</p>
              <p class="mb-4">Kami percaya bahwa setiap individu berhak mendapatkan kehidupan yang layak, akses kesehatan, serta pendidikan berkualitas. Dukungan Anda menjadi kekuatan bagi kami untuk terus melangkah.</p>
              <a href="{{ route('about') }}" class="btn-primary mt-2">Tentang Kami</a>
            </div>
          </div>
        </div>
      </div>
      <div class="about-features">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6">
            <div class="feature-box p-4 border boder-1 border-light trasnsition">
              <div class="feature-icon mb-4">
                <img src="{{ asset('landing/images/handshake.png') }}" alt="handshake icon">
              </div>
              <div class="feature-info">
                <h4 class="mb-3"><a href="{{ route('causes.index') }}" class="blue">Bantu Anak-Anak</a></h4>
                <p class="mb-0">Dukungan nutrisi, perlindungan, dan kesejahteraan untuk anak-anak prasejahtera.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="feature-box p-4 border boder-1 border-light trasnsition">
              <div class="feature-icon mb-4">
                <img src="{{ asset('landing/images/water-drop.png') }}" alt="water-drop icon">
              </div>
              <div class="feature-info">
                <h4 class="mb-3"><a href="{{ route('causes.index') }}" class="blue">Air Bersih & Sanitasi</a></h4>
                <p class="mb-0">Pembangunan sumur air bersih dan sarana sanitasi di pelosok daerah.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="feature-box p-4 border boder-1 border-light trasnsition">
              <div class="feature-icon mb-4">
                <img src="{{ asset('landing/images/heart-rate.png') }}" alt="heart-rate icon">
              </div>
              <div class="feature-info">
                <h4 class="mb-3"><a href="{{ route('causes.index') }}" class="blue">Layanan Kesehatan</a></h4>
                <p class="mb-0">Bantuan pengobatan dan pemeriksaan gratis bagi keluarga tidak mampu.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="feature-box p-4 border boder-1 border-light trasnsition">
              <div class="feature-icon mb-4">
                <img src="{{ asset('landing/images/education.png') }}" alt="education icon">
              </div>
              <div class="feature-info">
                <h4 class="mb-3"><a href="{{ route('causes.index') }}" class="blue">Akses Pendidikan</a></h4>
                <p class="mb-0">Beasiswa sekolah dan perlengkapan belajar bagi generasi penerus bangsa.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- About Section End -->

  <!-- Donation Banner Section Start -->
  <section class="dono-banner">
    <div class="container">
      <div class="dono-banner-inner text-center bg-primary">
        <div class="row gx-0 align-items-center">
          <div class="col-lg-5">
            <div class="dono-banner-left px-5 py-7 white position-relative" style="background-image: url('{{ asset('landing/images/children-left-alone-after-hostilities-2021-09-24-02-51-49-utc.jpg') }}');">
              <div class="overlay"></div>
              <div class="position-relative">
                <span>Kesehatan</span>
                <h2 class="mb-4 white mt-1">DonasiCare Peduli Kesehatan Dhuafa</h2>
                <p class="mb-4">Memberikan bantuan obat-obatan dan perawatan medis intensif bagi pasien prasejahtera.</p>
                <ul class="d-flex justify-content-center list-unstyled gap-3 flex-wrap">
                  <li>Target: <span class="fw-bold">Rp 50.000.000</span></li>
                  <li>Status: <span class="fw-bold">Aktif Berjalan</span></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="dono-banner-right white px-5 py-7">
              <span>Pendidikan</span>
              <h2 class="mb-4 white m-auto mt-1">Menghadirkan Cinta, Bantuan, dan Harapan</h2>
              <p class="mb-4">Program beasiswa dan pembangunan ruang kelas darurat agar anak-anak tidak putus sekolah.</p>
              <ul class="d-flex flex-wrap justify-content-center list-unstyled gap-3">
                <li>Target: <span class="fw-bold">Rp 100.000.000</span></li>
                <li>Penyaluran: <span class="fw-bold">Tepat Sasaran</span></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Donation Banner Section End -->

  <!-- Donation Section Start -->
  <section class="donation pb-0 position-relative z-2" style="margin-bottom: -96px;">
    <div class="container">
      <div class="donation-inner">
        <div class="donation-title w-md-50 m-auto text-center mb-5">
          <span class="blue h4 fw-bold playfair">Program Unggulan</span>
          <h2 class="mb-0 mt-1">Bantu Mereka Melalui Donasi Terbaik Anda</h2>
        </div>
        <div class="donation-body">
          <div class="row gy-4">
            @if(isset($featuredCampaigns) && $featuredCampaigns->count() > 0)
              @foreach($featuredCampaigns->take(3) as $campaign)
                @php
                  $progress = $campaign->target_amount > 0 ? min(100, round(($campaign->collected_amount / $campaign->target_amount) * 100)) : 0;
                  $campaignBanner = $campaign->banner_image;
                  if ($campaignBanner && \Illuminate\Support\Str::startsWith($campaignBanner, ['http://', 'https://'])) {
                    $campaignImageUrl = $campaignBanner;
                  } elseif ($campaignBanner && \Illuminate\Support\Str::startsWith($campaignBanner, 'campaigns/')) {
                    $campaignImageUrl = asset('storage/' . $campaignBanner);
                  } elseif ($campaignBanner) {
                    $campaignImageUrl = asset($campaignBanner);
                  } else {
                    $campaignImageUrl = asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg');
                  }
                @endphp
                <div class="col-lg-4 col-md-6">
                  <div class="donation-box p-3 border boder-1 border-light bg-white rounded-3 shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                      <div class="donation-image mb-3 overflow-hidden rounded-2">
                        <img src="{{ $campaignImageUrl }}" alt="{{ $campaign->title }}" class="w-100 object-fit-cover" style="height: 220px;" onerror="this.onerror=null;this.src='{{ asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg') }}';">
                      </div>
                      <div class="donation-info">
                        <span class="playfair blue fw-bold">{{ $campaign->category->name ?? 'Sosial' }}</span>
                        <h4 class="my-2"><a href="{{ route('causes.slug', $campaign->slug) }}" class="primary">{{ Str::limit($campaign->title, 48) }}</a></h4>
                        <p class="mb-0 small text-muted">{{ Str::limit($campaign->description, 90) }}</p>
                      </div>
                    </div>
                    <div>
                      <div class="progress-bar-section my-3">
                        <div class="progress bg-darkgreen position-relative overflow-visible" role="progressbar" style="height: 12px">
                          <div class="progress-bar rounded-start-2 bg-green position-relative overflow-visible" style="width: {{ $progress }}%">
                            <div class="percentage-wrapper position-absolute p-1 px-2 bg-green white d-flex align-items-center">
                              <span class="progress-num small" data-val="{{ $progress }}">{{ $progress }}%</span>
                            </div>
                          </div>
                        </div>
                      </div> 
                      <ul class="d-flex justify-content-between list-unstyled secondary mb-3 flex-wrap small">
                        <li><span class="fw-bold">Rp {{ number_format((float) $campaign->collected_amount, 0, ',', '.') }}</span> Terkumpul</li>
                        <li>Target: <span class="fw-bold">Rp {{ number_format((float) $campaign->target_amount, 0, ',', '.') }}</span></li>
                      </ul>
                      <ul class="d-flex flex-wrap gap-2 list-unstyled secondary mb-0">
                        <li><a href="{{ route('donate', ['campaign' => $campaign->id]) }}" class="btn-primary py-2 px-3 small">Donasi Sekarang</a></li>
                        <li><a href="{{ route('causes.slug', $campaign->slug) }}" class="btn-secondary py-2 px-3 small">Detail</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-lg-4 col-md-6">
                <div class="donation-box p-3 border boder-1 border-light bg-white">
                  <div class="donation-image mb-3">
                    <img src="{{ asset('landing/images/asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg') }}" alt="donation image" class="w-100 object-fit-cover rounded-2" style="height: 220px;">
                  </div>
                  <div class="donation-info">
                    <span class="playfair blue fw-bold">Sosial</span>
                    <h4 class="my-2"><a href="{{ route('causes.detail') }}" class="primary">Bantuan Finansial untuk Keluarga Dhuafa</a></h4>
                    <p class="mb-0">Membantu kebutuhan pokok dan operasional hidup keluarga prasejahtera.</p>
                    <div class="progress-bar-section my-4">
                      <div class="progress bg-darkgreen position-relative overflow-visible" role="progressbar" style="height: 15px">
                        <div class="progress-bar rounded-start-2 bg-green position-relative overflow-visible" style="width: 85%">
                          <div class="percentage-wrapper position-absolute p-2 bg-green white d-flex align-items-center justify-content-between">
                            <span class="progress-num small">85%</span>
                          </div>
                        </div>
                      </div>
                    </div> 
                    <ul class="d-flex justify-content-between list-unstyled secondary mb-3 flex-wrap">
                      <li><span class="fw-bold">Rp 25.270.000</span> Terkumpul</li>
                      <li>Target: <span class="fw-bold">Rp 30.000.000</span></li>
                    </ul>
                    <ul class="d-flex flex-wrap gap-3 list-unstyled secondary">
                      <li><a href="{{ route('donate') }}" class="btn-primary">Donasi Sekarang</a></li>
                      <li><a href="{{ route('causes.detail') }}" class="btn-secondary">Lihat Detail</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-6">
                <div class="donation-box p-3 border boder-1 border-light bg-white">
                  <div class="donation-image mb-3">
                    <img src="{{ asset('landing/images/serednie-ukraine-march-09-2011-portrat-of-romani-schoolgirl-looking-at-the-camera-younger-siblings_t20_JJYomO.jpg') }}" alt="donation image" class="w-100 object-fit-cover rounded-2" style="height: 220px;">
                  </div>
                  <div class="donation-info">
                    <span class="playfair blue fw-bold">Pendidikan</span>
                    <h4 class="my-2"><a href="{{ route('causes.detail') }}" class="primary">Dukung Hak Belajar Anak Yatim & Dhuafa</a></h4>
                    <p class="mb-0">Penyediaan buku, seragam, dan biaya SPP bagi anak-anak berprestasi.</p>
                    <div class="progress-bar-section my-4">
                      <div class="progress bg-darkgreen position-relative overflow-visible" role="progressbar" style="height: 15px">
                        <div class="progress-bar rounded-start-2 bg-green position-relative overflow-visible" style="width: 77%">
                          <div class="percentage-wrapper position-absolute p-2 bg-green white d-flex align-items-center justify-content-between">
                            <span class="progress-num small">77%</span>
                          </div>
                        </div>
                      </div>
                    </div> 
                    <ul class="d-flex justify-content-between list-unstyled secondary mb-3 flex-wrap">
                      <li><span class="fw-bold">Rp 20.000.000</span> Terkumpul</li>
                      <li>Target: <span class="fw-bold">Rp 30.000.000</span></li>
                    </ul>
                    <ul class="d-flex flex-wrap gap-3 list-unstyled secondary">
                      <li><a href="{{ route('donate') }}" class="btn-primary">Donasi Sekarang</a></li>
                      <li><a href="{{ route('causes.detail') }}" class="btn-secondary">Lihat Detail</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="donation-box p-3 border boder-1 border-light bg-white">
                  <div class="donation-image mb-3">
                    <img src="{{ asset('landing/images/serednie-ukraine-march-09-2011-romani-boy-and-little-girl-in-orange-pumpkin-style-dress-over-clothes_t20_dzoxaJ.jpg') }}" alt="donation image" class="w-100 object-fit-cover rounded-2" style="height: 220px;">
                  </div>
                  <div class="donation-info">
                    <span class="playfair blue fw-bold">Air Bersih</span>
                    <h4 class="my-2"><a href="{{ route('causes.detail') }}" class="primary">Pengadaan Sarana Air Bersih Pedesaan</a></h4>
                    <p class="mb-0">Pemberian akses air minum higienis bebas bakteri untuk warga desa terpencil.</p>
                    <div class="progress-bar-section my-4">
                      <div class="progress bg-darkgreen position-relative overflow-visible" role="progressbar" style="height: 15px">
                        <div class="progress-bar rounded-start-2 bg-green position-relative overflow-visible" style="width: 55%">
                          <div class="percentage-wrapper position-absolute p-2 bg-green white d-flex align-items-center justify-content-between">
                            <span class="progress-num small">55%</span>
                          </div>
                        </div>
                      </div>
                    </div> 
                    <ul class="d-flex justify-content-between list-unstyled secondary mb-3 flex-wrap">
                      <li><span class="fw-bold">Rp 15.000.000</span> Terkumpul</li>
                      <li>Target: <span class="fw-bold">Rp 30.000.000</span></li>
                    </ul>
                    <ul class="d-flex flex-wrap gap-3 list-unstyled secondary">
                      <li><a href="{{ route('donate') }}" class="btn-primary">Donasi Sekarang</a></li>
                      <li><a href="{{ route('causes.detail') }}" class="btn-secondary">Lihat Detail</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Donation Section End -->

  <!-- Stat Section Start -->
  <section class="stats position-relative pb-0 z-1">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="stats-inner mt-8">
        <div class="row gy-5 gx-lg-5">
          <div class="col-lg-6">
            <div class="stats-left p-4 white text-center pb-4">
              <span class="h4 playfair">Statistik Kebaikan</span>
              <h3 class="mb-4 mt-1">Capaian Nyata DonasiCare Bersama Anda</h3>
              <div class="stats-left-listing">
                <div class="row gy-5">
                  <div class="col-md-6">
                    <div class="stat-box">
                      <div class="stat-image">
                        <img src="{{ asset('landing/images/food.png') }}" alt="food">
                      </div>
                      <div class="stat-info">
                        <span class="h1 fw-bold playfair primary">50.000+</span>
                        <p class="h5 mb-0 mt-2">Paket Makanan</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="stat-box">
                      <div class="stat-image">
                        <img src="{{ asset('landing/images/save-money.png') }}" alt="save-money">
                      </div>
                      <div class="stat-info">
                        <span class="h1 fw-bold playfair primary">Rp {{ isset($totalCollected) && $totalCollected > 0 ? ($totalCollected >= 1000000 ? number_format($totalCollected / 1000000, 1) . ' Jt' : number_format($totalCollected, 0, ',', '.')) : '0' }}</span>
                        <p class="h5 mb-0 mt-2">Donasi Tersalurkan</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="stat-box">
                      <div class="stat-image">
                        <img src="{{ asset('landing/images/house.png') }}" alt="house">
                      </div>
                      <div class="stat-info">
                        <span class="h1 fw-bold playfair primary">{{ isset($totalCampaigns) && $totalCampaigns > 0 ? $totalCampaigns : '120+' }}</span>
                        <p class="h5 mb-0 mt-2">Program Aktif</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="stat-box">
                      <div class="stat-image">
                        <img src="{{ asset('landing/images/couple.png') }}" alt="couple">
                      </div>
                      <div class="stat-info">
                        <span class="h1 fw-bold playfair primary">{{ isset($totalDonors) && $totalDonors > 0 ? $totalDonors : '1.500+' }}</span>
                        <p class="h5 mb-0 mt-2">Orang Baik Tergabung</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="stats-right white text-center text-lg-start" style="margin-bottom: -60px;">
              <span class="h4 playfair">Aksi Nyata</span>
              <h3 class="mb-4 mt-1">Donasi Anda Mampu Mengubah Masa Depan Sesama</h3>
              <div class="stat-listing text-start">
                <ul class="d-flex align-items-center list-unstyled gap-4 p-3 bg-secondary mb-2">
                  <li><img src="{{ asset('landing/images/group.png') }}" alt="group"></li>
                  <li>
                    <h4 class="mb-2">Relawan Lapangan</h4>
                    <p>Bergabunglah bersama ribuan relawan muda dalam menyalurkan bantuan langsung kepada masyarakat.</p>
                  </li>
                </ul>
                <ul class="d-flex align-items-center list-unstyled gap-4 p-3 bg-secondary mb-2">
                  <li><img src="{{ asset('landing/images/money-bag.png') }}" alt="money"></li>
                  <li>
                    <h4 class="mb-2">Donasi Terverifikasi</h4>
                    <p>Setiap donasi terverifikasi oleh sistem dan admin dengan laporan transparan yang dapat dicek kapan saja.</p>
                  </li>
                </ul>
                <ul class="d-flex align-items-center list-unstyled gap-4 p-3 bg-secondary mb-2">
                  <li><img src="{{ asset('landing/images/briefcase.png') }}" alt="briefcase"></li>
                  <li>
                    <h4 class="mb-2">Aksi Cepat Tanggap</h4>
                    <p>Penyaluran bantuan cepat untuk bencana alam, darurat medis, dan kebutuhan mendesak lainnya.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Stat Section End -->

  <!-- Event Section Start -->
  <section class="events position-relative">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="events-inner pt-5">
        <div class="events-title mb-5">
          <div class="row align-items-center gy-4">
            <div class="col-lg-6">
              <div class="event-title-left text-center text-lg-start">
                <span class="blue h4 fw-bold playfair">Kegiatan Sosial</span>
                <h2 class="mb-0 mt-1">Agenda & Kegiatan DonasiCare Terdekat</h2>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="event-title-right text-center text-lg-end">
                <a href="{{ route('events.index') }}" class="btn-primary">Lihat Semua Kegiatan</a>
              </div>
            </div>
          </div>
        </div>
        <div class="events-body">
          <div class="row gy-4">
            @if(isset($upcomingEvents) && $upcomingEvents->count() > 0)
              @foreach($upcomingEvents as $event)
                <div class="col-md-6">
                  <div class="event-box bg-white p-4 rounded-3 shadow-sm h-100">
                    <h4><a href="{{ route('events.slug', $event->slug) }}" class="primary">{{ $event->title }}</a></h4>
                    <p class="mb-3 mt-2 text-muted small"><i class="far fa-calendar me-1"></i> {{ $event->event_date ? date('d M Y', strtotime($event->event_date)) : 'Segera' }} &bull; <i class="fas fa-map-marker-alt ms-2 me-1"></i> {{ $event->location ?? 'Indonesia' }}</p>
                    <p class="mb-0 clip text-secondary">{{ Str::limit($event->description, 140) }}</p>
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-md-6">
                <div class="event-box bg-white p-4">
                  <h4><a href="{{ route('events.detail') }}" class="primary">Pemeriksaan Kesehatan Gratis Warga Desa</a></h4>
                  <p class="mb-3 mt-2"><i class="far fa-calendar me-1"></i> 15 Desember 2026</p>
                  <p class="mb-0 clip">Layanan konsultasi dokter, cek gula darah, tensi, dan pembagian vitamin gratis bagi warga lansia dan anak-anak.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="event-box bg-white p-4">
                  <h4><a href="{{ route('events.detail') }}" class="primary">Penyaluran Sembako & Paket Gizi Sehat</a></h4>
                  <p class="mb-3 mt-2"><i class="far fa-calendar me-1"></i> 20 Desember 2026</p>
                  <p class="mb-0 clip">Distribusi ratusan paket sembako dan makanan bernutrisi tinggi untuk menekan angka stunting pada balita.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="event-box bg-white p-4">
                  <h4><a href="{{ route('events.detail') }}" class="primary">Workshop Keterampilan Wirausaha Mandiri</a></h4>
                  <p class="mb-3 mt-2"><i class="far fa-calendar me-1"></i> 25 Desember 2026</p>
                  <p class="mb-0 clip">Pelatihan keterampilan menjahit, memasak, dan pemasaran digital bagi ibu-ibu prasejahtera agar mandiri finansial.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="event-box bg-white p-4">
                  <h4><a href="{{ route('events.detail') }}" class="primary">Aksi Bersih Pantai & Tanam 1.000 Bakau</a></h4>
                  <p class="mb-3 mt-2"><i class="far fa-calendar me-1"></i> 30 Desember 2026</p>
                  <p class="mb-0 clip">Aksi peduli lingkungan bersama komunitas pemuda dan relawan demi menjaga kelestarian ekosistem pesisir.</p>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Event Section End -->

  <!-- Volunteer Banner Section Start -->
  <section class="volunteer-banner position-relative">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="volunteer-banner-inner white pb-8 text-center text-lg-start">
        <div class="row align-items-center gy-5">
          <div class="col-lg-8">
            <div class="volunteer-banner-left">
              <span class="h4 fw-bold playfair">Gabung Relawan</span>
              <h2 class="mt-1 mb-3">Aksi Nyata Membawa Kebaikan untuk Seluruh Indonesia</h2>
              <p class="mb-0">Wujudkan kepedulian Anda menjadi tindakan nyata di lapangan. Bergabunglah dengan keluarga besar relawan DonasiCare hari ini.</p>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="volunteer-banner-right text-center text-lg-end">
              <a href="{{ route('pages.volunteer') }}" class="btn-primary">Daftar Relawan</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Volunteer Banner Section End -->

  <!-- Faq Section Start -->
  <section class="faq pt-0 position-relative">
    <div class="container">
      <div class="faq-inner" style="margin-top: -100px;">
        <div class="row gx-lg-5 gy-5 gy-lg-0">
          <div class="col-lg-6 order-2 order-lg-1">
            <div class="faq-left">
              <img src="{{ asset('landing/images/faqq.jpg') }}" alt="volunteer-girl" class="w-100 rounded-3" style="height: 480px; object-fit: cover;">
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 m-0">
            <div class="faq-right text-center text-lg-start">
              <span class="h4 fw-bold playfair white">Pertanyaan Umum (FAQ)</span>
              <h2 class="mt-1 mb-5">Kami Siap Menjawab Keraguan Anda</h2>
              <div class="faq-accordion text-start">
                <div class="accordion" id="accordionExample">
                  <div class="accordion-item rounded-0 mb-3 border-0">
                    <h2 class="accordion-header">
                      <button class="accordion-button rounded-0 bg-grey fw-bold shadow-none p-4 mb-0 h5 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        01. Apa itu platform DonasiCare?
                      </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                      <div class="accordion-body text">
                        DonasiCare adalah platform donasi dan aksi sosial online terpercaya yang memfasilitasi penggalangan dana untuk program kemanusiaan, pendidikan, kesehatan, dan penanggulangan bencana di Indonesia.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item mb-3 border-0">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed bg-grey fw-bold shadow-none p-4 mb-0 h5 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        02. Bagaimana dana donasi disalurkan?
                      </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                      <div class="accordion-body text">
                        Prinsip transparansi adalah prioritas kami. Seluruh dana donasi yang masuk diverifikasi oleh admin dan disalurkan secara langsung ke penerima manfaat sesuai program yang dipilih, dilengkapi dokumentasi dan laporan berkala.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item border-0 mb-3">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed bg-grey fw-bold shadow-none p-4 mb-0 h5 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        03. Metode pembayaran apa saja yang didukung?
                      </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                      <div class="accordion-body text">
                        Kami mendukung transfer antar bank (BCA, Mandiri, BRI, BNI), QRIS instan, serta dompet digital (GoPay, OVO, DANA, ShopeePay) untuk kemudahan transaksi Anda.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item border-0 mb-3">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed bg-grey fw-bold shadow-none p-4 mb-0 h5 text-capitalize" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        04. Bagaimana cara menjadi relawan DonasiCare?
                      </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                      <div class="accordion-body text">
                        Sangat mudah! Anda dapat mengisi formulir pendaftaran relawan melalui halaman Relawan atau menghubungi narahubung kami untuk bergabung dalam aksi sosial terdekat.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Faq Section End -->

  <!-- volunteer Section Start -->
  <section class="volunteer pt-0">
    <div class="volunteer-title section-padding">
      <div class="container">
        <div class="volunteer-title-inner text-center text-lg-start">
          <span class="h4 fw-bold playfair white">Tim Relawan</span>
          <h2 class="mt-1 mb-5 w-md-75 w-lg-50 m-auto m-lg-0">Relawan Berdedikasi di Garis Depan Kemanusiaan</h2>
        </div>
      </div>
    </div>
    <div class="volunteer-body" style="margin-top: -85px;">
      <div class="container">
        <div class="volunteer-body-inner">
          <div class="row gy-4">
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/aisyahputri.jpg') }}" alt="Aisyah Putri" class="w-100" style="height: 320px; object-fit: cover; object-position: top;">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Aisyah Putri</h4>
                  <span class="white">Koordinator Lapangan</span>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/budipratama.jpg') }}" alt="Budi Pratama" class="w-100" style="height: 320px; object-fit: cover; object-position: top;">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Budi Pratama</h4>
                  <span class="white">Logistik & Distribusi</span>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/citrakirana.jpg') }}" alt="Citra Kirana" class="w-100" style="height: 320px; object-fit: cover; object-position: top;">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Citra Kirana</h4>
                  <span class="white">Fasilitator Edukasi</span>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/dianrahayu.jpg') }}" alt="Dian Rahayu" class="w-100" style="height: 320px; object-fit: cover; object-position: top;">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Dian Rahayu</h4>
                  <span class="white">Pelayanan Medis</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- volunteer Section End -->

  <!-- Donate Section Starts -->
  <section class="donate bg-grey py-5 position-relative z-1">
    <div class="container">
      <div class="donate-inner">
        <div class="row align-items-center gx-lg-5 gy-4">
          <div class="col-lg-7">
            <div class="donate-left text-center text-lg-start">
              <span class="h4 fw-bold playfair blue">Salurkan Donasi</span>
              <h2 class="mt-1 mb-3">Berikan Uluran Tangan untuk Mereka yang Membutuhkan</h2>
              <p class="mb-4">Kebaikan kecil yang Anda berikan hari ini dapat mengubah takdir hidup dan mengukir senyuman indah di wajah mereka.</p>
              <p class="secondary mb-4"><span class="fw-bold">Butuh bantuan atau pertanyaan seputar donasi?</span><span class="d-block">Hubungi kami: +62 812-3456-7890</span></p>
              <div class="donate-type text-center">
                <div class="row g-2">
                  <div class="col-md-3 col-6">
                    <a href="{{ route('donate') }}" class="donation-type-box d-flex flex-column align-items-center justify-content-center h-100 p-3 bg-white rounded-2 shadow-sm">
                        <img src="{{ asset('landing/images/burger.png') }}" alt="burger icon" class="mb-2" style="width: 44px; height: 44px; object-fit: contain;">
                        <span class="h5 playfair fw-bold text trasnsition d-block mb-0">Pangan</span>
                    </a>
                  </div>
                  <div class="col-md-3 col-6">
                    <a href="{{ route('donate') }}" class="donation-type-box d-flex flex-column align-items-center justify-content-center h-100 p-3 bg-secondary rounded-2 shadow-sm">
                        <img src="{{ asset('landing/images/heart.png') }}" alt="heart icon" class="mb-2" style="width: 44px; height: 44px; object-fit: contain;">
                        <span class="h5 playfair fw-bold primary trasnsition d-block mb-0">Hunian</span>
                    </a>
                  </div>
                  <div class="col-md-3 col-6">
                    <a href="{{ route('donate') }}" class="donation-type-box d-flex flex-column align-items-center justify-content-center h-100 p-3 bg-white rounded-2 shadow-sm">
                        <img src="{{ asset('landing/images/family.png') }}" alt="family icon" class="mb-2" style="width: 44px; height: 44px; object-fit: contain;">
                        <span class="h5 playfair fw-bold text trasnsition d-block mb-0">Keluarga</span>
                    </a>
                  </div>
                  <div class="col-md-3 col-6">
                    <a href="{{ route('donate') }}" class="donation-type-box d-flex flex-column align-items-center justify-content-center h-100 p-3 bg-white rounded-2 shadow-sm">
                        <img src="{{ asset('landing/images/medicine.png') }}" alt="medicine icon" class="mb-2" style="width: 44px; height: 44px; object-fit: contain;">
                        <span class="h5 playfair fw-bold text trasnsition d-block mb-0">Medis</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="donate-right text-center">
              <div class="donation-form p-md-5 p-4 bg-primary white rounded-3 shadow">
                <h2 class="white mb-2">Mulai Berdonasi</h2>
                <p class="mb-4">Isi formulir ringkas di bawah untuk menyalurkan donasi Anda.</p>
                <form action="{{ route('donate.store') }}" method="POST">
                  @csrf
                  <input type="hidden" name="payment_method" value="Transfer Bank / Virtual Account">
                  <input type="text" name="donor_name" placeholder="Nama Lengkap" class="mb-3" required>
                  <input type="email" name="donor_email" placeholder="Alamat Email" class="mb-3" required>
                  <input type="number" name="amount" placeholder="Nominal Donasi (Rp)" class="mb-3" min="10000" required>
                  <textarea name="message" placeholder="Tuliskan Doa atau Harapan..." rows="3" class="mb-3"></textarea>
                  <button type="submit" class="border-0 btn-secondary w-100 py-3 fw-bold">Donasi Sekarang</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Donate Section End -->

  <!-- Volunteer-banner2 Section Start -->
  <section class="volunteer-banner2 overflow-hidden py-0 position-relative">
      <div class="volunteer-banner2-inner">
        <div class="row align-items-stretch gx-0">
          <div class="col-xl-5 col-lg-7 order-2 order-lg-1">
            <div class="volunteer-banner2-left h-100" style="min-height: 340px; max-height: 440px;">
              <img src="{{ asset('landing/images/bergabung.jpg') }}" alt="banner image" class="w-100 h-100 object-fit-cover">
            </div>
          </div>
          <div class="col-xl-7 col-lg-5 order-1 order-lg-2">
            <div class="volunteer-banner2-right white p-4 p-lg-5 text-center text-lg-start bg-primary h-100 d-flex align-items-center">
              <div>
                <h2 class="white mb-3">Mari Bergabung Menjadi Relawan dan Ciptakan Perubahan Nyata</h2>
                <p class="mb-4">Setiap detik waktu dan tenaga yang Anda dedikasikan akan menjadi jembatan harapan bagi mereka yang berada dalam keterbatasan.</p>
                <a href="{{ route('pages.volunteer') }}" class="btn-secondary mt-2">Daftar Sekarang</a>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>
  <!-- Volunteer-banner2 Section End -->

  <!-- Involvement Banner Starts -->
  <section class="involvement-banner py-5">
    <div class="container">
      <div class="involvement-banner-inner text-center text-lg-start">
        <div class="row align-items-center gy-4">
          <div class="col-lg-8">
            <div class="involvement-banner-left">
              <ul class="list-unstyled d-flex flex-column flex-lg-row align-items-center gap-4">
                <li>
                  <span class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;"><img src="{{ asset('landing/images/handshake.png') }}" alt="handshake icon" style="width: 32px;"></span>
                </li>
                <li>
                  <h3 class="mb-0 white">Cara Terbaik Memberikan Perubahan Nyata bagi Kehidupan Sesama</h3>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="involvement-banner-right text-lg-end">
              <a href="{{ route('contact') }}" class="btn-primary">Hubungi Kami</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Involvement Banner Ends -->
@endsection
