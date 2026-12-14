@extends('landing.layouts.app')

@section('content')
  @php
    $banner = $event->banner_image ?? null;
    $fallback = asset('landing/images/volunteers-with-garbage-outdoors-2021-08-28-11-56-56-utc.jpg');

    if (empty($banner)) {
        $imageUrl = $fallback;
    } elseif (filter_var($banner, FILTER_VALIDATE_URL)) {
        $imageUrl = $banner;
    } elseif (\Illuminate\Support\Str::startsWith($banner, 'events/')) {
        $imageUrl = asset('storage/' . $banner);
    } elseif (\Illuminate\Support\Str::startsWith($banner, ['storage/', 'landing/'])) {
        $imageUrl = asset($banner);
    } else {
        $imageUrl = asset('storage/' . $banner);
    }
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
        <li class="primary active fw-bold">{{ $event->title ?? 'Detail Kegiatan' }}</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Event Detail Section Start -->
  <section class="event-detail-section py-5">
    <div class="container">
      @if ($event)
        <div class="row gy-5">
          <div class="col-lg-8">
            <img src="{{ $imageUrl }}"
                 alt="{{ $event->title }}"
                 class="w-100 rounded mb-4"
                 style="max-height: 440px; object-fit: cover;">

            <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded mb-4 text-muted small">
              <div><i class="far fa-calendar-alt primary me-1"></i> Tanggal: <strong>{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') : 'Segera' }}</strong></div>
              <div><i class="fas fa-map-marker-alt primary me-1"></i> Lokasi: <strong>{{ $event->location ?? 'Indonesia' }}</strong></div>
              <div><i class="fas fa-users primary me-1"></i> Target Relawan: <strong>{{ $event->target_volunteers ?? 0 }} Peserta</strong></div>
              <div><i class="fas fa-info-circle primary me-1"></i> Status: <strong class="text-uppercase">{{ $event->status }}</strong></div>
            </div>

            <h2 class="mb-3">{{ $event->title }}</h2>
            <div class="text-muted leading-relaxed mb-4" style="white-space: pre-line;">{{ $event->description }}</div>
          </div>

          <!-- Sidebar Registration & Other Events -->
          <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 bg-light mb-4">
              <h4 class="blue mb-3 pb-2 border-bottom">Daftar Sebagai Peserta</h4>
              <p class="small text-muted mb-4">Pendaftaran terbuka untuk umum dan tidak dipungut biaya apapun (Gratis). Hubungi kami atau daftar melalui halaman relawan.</p>

              <a href="{{ route('contact') }}" class="btn btn-primary w-100 py-2 fw-bold text-decoration-none mb-2">
                Konfirmasi Kehadiran / Daftar <i class="fas fa-arrow-right ms-1"></i>
              </a>
              <a href="{{ route('donate') }}" class="btn btn-outline-primary w-100 py-2 fw-semibold text-decoration-none">
                Dukung dengan Donasi
              </a>
            </div>

            @if ($upcomingEvents->isNotEmpty())
              <div class="card border-0 shadow-sm p-4 bg-white">
                <h5 class="blue mb-3 pb-2 border-bottom">Kegiatan Lainnya</h5>
                <div class="d-grid gap-3">
                  @foreach ($upcomingEvents as $other)
                    <a href="{{ route('events.slug', $other->slug) }}" class="text-decoration-none border-bottom pb-2">
                      <div class="fw-semibold text-dark small">{{ $other->title }}</div>
                      <div class="text-muted" style="font-size: 12px;">
                        <i class="far fa-calendar-alt primary me-1"></i>
                        {{ $other->event_date ? \Carbon\Carbon::parse($other->event_date)->translatedFormat('d M Y') : 'Segera' }}
                        &bull; {{ $other->location ?? 'Indonesia' }}
                      </div>
                    </a>
                  @endforeach
                </div>
              </div>
            @endif
          </div>
        </div>
      @else
        <div class="text-center py-5">
          <h4>Belum ada data kegiatan sosial.</h4>
          <a href="{{ route('events.index') }}" class="btn btn-primary mt-3">Kembali ke Daftar Kegiatan</a>
        </div>
      @endif
    </div>
  </section>
  <!-- Event Detail Section End -->
@endsection
