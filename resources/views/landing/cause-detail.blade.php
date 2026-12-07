@extends('landing.layouts.app')

@section('content')
  @php
    $campaign = $campaign ?? null;
    $target = (float) ($campaign->target_amount ?? 0);
    $collected = (float) ($campaign->collected_amount ?? 0);
    $percentage = $target > 0 ? min(100, round(($collected / $target) * 100)) : 0;

    $remainingDays = null;
    if (!empty($campaign?->end_date)) {
        $endDate = \Carbon\Carbon::parse($campaign->end_date)->startOfDay();
        $today = \Carbon\Carbon::today();
        $remainingDays = max(0, $today->diffInDays($endDate, false));
    }

    $banner = $campaign->banner_image ?? null;
    if ($banner && \Illuminate\Support\Str::startsWith($banner, ['http://', 'https://'])) {
        $mainImageUrl = $banner;
    } elseif ($banner && \Illuminate\Support\Str::startsWith($banner, 'campaigns/')) {
        $mainImageUrl = asset('storage/' . $banner);
    } elseif ($banner) {
        $mainImageUrl = asset($banner);
    } else {
        $mainImageUrl = asset('landing/images/children-left-alone-after-hostilities-2021-09-24-02-51-49-utc.jpg');
    }
  @endphp

  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">{{ $campaign->title ?? 'Cause Details' }}</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li><a href="{{ route('causes.index') }}" class="white">Causes</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Detail Program</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Cause Detail Section Start -->
  <section class="cause-detail-section py-5">
    <div class="container">
      @if (!$campaign)
        <div class="card border-0 shadow-sm p-5 text-center bg-white">
          <h4 class="blue mb-2">Data Program Belum Tersedia</h4>
          <p class="text-muted mb-3">Silakan tambahkan kampanye donasi melalui panel admin terlebih dahulu.</p>
          <div>
            <a href="{{ route('causes.index') }}" class="btn btn-primary px-4">Kembali ke Daftar Program</a>
          </div>
        </div>
      @else
        <div class="row gy-5">
          <!-- Main Content -->
          <div class="col-lg-8">
            <div class="cause-detail-main">
              <div class="position-relative mb-4">
                <img src="{{ $mainImageUrl }}"
                     alt="{{ $campaign->title }}"
                     class="w-100 rounded"
                     style="max-height: 450px; object-fit: cover;">
                <span class="badge bg-warning position-absolute top-0 end-0 m-3 px-3 py-2 text-dark fw-bold">
                  {{ $campaign->category->name ?? 'Kemanusiaan' }}
                </span>
              </div>

              <div class="progress-bar-section p-4 bg-light rounded mb-4">
                <div class="d-flex justify-content-between small mb-2">
                  <span class="text-muted">Progres Penggalangan Dana</span>
                  <span class="fw-bold">{{ $percentage }}%</span>
                </div>
                <div class="progress" style="height: 14px;">
                  <div class="progress-bar bg-warning"
                       role="progressbar"
                       style="width: {{ $percentage }}%;"
                       aria-valuenow="{{ $percentage }}"
                       aria-valuemin="0"
                       aria-valuemax="100"></div>
                </div>
                <div class="d-flex flex-wrap justify-content-between gap-3 mt-3">
                  <div>
                    <span class="text-muted small d-block">Terkumpul:</span>
                    <h4 class="primary mb-0">Rp {{ number_format($collected, 0, ',', '.') }}</h4>
                  </div>
                  <div>
                    <span class="text-muted small d-block">Target Dana:</span>
                    <h4 class="text-dark mb-0">Rp {{ number_format($target, 0, ',', '.') }}</h4>
                  </div>
                  <div>
                    <span class="text-muted small d-block">Sisa Waktu:</span>
                    <h4 class="text-secondary mb-0">
                      @if (!is_null($remainingDays))
                        {{ $remainingDays }} Hari
                      @else
                        Berlangsung
                      @endif
                    </h4>
                  </div>
                </div>
              </div>

              <h2 class="mb-3">{{ $campaign->title }}</h2>

              @if ($campaign->short_description)
                <p class="lead text-muted mb-4">{{ $campaign->short_description }}</p>
              @endif

              <div class="text-muted mb-4" style="line-height: 1.8;">
                {!! nl2br(e($campaign->description)) !!}
              </div>

              @if (($recentDonations ?? collect())->isNotEmpty())
                <div class="card border-0 bg-light p-4 rounded mb-4">
                  <h5 class="blue mb-3">Donatur Terbaru Terverifikasi</h5>
                  <ul class="list-group list-group-flush bg-transparent">
                    @foreach ($recentDonations as $donation)
                      <li class="list-group-item bg-transparent px-0 d-flex justify-content-between align-items-center">
                        <div>
                          <strong>{{ $donation->is_anonymous ? 'Donatur Anonim' : $donation->donor_name }}</strong>
                          @if ($donation->message)
                            <p class="small text-muted mb-0">"{{ $donation->message }}"</p>
                          @endif
                        </div>
                        <span class="badge bg-success px-3 py-2">
                          Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}
                        </span>
                      </li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <div class="donation-cta p-4 bg-secondary text-white rounded d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div>
                  <h4 class="text-white mb-1">Siap Membantu Mereka Meraih Cita-Cita?</h4>
                  <p class="mb-0 text-white-50">Setiap nominal donasi Anda sangat berarti bagi kelangsungan program ini.</p>
                </div>
                @if ($campaign->status === 'active')
                  <a href="{{ route('donate', ['campaign' => $campaign->id]) }}" class="btn-primary flex-shrink-0" style="padding: 12px 28px;">Donasi Sekarang</a>
                @else
                  <span class="badge bg-light text-dark px-3 py-2 flex-shrink-0">Kampanye Selesai</span>
                @endif
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <div class="sidebar p-4 bg-light rounded">
              <h4 class="blue mb-4 pb-2 border-bottom">Program Lainnya</h4>

              <div class="d-flex flex-column gap-3">
                @forelse ($relatedCampaigns ?? [] as $related)
                  @php
                    $relBanner = $related->banner_image;
                    if ($relBanner && \Illuminate\Support\Str::startsWith($relBanner, ['http://', 'https://'])) {
                        $relImg = $relBanner;
                    } elseif ($relBanner && \Illuminate\Support\Str::startsWith($relBanner, 'campaigns/')) {
                        $relImg = asset('storage/' . $relBanner);
                    } elseif ($relBanner) {
                        $relImg = asset($relBanner);
                    } else {
                        $relImg = asset('landing/images/indian-child-2021-09-03-12-46-58-utc.jpg');
                    }
                  @endphp
                  <div class="d-flex gap-3 align-items-center">
                    <img src="{{ $relImg }}"
                         alt="{{ $related->title }}"
                         class="rounded"
                         style="width: 80px; height: 70px; object-fit: cover;">
                    <div>
                      <h6 class="mb-1">
                        <a href="{{ route('causes.slug', $related->slug) }}" class="blue text-decoration-none">
                          {{ $related->title }}
                        </a>
                      </h6>
                      <span class="small primary fw-bold">
                        Rp {{ number_format((float) $related->collected_amount, 0, ',', '.') }} /
                        Rp {{ number_format((float) $related->target_amount, 0, ',', '.') }}
                      </span>
                    </div>
                  </div>
                @empty
                  <p class="small text-muted mb-0">Belum ada program lainnya.</p>
                @endforelse
              </div>

              <div class="mt-5 p-4 bg-white rounded shadow-sm text-center">
                <i class="fas fa-hand-holding-heart primary fa-3x mb-3"></i>
                <h5>Ingin Menjadi Relawan?</h5>
                <p class="small text-muted mb-3">Bergabunglah dengan ribuan relawan RoyalHeart di berbagai aksi sosial nyata.</p>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-sm">Daftar Relawan</a>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>
  <!-- Cause Detail Section End -->
@endsection