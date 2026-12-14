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
  <section class="donation-page py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="blue playfair fw-bold h4">Bantu Mereka yang Membutuhkan</span>
        <h2 class="mt-2 mb-3">Formulir Donasi Kemanusiaan DonasiCare</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">Berapapun jumlah yang Anda berikan akan sangat bermakna untuk menyelamatkan nyawa, memberikan makanan, dan membuka masa depan anak-anak.</p>
      </div>

      <div class="row g-4 justify-content-center align-items-start">
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm p-4 p-md-5 bg-white rounded-3">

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

            <form action="{{ route('donate.store') }}" method="POST" id="donationForm">
              @csrf

              <!-- Program Selection -->
              <div class="mb-4">
                <label for="campaign_id" class="form-label fw-bold blue">1. Pilih Program Donasi</label>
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
                <label class="form-label fw-bold blue">2. Pilih Nominal Donasi (Rupiah / IDR)</label>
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
                  <span class="input-group-text fw-bold bg-white">Rp</span>
                  <input type="number"
                         class="form-control p-3 fw-bold"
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
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <label class="form-label fw-bold blue mb-0">3. Metode Pembayaran (Midtrans)</label>
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Otomatis &amp; Instan</span>
                </div>
                <div class="row g-2">
                  <div class="col-12">
                    <label class="border rounded-3 p-3 d-flex align-items-center gap-3 w-100 cursor-pointer bg-light-subtle" for="pay_transfer" style="cursor: pointer;">
                      <input class="form-check-input mt-0 payment-method-radio" type="radio" name="payment_method" id="pay_transfer" value="Transfer Bank / Virtual Account"
                        {{ old('payment_method', 'Transfer Bank / Virtual Account') === 'Transfer Bank / Virtual Account' ? 'checked' : '' }}>
                      <div>
                        <div class="fw-semibold"><i class="fas fa-university me-2 primary"></i>Virtual Account (BCA, BNI, BRI, Mandiri)</div>
                        <small class="text-muted">Pembayaran otomatis terverifikasi melalui Midtrans Virtual Account</small>
                      </div>
                    </label>
                  </div>
                  <div class="col-12">
                    <label class="border rounded-3 p-3 d-flex align-items-center gap-3 w-100 cursor-pointer bg-light-subtle" for="pay_qris" style="cursor: pointer;">
                      <input class="form-check-input mt-0 payment-method-radio" type="radio" name="payment_method" id="pay_qris" value="QRIS / E-Wallet"
                        {{ old('payment_method') === 'QRIS / E-Wallet' ? 'checked' : '' }}>
                      <div>
                        <div class="fw-semibold"><i class="fas fa-qrcode me-2 primary"></i>QRIS / GoPay / E-Wallet</div>
                        <small class="text-muted">Scan QRIS atau bayar instan dengan GoPay &amp; ShopeePay</small>
                      </div>
                    </label>
                  </div>
                  <div class="col-12">
                    <label class="border rounded-3 p-3 d-flex align-items-center gap-3 w-100 cursor-pointer bg-light-subtle" for="pay_card" style="cursor: pointer;">
                      <input class="form-check-input mt-0 payment-method-radio" type="radio" name="payment_method" id="pay_card" value="Kartu Kredit / Debit"
                        {{ old('payment_method') === 'Kartu Kredit / Debit' ? 'checked' : '' }}>
                      <div>
                        <div class="fw-semibold"><i class="far fa-credit-card me-2 primary"></i>Kartu Kredit / Debit</div>
                        <small class="text-muted">Mendukung Visa &amp; Mastercard dengan proteksi 3DS</small>
                      </div>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Donor Information -->
              <div class="mb-4">
                <h5 class="blue mb-3 pb-2 border-bottom">4. Informasi Donatur</h5>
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

              <button type="submit" class="btn-primary w-100 border-0 py-3 fw-bold text-center">
                <i class="fas fa-lock me-2"></i>Lanjutkan Pembayaran via Midtrans
              </button>
            </form>
          </div>
        </div>

        <!-- Ringkasan Donasi Sidebar -->
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm bg-white rounded-3 overflow-hidden position-sticky" style="top: 24px;">
            <div class="p-4 border-bottom bg-white">
              <span class="badge bg-warning-subtle text-warning border border-warning-subtle mb-2">Ringkasan Donasi</span>
              <h5 class="blue fw-bold mb-0">Detail Kontribusi Anda</h5>
            </div>

            <div class="p-4">
              <div class="mb-3 pb-3 border-bottom">
                <span class="text-muted small d-block mb-1">Program Tujuan</span>
                <h6 class="fw-bold mb-0" id="summaryCampaign">{{ $selectedCampaign->title ?? 'Donasi Umum / Tanpa Program Khusus' }}</h6>
              </div>

              <div class="mb-3 pb-3 border-bottom">
                <span class="text-muted small d-block mb-1">Metode Pembayaran</span>
                <span class="fw-semibold" id="summaryMethod">{{ old('payment_method', 'Transfer Bank / Virtual Account') }}</span>
              </div>

              <div class="mb-4 p-3 rounded-3 bg-light d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-muted">Total Donasi</span>
                <span class="h4 fw-bold primary mb-0" id="summaryAmount">Rp {{ number_format($currentAmount, 0, ',', '.') }}</span>
              </div>

              <div class="d-grid gap-3 small text-muted">
                <div class="d-flex align-items-start gap-2">
                  <i class="fas fa-shield-alt primary mt-1"></i>
                  <div><strong class="text-dark">Midtrans Payment Gateway</strong><br>Langsung diarahkan ke halaman pembayaran resmi Midtrans Sandbox.</div>
                </div>
                <div class="d-flex align-items-start gap-2">
                  <i class="fas fa-clock primary mt-1"></i>
                  <div><strong class="text-dark">Batas Waktu 5 Menit</strong><br>Selesaikan pembayaran sebelum 5 menit agar transaksi tidak otomatis kedaluwarsa.</div>
                </div>
                <div class="d-flex align-items-start gap-2">
                  <i class="fas fa-receipt primary mt-1"></i>
                  <div><strong class="text-dark">Nota / Resi Otomatis</strong><br>Bukti pembayaran langsung tampil di website dan dikirim ke email Anda.</div>
                </div>
              </div>
            </div>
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
      const campaignSelect = document.getElementById('campaign_id');
      const methodRadios = document.querySelectorAll('.payment-method-radio');
      const summaryCampaign = document.getElementById('summaryCampaign');
      const summaryMethod = document.getElementById('summaryMethod');
      const summaryAmount = document.getElementById('summaryAmount');

      function formatRupiah(num) {
        const val = parseInt(num, 10);
        if (isNaN(val) || val <= 0) return 'Rp 0';
        return 'Rp ' + val.toLocaleString('id-ID');
      }

      function updateSummaryAmount(val) {
        if (summaryAmount) {
          summaryAmount.textContent = formatRupiah(val);
        }
      }

      if (campaignSelect && summaryCampaign) {
        campaignSelect.addEventListener('change', function () {
          const selected = this.options[this.selectedIndex];
          summaryCampaign.textContent = this.value ? selected.text : 'Donasi Umum / Tanpa Program Khusus';
        });
      }

      methodRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
          if (this.checked && summaryMethod) {
            summaryMethod.textContent = this.value;
          }
        });
      });

      if (!amountInput) return;

      radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
          if (this.checked) {
            amountInput.value = this.value;
            updateSummaryAmount(this.value);
          }
        });
      });

      amountInput.addEventListener('input', function () {
        const currentVal = this.value;
        updateSummaryAmount(currentVal);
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
