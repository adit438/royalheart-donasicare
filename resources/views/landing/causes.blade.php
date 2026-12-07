@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Our Causes</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Causes</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Causes Section Start -->
  <section class="causes-section py-5">
    <div class="container">
      <div class="text-center mb-4">
        <span class="blue playfair fw-bold h4">Program Bantuan Kemanusiaan</span>
        <h2 class="mt-2 mb-3">Dukung Program Prioritas RoyalHeart</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">Setiap kontribusi yang Anda berikan adalah nafas baru bagi mereka yang membutuhkan. Pilih program amal di bawah ini dan jadilah bagian dari perubahan positif.</p>
      </div>

      <!-- Filter Kategori & Pencarian -->
      <div class="row justify-content-between align-items-center mb-4 gy-3">
        <div class="col-lg-8">
          <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('causes.index', request()->except('category', 'page')) }}"
               class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }}">
              Semua Program
            </a>
            @foreach ($categories ?? [] as $category)
              <a href="{{ route('causes.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                 class="btn btn-sm {{ request('category') === $category->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $category->name }} ({{ $category->campaigns_count ?? 0 }})
              </a>
            @endforeach
          </div>
        </div>
        <div class="col-lg-4">
          <form action="{{ route('causes.index') }}" method="GET" class="d-flex gap-2">
            @if (request('category'))
              <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control form-control-sm"
                   placeholder="Cari program donasi...">
            <button type="submit" class="btn btn-sm btn-primary px-3">Cari</button>
          </form>
        </div>
      </div>

      <div class="row gy-4">
        @forelse ($campaigns as $campaign)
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
            <div class="cause-box card h-100 border-0 shadow-sm overflow-hidden">
              <div class="cause-img position-relative">
                <img src="{{ $imageUrl }}"
                     class="card-img-top"
                     alt="{{ $campaign->title }}"
                     style="height: 240px; object-fit: cover;">
                <span class="badge bg-warning position-absolute top-0 end-0 m-3 px-3 py-2 text-dark fw-bold">
                  {{ $campaign->category->name ?? 'Kemanusiaan' }}
                </span>
              </div>

              <div class="card-body p-4 d-flex flex-column">
                <h4 class="card-title mb-3">
                  <a href="{{ route('causes.slug', $campaign->slug) }}" class="blue text-decoration-none">
                    {{ $campaign->title }}
                  </a>
                </h4>
                <p class="card-text text-muted flex-grow-1">
                  {{ \Illuminate\Support\Str::limit($campaign->short_description, 130) }}
                </p>

                <div class="progress-bar-section my-3">
                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Tercapai</span>
                    <span class="fw-bold">{{ $percentage }}%</span>
                  </div>
                  <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-warning"
                         role="progressbar"
                         style="width: {{ $percentage }}%;"
                         aria-valuenow="{{ $percentage }}"
                         aria-valuemin="0"
                         aria-valuemax="100"></div>
                  </div>
                  <div class="d-flex justify-content-between mt-2 small">
                    <div>
                      <span class="text-muted d-block">Terkumpul:</span>
                      <strong class="primary">Rp {{ number_format($collected, 0, ',', '.') }}</strong>
                    </div>
                    <div class="text-end">
                      <span class="text-muted d-block">Target:</span>
                      <strong>Rp {{ number_format($target, 0, ',', '.') }}</strong>
                    </div>
                  </div>
                </div>

                <div class="d-flex gap-2 mt-2">
                  <a href="{{ route('causes.slug', $campaign->slug) }}" class="btn btn-outline-secondary w-50">Detail</a>
                  @if ($campaign->status === 'active')
                    <a href="{{ route('donate', ['campaign' => $campaign->id]) }}" class="btn btn-primary w-50">Donasi</a>
                  @else
                    <button type="button" class="btn btn-secondary w-50" disabled>Selesai</button>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card border-0 shadow-sm p-5 text-center bg-white">
              <h4 class="blue mb-2">Belum Ada Program Donasi</h4>
              <p class="text-muted mb-3">Program kampanye donasi akan muncul di sini setelah ditambahkan melalui panel admin.</p>
              <div>
                <a href="{{ route('donate') }}" class="btn btn-primary px-4">Kirim Donasi Umum</a>
              </div>
            </div>
          </div>
        @endforelse
      </div>

      @if (method_exists($campaigns, 'links') && $campaigns->hasPages())
        <div class="d-flex justify-content-center mt-5">
          {{ $campaigns->links() }}
        </div>
      @endif
    </div>
  </section>
  <!-- Causes Section End -->
@endsection