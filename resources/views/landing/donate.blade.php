@extends('landing.layouts.app')

@section('content')
  <!-- Breadcrumb Section Start -->
  <section class="breadcrumb position-relative d-flex align-items-center justify-content-center py-5">
    <div class="overlay"></div>
    <div class="container position-relative z-1 text-center white">
      <h1 class="white mb-3">Donate Now</h1>
      <ul class="list-unstyled d-flex justify-content-center gap-2 mb-0">
        <li><a href="{{ route('home') }}" class="white">Home</a></li>
        <li><span class="white">/</span></li>
        <li class="primary active fw-bold">Donasi</li>
      </ul>
    </div>
  </section>
  <!-- Breadcrumb Section End -->

  <!-- Donation Page Start -->
  <section class="donation-page py-5">
    <div class="container">
      <div class="text-center mb-5">
        <span class="blue playfair fw-bold h4">Bantu Mereka yang Membutuhkan</span>
        <h2 class="mt-2 mb-3">Formulir Donasi Kemanusiaan RoyalHeart</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">Berapapun jumlah yang Anda berikan akan sangat bermakna untuk menyelamatkan nyawa, memberikan makanan, dan membuka masa depan anak-anak.</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm p-4 p-md-5 bg-white rounded">

            @if (session('success'))
              <div class="alert alert-success mb-4">
                {{ session('success') }}
              </div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger mb-4">
                <ul class="mb-0 small">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('donate.store') }}" method="POST" enctype="multipart/form-data" id="donationForm">
              @csrf

              <!-- Program Selection -->
              <div class="mb-4">
                <label for="campaign_id" class="form-label fw-bold">Pilih Program Donasi</label>
                <select name="campaign_id" id="campaign_id" class="form-select p-3">
                  <option value="">-- Donasi Umum / Tanpa Program Khusus --</option>
                  @foreach ($campaigns ?? [] as $campaign)
                    <option value="{{ $campaign->id }}"
                      {{ (string) old('campaign_id', $selectedCampaign->id ?? '') === (string) $campaign->id ? 'selected' : '' }}>
                      {{ $campaign->title }}
                    </option>
                  @endforeach
                </select>
              </div>

              <!-- Amount Selection (Rupiah) -->
              @php
                $presetAmounts = [25000, 50000, 100000, 250000];
                $currentAmount = (int) old('amount', 50000);
              @endphp
              <div class="mb-4">
                <label class="form-label fw-bold">Pilih Nominal Donasi (Rupiah / IDR)</label>
                <div class="row g-2 mb-3">
                  @foreach ($presetAmounts as $index => $nominal)
                    <div class="col-6 col-sm-3">
                      <input type="radio"
                             class="btn-check preset-amount-radio"
                             name="preset_amount"
                             id="amt{{ $index + 1 }}"
                             value="{{ $nominal }}"
                             {{ $currentAmount === $nominal ? 'checked' : '' }}>
                      <label class="btn btn-outline-warning w-100 py-3 fw-bold" for="amt{{ $index + 1 }}">
                        Rp {{ number_format($nominal, 0, ',', '.') }}
                      </label>
                    </div>
                  @endforeach
                </div>

                <div class="input-group">
                  <span class="input-group-text fw-bold">Rp</span>
                  <input type="number"
                         class="form-control p-3"
                         id="amountInput"
                         name="amount"
                         min="10000"
                         step="1000"
                         value="{{ $currentAmount }}"
                         placeholder="Atau ketik nominal lainnya (minimal Rp 10.000)"
                         required>
                </div>
                <div class="form-text small text-muted">Minimal donasi Rp 10.000.</div>
              </div>

              <!-- Payment Method -->
              <div class="mb-4">
                <label class="form-label fw-bold">Metode Pembayaran</label>
                <div class="d-flex flex-wrap gap-3">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="pay_transfer" value="Transfer Bank / Virtual Account"
                      {{ old('payment_method', 'Transfer Bank / Virtual Account') === 'Transfer Bank / Virtual Account' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="pay_transfer">
                      <i class="fas fa-university me-1 primary"></i> Transfer Bank / Virtual Account
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="pay_qris" value="QRIS / E-Wallet"
                      {{ old('payment_method') === 'QRIS / E-Wallet' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="pay_qris">
                      <i class="fas fa-qrcode me-1 primary"></i> QRIS / E-Wallet (GoPay, OVO, Dana)
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="pay_card" value="Kartu Kredit / Debit"
                      {{ old('payment_method') === 'Kartu Kredit / Debit' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="pay_card">
                      <i class="far fa-credit-card me-1 primary"></i> Kartu Kredit / Debit
                    </label>
                  </div>
                </div>
              </div>

              <!-- Payment Proof (Optional) -->
              <div class="mb-4">
                <label for="payment_proof" class="form-label fw-bold">Bukti Pembayaran (Opsional)</label>
                <input type="file"
                       id="payment_proof"
                       name="payment_proof"
                       accept=".jpg,.jpeg,.png,.pdf"
                       class="form-control p-2">
                <div class="form-text small text-muted">Format JPG, PNG, atau PDF. Maksimal 4 MB.</div>
              </div>

              <!-- Donor Information -->
              <div class="mb-4">
                <h5 class="blue mb-3 pb-2 border-bottom">Informasi Donatur</h5>
                <div class="row gy-3">
                  <div class="col-md-6">
                    <label for="donor_name" class="form-label small fw-semibold">Nama Lengkap *</label>
                    <input type="text"
                           id="donor_name"
                           name="donor_name"
                           value="{{ old('donor_name', auth()->user()->name ?? '') }}"
                           class="form-control p-3"
                           placeholder="Nama Anda"
                           required>
                  </div>
                  <div class="col-md-6">
                    <label for="donor_email" class="form-label small fw-semibold">Alamat Email *</label>
                    <input type="email"
                           id="donor_email"
                           name="donor_email"
                           value="{{ old('donor_email', auth()->user()->email ?? '') }}"
                           class="form-control p-3"
                           placeholder="email@contoh.com"
                           required>
                  </div>
                  <div class="col-md-6">
                    <label for="donor_phone" class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                    <input type="tel"
                           id="donor_phone"
                           name="donor_phone"
                           value="{{ old('donor_phone') }}"
                           class="form-control p-3"
                           placeholder="+62 8xxxxxxxxxx">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Opsi Tampilan Nama</label>
                    <div class="form-check mt-2">
                      <input class="form-check-input" type="checkbox" id="is_anonymous" name="is_anonymous" value="1"
                        {{ old('is_anonymous') ? 'checked' : '' }}>
                      <label class="form-check-label small" for="is_anonymous">
                        Sembunyikan nama saya (Donatur Anonim / Hamba Allah)
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="message" class="form-label small fw-semibold">Pesan / Doa Kebaikan (Opsional)</label>
                    <textarea id="message" name="message" rows="3" class="form-control p-3" placeholder="Tuliskan doa atau pesan penyemangat bagi penerima manfaat...">{{ old('message') }}</textarea>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn-primary w-100 border-0 py-3 fw-bold text-center">Lanjutkan Pembayaran Donasi</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Donation Page End -->

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const radios = document.querySelectorAll('.preset-amount-radio');
      const amountInput = document.getElementById('amountInput');

      if (!amountInput) return;

      radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
          if (this.checked) {
            amountInput.value = this.value;
          }
        });
      });

      amountInput.addEventListener('input', function () {
        const currentVal = this.value;
        let matched = false;
        radios.forEach(function (radio) {
          const isMatch = radio.value === currentVal;
          radio.checked = isMatch;
          if (isMatch) matched = true;
        });
        if (!matched) {
          radios.forEach(function (radio) {
            radio.checked = false;
          });
        }
      });
    });
  </script>
@endsection