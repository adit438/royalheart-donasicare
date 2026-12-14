@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Our Events</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Events</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Events Section Start -->
  <section class="events-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <span class="blue playfair fw-bold h4">Agenda &amp; Kegiatan Amal</span>
        <h2 class="mt-2 mb-3">Ikuti Kegiatan Sosial DonasiCare Mendatang</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">Hadiri dan berpartisipasilah secara langsung dalam berbagai program kemanusiaan, seminar amal, dan bakti sosial yang kami selenggarakan.</p>
      </div>

      <div class="row gy-4">
        @forelse ($events as $event)
          @php
            $banner = $event->banner_image;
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

          <div class="col-lg-4 col-md-6">
            <div class="event-card card border-0 shadow-sm h-100 overflow-hidden">
              <div class="position-relative">
                <img src="{{ $imageUrl }}"
                     class="card-img-top"
                     alt="{{ $event->title }}"
                     style="height: 220px; object-fit: cover;">
                <div class="position-absolute bottom-0 start-0 bg-primary text-white p-2 px-3 fw-bold small">
                  <i class="far fa-calendar-alt me-1"></i>
                  {{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') : 'Segera' }}
                </div>
                <span class="badge {{ $event->status === 'ongoing' ? 'bg-success' : 'bg-warning text-dark' }} position-absolute top-0 end-0 m-3 px-3 py-2">
                  {{ $event->status === 'ongoing' ? 'Berlangsung' : 'Akan Datang' }}
                </span>
              </div>
              <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                  <span><i class="fas fa-map-marker-alt primary me-1"></i> {{ $event->location ?? 'Indonesia' }}</span>
                  @if ($event->target_volunteers > 0)
                    <span><i class="fas fa-users primary me-1"></i> {{ $event->target_volunteers }} Relawan</span>
                  @endif
                </div>
                <h4 class="card-title mb-2">
                  <a href="{{ route('events.slug', $event->slug) }}" class="blue">{{ $event->title }}</a>
                </h4>
                <p class="card-text text-muted flex-grow-1 small">{{ \Illuminate\Support\Str::limit($event->description, 120) }}</p>
                <div class="mt-3">
                  <a href="{{ route('events.slug', $event->slug) }}" class="btn btn-outline-primary w-100">Ikuti Kegiatan</a>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="text-center py-5 bg-light rounded-3">
              <i class="far fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
              <h5 class="fw-bold">Belum Ada Kegiatan Sosial</h5>
              <p class="text-muted mb-0">Kegiatan sosial terbaru akan tampil di sini setelah ditambahkan oleh admin.</p>
            </div>
          </div>
        @endforelse
      </div>

      @if ($events->hasPages())
        <div class="d-flex justify-content-center mt-5">
          {{ $events->links('pagination::bootstrap-5') }}
        </div>
      @endif
    </div>
  </section>
  <!-- Events Section End -->
@endsection
