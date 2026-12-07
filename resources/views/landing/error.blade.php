@extends('landing.layouts.app')

@section('content')
<!-- Header Section End -->

  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative mb-0">
    <div class="overlay"></div>
    <div class="container text-center position-absolute top-50 start-50 translate-middle">
      <div class="breadcrumb-inner">
        <h2 class="white mb-0">404 Error</h2>
      </div>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Error Section Starts -->
  <section class="error">
    <div class="container">
      <div class="error-inner">
        <div class="row align-items-center gy-5">
          <div class="col-lg-6">
            <div class="error-left text-center">
              <img src="{{ asset('landing/images/error1.png') }}" alt="error img" class="w-75 m-auto">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="error-right text-center">
              <h3 class="mb-2">Oops! Page Not Found</h3>
              <p class="mb-4">The page you were looking for cound not be found.</p>
              <form class="border-0 position-relative mb-3">
                <input type="text" placeholder="Search Here..." class="bg-grey h-auto">
                <a class="btn-primary position-absolute end-0 rounded-0 border-0" style="height: 48px" href="{{ route('pages.search-result') }}"><i class="fa fa-search" aria-hidden="true"></i></a>
              </form>
              <a href="{{ route('home') }}" class="btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Error Section Ends -->

  <!-- Involvement Banner Starts -->
  <section class="involvement-banner py-5">
    <div class="container">
      <div class="involvement-banner-inner text-center text-lg-start">
        <div class="row align-items-center gy-4">
          <div class="col-lg-8">
            <div class="involvement-banner-left">
              <ul class="list-unstyled d-flex flex-column flex-lg-row align-items-center gap-4">
                <li>
                  <span class="bg-white rounded-circle d-flex align-items-center justify-content-center"><img src="{{ asset('landing/images/handshake.png') }}" alt="handshake icon" class=""></span>
                </li>
                <li>
                  <h3 class="mb-0 white">Best Way ot Make a Difference in the Lives of Others</h3>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="involvement-banner-right text-lg-end">
              <a href="{{ route('contact') }}" class="btn-primary">Get Involved Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Involvement Banner Starts -->
@endsection
