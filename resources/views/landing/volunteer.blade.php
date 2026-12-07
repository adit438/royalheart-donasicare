@extends('landing.layouts.app')

@section('content')
<!-- Header Section End -->

  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative mb-0">
    <div class="overlay"></div>
    <div class="container text-center position-absolute top-50 start-50 translate-middle">
      <div class="breadcrumb-inner">
        <h2 class="white mb-0">Volunteers</h2>
      </div>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Volunteer Section Starts -->
  <section class="volunteer">
    <div class="container">
      <div class="volunteer-inner">
        <div class="row align-items-center gx-lg-5 gy-5">
          <div class="col-lg-6 order-2 order-lg-1">
            <div class="volunteer-left">
              <div class="row gy-4">
                <div class="col-md-6">
                  <div class="volunteer-box position-relative overflow-hidden">
                    <div class="volunteer-img">
                      <img src="{{ asset('landing/images/volunteers-filling-cardboard-boxes-2021-08-30-02-11-37-utc.jpg') }}" alt="volunteer img" class="w-100">
                    </div>
                    <div class="overlay"></div>
                    <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                      <h4 class="mb-2">Anna Smith</h4>
                      <span class="white">Volunteer</span>
                      <ul class="social-link mt-3">
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="volunteer-box position-relative overflow-hidden">
                    <div class="volunteer-img">
                      <img src="{{ asset('landing/images/man-joining-volunteer-organization-2021-08-31-07-03-461-utc.jpg') }}" alt="volunteer img" class="w-100">
                    </div>
                    <div class="overlay"></div>
                    <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                      <h4 class="mb-2">Ery Chick</h4>
                      <span class="white">Volunteer</span>
                      <ul class="social-link mt-3">
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="volunteer-box position-relative overflow-hidden">
                    <div class="volunteer-img">
                      <img src="{{ asset('landing/images/smiling-volunteer-organization-member-2021-08-31-07-03-46-utc.jpg') }}" alt="volunteer img" class="w-100">
                    </div>
                    <div class="overlay"></div>
                    <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                      <h4 class="mb-2">Debiie Kfop</h4>
                      <span class="white">Volunteer</span>
                      <ul class="social-link mt-3">
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="volunteer-box position-relative overflow-hidden">
                    <div class="volunteer-img">
                      <img src="{{ asset('landing/images/teen-volunteer-girl-2021-08-27-09-31-01-utc.jpg') }}" alt="volunteer img" class="w-100">
                    </div>
                    <div class="overlay"></div>
                    <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                      <h4 class="mb-2">Ana Smith</h4>
                      <span class="white">Volunteer</span>
                      <ul class="social-link mt-3">
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                        <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <div class="volunteer-right text-center text-lg-start">
              <span class="h4 fw-bold playfair blue">Volunteers</span>
              <h2 class="mt-1 mb-3">Meet those who help others in need.</h2>
              <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias aliquam doloremque dolorem aut quo in obs!</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Volunteer Section Ends -->

  <!-- volunteer Section Start -->
  <section class="volunteer p-0">
    <div class="volunteer-title section-padding">
      <div class="container">
        <div class="volunteer-title-inner text-center text-lg-start">
          <span class="h4 fw-bold playfair white">Volunteers</span>
          <h2 class="mt-1 mb-5 w-md-75 w-lg-50 m-auto m-lg-0">Our volunteers always going through the service</h2>
        </div>
      </div>
    </div>
    <div class="volunteer-body" style="margin-top: -85px;">
      <div class="container">
        <div class="volunteer-body-inner">
          <div class="row gy-4">
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/volunteers-filling-cardboard-boxes-2021-08-30-02-11-37-utc.jpg') }}" alt="volunteer img" class="w-100">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Anna Smith</h4>
                  <span class="white">Volunteer</span>
                  <ul class="social-link mt-3">
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/man-joining-volunteer-organization-2021-08-31-07-03-461-utc.jpg') }}" alt="volunteer img" class="w-100">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Ery Chick</h4>
                  <span class="white">Volunteer</span>
                  <ul class="social-link mt-3">
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/smiling-volunteer-organization-member-2021-08-31-07-03-46-utc.jpg') }}" alt="volunteer img" class="w-100">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Debiie Kfop</h4>
                  <span class="white">Volunteer</span>
                  <ul class="social-link mt-3">
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="volunteer-box position-relative overflow-hidden">
                <div class="volunteer-img">
                  <img src="{{ asset('landing/images/teen-volunteer-girl-2021-08-27-09-31-01-utc.jpg') }}" alt="volunteer img" class="w-100">
                </div>
                <div class="overlay"></div>
                <div class="volunteer-info text-center position-absolute start-50 translate-middle">
                  <h4 class="mb-2">Ana Smith</h4>
                  <span class="white">Volunteer</span>
                  <ul class="social-link mt-3">
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-facebook-f"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-twitter"></i></a></li>
                    <li class="d-inline-block"><a href="#" class="rounded-circle d-block me-1 text-center"><i class="fab fa-pinterest-p"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- volunteer Section End -->

  <!-- Donate Section Starts -->
  <section class="donate1 position-relative z-1">
    <div class="overlay bg-white"></div>
    <div class="container position-relative">
      <div class="donate-inner">
        <div class="donate-left text-center">
          <span class="h4 fw-bold playfair blue">Donate Now</span>
          <h2 class="mt-1 mb-3 w-lg-50 w-md-75 m-auto">Give a helping hand for a needy people</h2>
          <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias aliquam doloremque dolorem aut quo in obs!</p>
          <p class="secondary"><span class="fw-bold">Have any question about donation?</span><span class="d-block">Call us now: +123-4567-9810</span></p>
        </div>
      </div>
    </div>
  </section>
  <!-- Donate Section End -->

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
