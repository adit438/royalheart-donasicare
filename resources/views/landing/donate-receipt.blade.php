@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5 d-print-none">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Resi Pembayaran Donasi</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li><a href="{{ route('donate') }}" class="white">Donasi</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Nota / Resi</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <section class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          @if (session('success'))
            <div class="alert alert-success mb-4 d-print-none">
              <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
          @endif

          <div class="card border-0 shadow-sm rounded-3 overflow-hidden" id="receipt-card">
            <div class="card-header bg-success text-white p-4 d-flex justify-content-between align-items-center">
              <div>
                <h4 class="mb-1 text-white fw-bold">BUKTI PEMBAYARAN DONASI</h4>
                <small class="opacity-75">DonasiCare &bull; Powered by Midtrans</small>
              </div>
              <span class="badge bg-white text-success px-3 py-2 fw-bold">
                LUNAS / SETTLEMENT
              </span>
            </div>

            <div class="card-body p-4 p-md-5 bg-white">
              <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                  <span class="text-muted small d-block">Nomor Resi Resmi</span>
                  <h5 class="fw-bold text-primary mb-0">{{ $donation->receipt_number ?? $donation->donation_code }}</h5>
                </div>
                <div class="text-md-end mt-2 mt-md-0">
                  <span class="text-muted small d-block">Tanggal Pembayaran</span>
                  <span class="fw-semibold">{{ ($donation->paid_at ?? $donation->updated_at)->format('d M Y, H:i') }} WIB</span>
                </div>
              </div>

              <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                  <tbody>
                    <tr>
                      <th class="bg-light text-muted fw-semibold" style="width: 40%;">Order ID Midtrans</th>
                      <td class="fw-bold">{{ $donation->midtrans_order_id ?? $donation->donation_code }}</td>
                    </tr>
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Transaction ID Midtrans</th>
                      <td>{{ $donation->midtrans_transaction_id ?? '-' }}</td>
                    </tr>
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Program Kampanye</th>
                      <td>{{ $donation->campaign->title ?? 'Donasi Umum DonasiCare' }}</td>
                    </tr>
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Nama Donatur</th>
                      <td>
                        {{ $donation->donor_name }}
                        @if ($donation->is_anonymous)
                          <span class="badge bg-secondary ms-1">Anonim (Hamba Allah)</span>
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Email Donatur</th>
                      <td>
                        {{ $donation->donor_email }}
                        @if ($donation->receipt_sent_at)
                          <span class="badge bg-success-subtle text-success border border-success-subtle ms-2">
                            <i class="fas fa-envelope me-1"></i>Resi Terkirim ke Email
                          </span>
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Metode Pembayaran</th>
                      <td>{{ $donation->payment_channel ?? $donation->payment_method }}</td>
                    </tr>
                    @if ($donation->va_number)
                      <tr>
                        <th class="bg-light text-muted fw-semibold">Nomor Virtual Account</th>
                        <td>{{ $donation->va_number }}</td>
                      </tr>
                    @endif
                    <tr>
                      <th class="bg-light text-muted fw-semibold">Total Donasi</th>
                      <td class="fs-4 fw-bold text-success">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              @if ($donation->message)
                <div class="p-3 bg-light border-start border-4 border-warning rounded mb-4">
                  <span class="small text-muted d-block mb-1 fw-semibold">Doa / Pesan Kebaikan:</span>
                  <p class="mb-0 fst-italic">"{{ $donation->message }}"</p>
                </div>
              @endif

              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top d-print-none">
                <div class="d-flex gap-2">
                  <button type="button" onclick="window.print()" class="btn btn-primary fw-semibold">
                    <i class="fas fa-print me-2"></i>Cetak / Simpan PDF Resi
                  </button>
                  <a href="{{ route('donate') }}" class="btn btn-outline-primary fw-semibold">
                    <i class="fas fa-heart me-2"></i>Donasi Lagi
                  </a>
                </div>
                <a href="{{ route('home') }}" class="btn btn-light border">Kembali ke Beranda</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
