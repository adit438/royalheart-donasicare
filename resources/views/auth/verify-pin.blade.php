@extends('landing.layouts.app')

@section('title', 'Verifikasi PIN Email - DonasiCare')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning rounded-circle mb-3" style="width: 56px; height: 56px;">
                                <i class="fas fa-envelope-open-text fs-4"></i>
                            </div>
                            <h1 class="h4 fw-bold text-dark mb-1">Verifikasi PIN Email</h1>
                            <p class="text-muted small mb-0">
                                Kami telah mengirimkan kode PIN 6 digit ke email <strong>{{ $email }}</strong>.
                            </p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success py-2 small">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.verify-pin.submit') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="pin" class="form-label small fw-semibold">Masukkan Kode PIN (6 Digit) <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="pin"
                                       name="pin"
                                       maxlength="6"
                                       inputmode="numeric"
                                       pattern="[0-9]{6}"
                                       class="form-control form-control-lg text-center fw-bold @error('pin') is-invalid @enderror"
                                       style="letter-spacing: 8px; font-size: 24px;"
                                       placeholder="••••••"
                                       required
                                       autofocus>
                                <div class="form-text small text-muted text-center mt-2">
                                    Kode PIN berlaku selama 10 menit.
                                </div>
                            </div>

                            <button type="submit" class="btn w-100 fw-semibold py-2 text-white" style="background-color: #ff6b1a; border-radius: 6px;">
                                Verifikasi &amp; Aktifkan Akun
                            </button>
                        </form>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <form method="POST" action="{{ route('register.resend-pin') }}">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 small text-decoration-none fw-semibold">
                                    Kirim Ulang PIN
                                </button>
                            </form>
                            <a href="{{ route('register') }}" class="small text-muted text-decoration-underline">Ganti Email</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
