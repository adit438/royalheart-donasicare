@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Pembayaran Midtrans</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li><a href="{{ route('donate') }}" class="white">Donasi</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Midtrans Sandbox</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <section class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          @if (session('info'))
            <div class="alert alert-info mb-4">{{ session('info') }}</div>
          @endif

          @if (session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
          @endif

          <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-header {{ $donation->status === 'rejected' ? 'bg-danger' : 'bg-primary' }} text-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div>
                <h4 class="mb-1 text-white fw-bold">Midtrans Payment Gateway (Sandbox)</h4>
                <small class="opacity-75">Order ID: {{ $donation->midtrans_order_id ?? $donation->donation_code }}</small>
              </div>
              <div class="text-end">
                @if ($donation->status === 'rejected')
                  <span class="badge bg-white text-danger px-3 py-2 fw-bold">KEDALUWARSA / GAGAL</span>
                @else
                  <div class="bg-white text-dark rounded px-3 py-2 text-center">
                    <small class="d-block text-muted" style="font-size: 11px;">Selesaikan pembayaran dalam</small>
                    <span id="countdown-timer" class="fw-bold fs-5 text-danger">--:--</span>
                  </div>
                @endif
              </div>
            </div>

            <div class="card-body p-4 p-md-5 bg-white">
              <div class="row g-4 mb-4">
                <div class="col-md-6">
                  <div class="p-3 bg-light rounded h-100">
                    <p class="text-muted small mb-1">Program Donasi</p>
                    <h6 class="fw-bold mb-3">{{ $donation->campaign->title ?? 'Donasi Umum DonasiCare' }}</h6>

                    <p class="text-muted small mb-1">Donatur</p>
                    <h6 class="fw-bold mb-1">{{ $donation->donor_name }}</h6>
                    <p class="text-muted small mb-0">{{ $donation->donor_email }}</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 bg-light rounded h-100">
                    <p class="text-muted small mb-1">Metode Pembayaran</p>
                    <h6 class="fw-bold mb-3">{{ $donation->payment_channel ?? $donation->payment_method }}</h6>

                    <p class="text-muted small mb-1">Total Pembayaran</p>
                    <h3 class="fw-bold text-primary mb-0">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</h3>
                  </div>
                </div>
              </div>

              @if ($donation->status === 'rejected')
                <div class="alert alert-danger border-0 p-4 text-center mb-4">
                  <i class="fas fa-times-circle fa-3x text-danger mb-3 d-block"></i>
                  <h5 class="fw-bold mb-2">Pembayaran Otomatis Gagal / Kedaluwarsa</h5>
                  <p class="mb-3 small">
                    {{ $donation->rejection_reason ?? 'Batas waktu pembayaran 5 menit telah habis sehingga transaksi dibatalkan otomatis oleh sistem.' }}
                  </p>
                  <a href="{{ route('donate') }}" class="btn btn-primary fw-bold px-4 py-2">
                    <i class="fas fa-redo me-2"></i>Buat Donasi Baru
                  </a>
                </div>
              @else
                <div id="active-payment-box" class="border rounded-3 p-4 mb-4 text-center" style="background-color: #f8fafc;">
                  <div class="alert alert-warning small text-start mb-4">
                    <i class="fas fa-clock me-1"></i>
                    Klik tombol di bawah untuk membuka popup pembayaran <strong>Midtrans Sandbox</strong>. Selesaikan pembayaran sebelum pukul <strong>{{ $donation->expires_at?->format('H:i:s') }} WIB</strong> (5 menit) agar transaksi tidak otomatis gagal.
                  </div>

                  <div class="d-grid gap-2">
                    <button type="button" id="pay-button" class="btn btn-primary btn-lg w-100 fw-bold py-3">
                      <i class="fas fa-credit-card me-2"></i>Bayar Sekarang via Midtrans Sandbox
                    </button>

                    <form action="{{ route('donate.midtrans.sync', $donation->donation_code) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-outline-success w-100 fw-semibold py-2">
                        <i class="fas fa-sync-alt me-1"></i>Cek &amp; Sinkronkan Status Pembayaran
                      </button>
                    </form>
                  </div>
                </div>

                <div id="expired-payment-box" class="alert alert-danger border-0 p-4 text-center mb-4 d-none">
                  <i class="fas fa-times-circle fa-3x text-danger mb-3 d-block"></i>
                  <h5 class="fw-bold mb-2">Waktu Pembayaran Habis (5 Menit)</h5>
                  <p class="mb-3 small">Transaksi telah otomatis gagal/kedaluwarsa karena melewati batas waktu 5 menit.</p>
                  <a href="{{ route('donate') }}" class="btn btn-primary fw-bold px-4 py-2">
                    <i class="fas fa-redo me-2"></i>Buat Donasi Baru
                  </a>
                </div>

                <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                        data-client-key="{{ $clientKey }}"></script>
              @endif

              <div class="text-center mt-3">
                <a href="{{ route('donate') }}" class="text-muted small text-decoration-underline">Kembali ke Halaman Donasi</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($donation->status === 'pending' && $donation->expires_at)
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const expiresAtMs = {{ $donation->expires_at->timestamp * 1000 }};
        const timerEl = document.getElementById('countdown-timer');
        const activeBox = document.getElementById('active-payment-box');
        const expiredBox = document.getElementById('expired-payment-box');
        const statusUrl = @json(route('donate.status', $donation->donation_code));
        const payButton = document.getElementById('pay-button');
        const snapToken = @json($donation->midtrans_snap_token);

        function syncAndRedirect() {
          fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (data) {
              if (data.status === 'verified' && data.receipt_url) {
                window.location.href = data.receipt_url;
              } else if (data.status === 'rejected') {
                handleExpired();
              }
            })
            .catch(function () {});
        }

        if (payButton && typeof window.snap !== 'undefined') {
          payButton.addEventListener('click', function () {
            window.snap.pay(snapToken, {
              onSuccess: function () {
                syncAndRedirect();
              },
              onPending: function () {
                syncAndRedirect();
              },
              onError: function () {
                syncAndRedirect();
              },
              onClose: function () {
                syncAndRedirect();
              }
            });
          });
        }

        let expiredHandled = false;

        function handleExpired() {
          if (expiredHandled) return;
          expiredHandled = true;
          if (timerEl) timerEl.textContent = '00:00';
          if (activeBox) activeBox.classList.add('d-none');
          if (expiredBox) expiredBox.classList.remove('d-none');
          fetch(statusUrl, { headers: { 'Accept': 'application/json' } }).catch(function () {});
        }

        function updateCountdown() {
          const diffSeconds = Math.floor((expiresAtMs - Date.now()) / 1000);
          if (diffSeconds <= 0) {
            handleExpired();
            clearInterval(timerInterval);
            return;
          }
          const mins = String(Math.floor(diffSeconds / 60)).padStart(2, '0');
          const secs = String(diffSeconds % 60).padStart(2, '0');
          if (timerEl) timerEl.textContent = mins + ':' + secs;
        }

        updateCountdown();
        const timerInterval = setInterval(updateCountdown, 1000);
      });
    </script>
  @endif
@endsection
