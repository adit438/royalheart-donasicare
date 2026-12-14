@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-2">
        {{ $keyword !== '' ? 'Hasil Pencarian: "' . $keyword . '"' : 'Pencarian Donasi & Kampanye' }}
      </h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Pencarian</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Search Result Starts -->
  <section class="search-result py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
          <form action="{{ route('pages.search-result') }}" method="GET" class="card border-0 shadow-sm p-3 bg-white rounded-3">
            <div class="input-group">
              <input type="search"
                     name="keyword"
                     value="{{ $keyword }}"
                     class="form-control border-0 p-3"
                     placeholder="Cari program kampanye, kode donasi (DNC-...), resi (RCP-...), atau nama donatur...">
              <button type="submit" class="btn-primary border-0 px-4 fw-bold">
                <i class="fa fa-search me-1"></i> Cari
              </button>
            </div>
          </form>
        </div>
      </div>

      @if ($keyword === '')
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
          <i class="fas fa-search fa-3x primary mb-3 d-block"></i>
          <h4 class="blue fw-bold">Cari Kampanye &amp; Donasi</h4>
          <p class="text-muted mb-0">Masukkan kata kunci program bantuan, kode donasi, nomor resi, atau kegiatan sosial.</p>
        </div>
      @elseif ($campaigns->isEmpty() && $donations->isEmpty() && $events->isEmpty())
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
          <i class="far fa-folder-open fa-3x text-muted mb-3 d-block"></i>
          <h4 class="blue fw-bold">Tidak Ditemukan Hasil untuk "{{ $keyword }}"</h4>
          <p class="text-muted mb-4">Coba kata kunci lain atau jelajahi program donasi aktif kami.</p>
          <a href="{{ route('causes.index') }}" class="btn-primary text-decoration-none">Lihat Semua Program Donasi</a>
        </div>
      @else
        @if ($campaigns->isNotEmpty())
          <div class="mb-5">
            <h3 class="blue fw-bold mb-4">Program Kampanye ({{ $campaigns->count() }})</h3>
            <div class="row gy-4">
              @foreach ($campaigns as $campaign)
                @php
                  $target = (float) ($campaign->target_amount ?? 0);
                  $collected = (float) ($campaign->collected_amount ?? 0);
                  $percentage = $target > 0 ? min(100, round(($collected / $target) * 100)) : 0;

                  $banner = $campaign->banner_image;
                  if ($banner && \Illuminate\Support\Str::startsWith($banner, ['http://', 'https://'])) {
                      $imageUrl = $banner;
                  } elseif ($banner && \Illuminate\Support\Str::startsWith($banner, 'campaigns/')) {
                      $imageUrl = asset('storage/' . $banner);
                  } elseif ($banner) {
                      $imageUrl = asset($banner);
                  } else {
                      $imageUrl = asset('landing/images/causes1.jpg');
                  }
                @endphp
                <div class="col-lg-4 col-md-6">
                  <div class="card border-0 shadow-sm h-100 overflow-hidden bg-white">
                    <div class="position-relative">
                      <img src="{{ $imageUrl }}" alt="{{ $campaign->title }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                      <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3">
                        {{ $campaign->category->name ?? 'Kemanusiaan' }}
                      </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                      <h5 class="card-title mb-2">
                        <a href="{{ route('causes.slug', $campaign->slug) }}" class="blue text-decoration-none">{{ $campaign->title }}</a>
                      </h5>
                      <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($campaign->short_description ?: $campaign->description, 100) }}</p>

                      <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                      </div>
                      <div class="d-flex justify-content-between small text-muted mb-3">
                        <span><strong class="text-dark">Rp {{ number_format($collected, 0, ',', '.') }}</strong> terkumpul</span>
                        <span>{{ $percentage }}%</span>
                      </div>

                      <div class="d-flex gap-2">
                        <a href="{{ route('donate', ['campaign' => $campaign->id]) }}" class="btn btn-primary btn-sm flex-grow-1">Donasi</a>
                        <a href="{{ route('causes.slug', $campaign->slug) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        @if ($donations->isNotEmpty())
          <div class="mb-5">
            <h3 class="blue fw-bold mb-4">Donasi Tercatat ({{ $donations->count() }})</h3>
            <div class="row gy-3">
              @foreach ($donations as $donation)
                <div class="col-lg-4 col-md-6">
                  <div class="card border-0 shadow-sm h-100 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <span class="badge bg-success-subtle text-success border border-success-subtle">Lunas (Midtrans)</span>
                      <small class="text-muted">{{ ($donation->paid_at ?? $donation->created_at)->format('d M Y') }}</small>
                    </div>
                    <h6 class="fw-bold text-primary mb-1">{{ $donation->donation_code }}</h6>
                    @if ($donation->receipt_number)
                      <small class="text-muted d-block mb-2">Resi: {{ $donation->receipt_number }}</small>
                    @endif
                    <p class="mb-1 small">
                      <strong>Donatur:</strong> {{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : $donation->donor_name }}
                    </p>
                    <p class="mb-2 small text-muted">
                      <strong>Program:</strong> {{ $donation->campaign->title ?? 'Donasi Umum DonasiCare' }}
                    </p>
                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                      <span class="fw-bold text-success">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</span>
                      @auth
                        <a href="{{ route('donate.receipt', $donation->donation_code) }}" class="small text-decoration-underline">Lihat Resi</a>
                      @endauth
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        @if ($events->isNotEmpty())
          <div>
            <h3 class="blue fw-bold mb-4">Kegiatan Sosial ({{ $events->count() }})</h3>
            <div class="row gy-3">
              @foreach ($events as $event)
                <div class="col-lg-4 col-md-6">
                  <div class="card border-0 shadow-sm h-100 bg-white p-4">
                    <h5 class="mb-2">
                      <a href="{{ route('events.slug', $event->slug) }}" class="blue text-decoration-none">{{ $event->title }}</a>
                    </h5>
                    <p class="small text-muted mb-2">
                      <i class="far fa-calendar-alt primary me-1"></i> {{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') : 'Segera' }}
                      &bull; {{ $event->location ?? 'Indonesia' }}
                    </p>
                    <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($event->description, 100) }}</p>
                    <a href="{{ route('events.slug', $event->slug) }}" class="primary small fw-bold text-decoration-none mt-auto">Lihat Kegiatan &rarr;</a>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      @endif
    </div>
  </section>
  <!-- Search Result Ends -->
@endsection
