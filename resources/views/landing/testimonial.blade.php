@extends('landing.layouts.app')

@section('content')
<!-- Header Section End -->

  <!-- Breadcrumb Section Starts -->
  <section class="breadcrumb position-relative mb-0">
    <div class="overlay"></div>
    <div class="container text-center position-absolute top-50 start-50 translate-middle">
      <div class="breadcrumb-inner">
        <h2 class="white mb-0">Testimonials</h2>
      </div>
    </div>
  </section>
  <!-- Breadcrumb Section Ends -->

  <!-- Testimonial Section Starts -->
  <section class="testimonial" style="background-image: none;">
  <div class="container">
    <div class="testimonial-inner">
      <div class="testimonial-title text-center">
        <span class="h4 fw-bold blue playfair">Testimonials</span>
        <h2 class="mt-1 mb-5 w-md-75 w-lg-50 m-auto">What clients say about our performance</h2>
      </div>
      <div class="testimonial-body ps-0">
        <div class="testimonial-slider2">
          <div class="slide mb-8 mx-2">
            <div class="testimonial-box p-4 text-center">
              <div class="testimonial-icon mb-2">
                <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
              </div>
              <div class="testimonial-review mb-4">
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                <ul class="list-unstyled d-flex gap-1 justify-content-center">
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                </ul>
              </div>
              <div class="reviewer" style="margin-bottom: -110px;">
                <div class="reviewer-image mb-3">
                  <img src="{{ asset('landing/images/review1.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                </div>
                <div class="reviewer-info">
                  <p class="fw-bold playfair blue h5 mb-1">M Hoagland</p>
                  <span class="small">CEO of Brandken</span>
                </div>
              </div>
            </div>
          </div>
          <div class="slide mb-8 mx-2">
            <div class="testimonial-box p-4 text-center">
              <div class="testimonial-icon mb-2">
                <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
              </div>
              <div class="testimonial-review mb-4">
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                <ul class="list-unstyled d-flex gap-1 justify-content-center">
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="far fa-star primary"></i></li>
                  <li><i class="far fa-star primary"></i></li>
                </ul>
              </div>
              <div class="reviewer" style="margin-bottom: -110px;">
                <div class="reviewer-image mb-3">
                  <img src="{{ asset('landing/images/review2.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                </div>
                <div class="reviewer-info">
                  <p class="fw-bold playfair blue h5 mb-1">Camerron Steve</p>
                  <span class="small">Volunteer Officer</span>
                </div>
              </div>
            </div>
          </div>
          <div class="slide mb-8 mx-2">
            <div class="testimonial-box p-4  text-center">
              <div class="testimonial-icon mb-2">
                <img src="{{ asset('landing/images/quote.PNG') }}" alt="qoute icon" class="mb-1 d-inline">
              </div>
              <div class="testimonial-review mb-4">
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                <ul class="list-unstyled d-flex gap-1 justify-content-center">
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="fas fa-star primary"></i></li>
                  <li><i class="far fa-star primary"></i></li>
                </ul>
              </div>
              <div class="reviewer" style="margin-bottom: -110px;">
                <div class="reviewer-image mb-3">
                  <img src="{{ asset('landing/images/review3.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                </div>
                <div class="reviewer-info">
                  <p class="fw-bold playfair blue h5 mb-1">Nell Kelson</p>
                  <span class="small">Volunteer</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </section>


  <section class="testimonial position-relative">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="testimonial-inner">
        <div class="testimonial-title text-lg-end text-center">
          <span class="h4 fw-bold playfair blue">Testimonials</span>
          <h2 class="mt-1 mb-5 w-md-75 w-lg-50 m-auto me-lg-0">What clients say about our performance</h2>
        </div>
        <div class="testimonial-body">
          <div class="testimonial-slider">
            <div class="slide mx-3">
              <div class="testimonial-box p-4 pb-6 text-center bg-white position-relative mb-8">
                <div class="testimonial-icon mb-2">
                  <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                </div>
                <div class="testimonial-review mb-2">
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                  <ul class="list-unstyled d-flex gap-1 justify-content-center">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                  </ul>
                </div>
                <div class="reviewer position-absolute start-50 translate-middle">
                  <div class="reviewer-image mb-4">
                    <img src="{{ asset('landing/images/review1.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                  </div>
                  <div class="reviewer-info">
                    <p class="fw-bold playfair primary h5 mb-1">M Hoagland</p>
                    <span class="small">CEO of Brandken</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="slide mx-3">
              <div class="testimonial-box p-4 pb-6 text-center bg-white position-relative mb-8">
                <div class="testimonial-icon mb-2">
                  <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                </div>
                <div class="testimonial-review mb-2">
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                  <ul class="list-unstyled d-flex gap-1 justify-content-center">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                </div>
                <div class="reviewer position-absolute  start-50 translate-middle">
                  <div class="reviewer-image mb-4">
                    <img src="{{ asset('landing/images/review2.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                  </div>
                  <div class="reviewer-info">
                    <p class="fw-bold playfair primary h5 mb-1">Caeroon Diaz</p>
                    <span class="small">CEO of Brandken</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="slide mx-3">
              <div class="testimonial-box p-4 pb-6 text-center bg-white position-relative mb-8">
                <div class="testimonial-icon mb-2">
                  <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                </div>
                <div class="testimonial-review mb-2">
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                  <ul class="list-unstyled d-flex gap-1 justify-content-center">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                </div>
                <div class="reviewer position-absolute  start-50 translate-middle">
                  <div class="reviewer-image mb-4">
                    <img src="{{ asset('landing/images/review3.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                  </div>
                  <div class="reviewer-info">
                    <p class="fw-bold playfair primary h5 mb-1">Nelly Kelson</p>
                    <span class="small">CEO of Brandken</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <Section class="testimonial bg-grey" style="background-image: none;">
    <div class="container">
      <div class="testimonial-inner">
        <div class="row gx-lg-5 gy-5">
          <div class="col-lg-5">
            <div class="testimonial-left text-center text-lg-start">
              <span class="h4 fw-bold playfair blue">Testimonial</span>
              <h2 class="mt-1 mb-3">What Donars say about our performance</h2>
              <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.</p>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="testimonial-right">
              <div class="testimonial-slider1">
                <div class="slide mb-8 mx-2">
                  <div class="testimonial-box p-4 text-center bg-primary">
                    <div class="testimonial-icon mb-2">
                      <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                    </div>
                    <div class="testimonial-review mb-4 white">
                      <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                      <ul class="list-unstyled d-flex gap-1 justify-content-center">
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                      </ul>
                    </div>
                    <div class="reviewer" style="margin-bottom: -110px;">
                      <div class="reviewer-image mb-3">
                        <img src="{{ asset('landing/images/review1.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                      </div>
                      <div class="reviewer-info">
                        <p class="fw-bold playfair blue h5 mb-1">M Hoagland</p>
                        <span class="small">CEO of Brandken</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="slide mb-8 mx-2">
                  <div class="testimonial-box p-4 text-center bg-primary">
                    <div class="testimonial-icon mb-2">
                      <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                    </div>
                    <div class="testimonial-review mb-4 white">
                      <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                      <ul class="list-unstyled d-flex gap-1 justify-content-center">
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="far fa-star white"></i></li>
                        <li><i class="far fa-star white"></i></li>
                      </ul>
                    </div>
                    <div class="reviewer" style="margin-bottom: -110px;">
                      <div class="reviewer-image mb-3">
                        <img src="{{ asset('landing/images/review2.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                      </div>
                      <div class="reviewer-info">
                        <p class="fw-bold playfair blue h5 mb-1">Camerron Steve</p>
                        <span class="small">Volunteer Officer</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="slide mb-8 mx-2">
                  <div class="testimonial-box p-4  text-center bg-primary">
                    <div class="testimonial-icon mb-2">
                      <img src="{{ asset('landing/images/quote.png') }}" alt="qoute icon" class="mb-1 d-inline">
                    </div>
                    <div class="testimonial-review mb-4 white">
                      <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                      <ul class="list-unstyled d-flex gap-1 justify-content-center">
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="fas fa-star white"></i></li>
                        <li><i class="far fa-star white"></i></li>
                      </ul>
                    </div>
                    <div class="reviewer" style="margin-bottom: -110px;">
                      <div class="reviewer-image mb-3">
                        <img src="{{ asset('landing/images/review3.jpg') }}" alt="reviewer" class="object-fit-cover rounded-circle d-inline" style="height: 70px; width: 70px;">
                      </div>
                      <div class="reviewer-info">
                        <p class="fw-bold playfair blue h5 mb-1">Nell Kelson</p>
                        <span class="small">Volunteer</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Section>

  <section class="testimonial1 position-relative">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="testimonial-inner">
        <div class="testimonial-title text-center mb-5">
          <span class="h4 fw-bold playfair white">Testimonial</span>
          <h2 class="mt-1 mb-3 white w-lg-75 w-md-50 m-auto">What Donars say about our performance</h2>
        </div>
        <div class="testimonial-body">
          <div class="testimonial-slider3">
            <div class="slide mx-3">
              <div class="testimonial-box p-4 bg-white position-relative">
                <div class="testimonial-review mb-3">
                  <ul class="list-unstyled d-flex gap-1 justify-content-start mb-2">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                  <p class="mb-0">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                </div>
                <div class="testimonial-info">
                  <ul class="list-unstyled d-flex align-items-center gap-3">
                    <li><img src="{{ asset('landing/images/review1.jpg') }}" class="object-fit-cover rounded-circle" alt="review image" style="height: 70px; width: 70px;"></li>
                    <li>
                      <p class="fw-bold playfair blue h5 mb-1">M Hoagland</p>
                      <span class="small">CEO of Brandken</span></li>
                  </ul>
                </div>
                <div class="testimonial-icon position-absolute">
                  <img src="{{ asset('landing/images/quote-blue.PNG') }}" alt="quote image">
                </div>
              </div>
            </div>
            <div class="slide mx-3">
              <div class="testimonial-box p-4 bg-white position-relative">
                <div class="testimonial-review mb-3">
                  <ul class="list-unstyled d-flex gap-1 justify-content-start mb-2">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                </div>
                <div class="testimonial-info">
                  <ul class="list-unstyled d-flex align-items-center gap-3">
                    <li><img src="{{ asset('landing/images/review2.jpg') }}" class="object-fit-cover rounded-circle" alt="review image" style="height: 70px; width: 70px;"></li>
                    <li>
                      <p class="fw-bold playfair blue h5 mb-1">Camerron Steve</p>
                      <span class="small">Volunteer Officer</span>
                  </ul>
                </div>
                <div class="testimonial-icon position-absolute">
                  <img src="{{ asset('landing/images/quote-blue.PNG') }}" alt="quote image">
                </div>
              </div>
            </div>
            <div class="slide mx-3">
              <div class="testimonial-box p-4 bg-white position-relative">
                <div class="testimonial-review mb-3">
                  <ul class="list-unstyled d-flex gap-1 justify-content-start mb-2">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                </div>
                <div class="testimonial-info">
                  <ul class="list-unstyled d-flex align-items-center gap-3">
                    <li><img src="{{ asset('landing/images/review3.jpg') }}" class="object-fit-cover rounded-circle" alt="review image" style="height: 70px; width: 70px;"></li>
                    <li>
                      <p class="fw-bold playfair blue h5 mb-1">Nell Kelson</p>
                      <span class="small">Volunteer</span>
                  </ul>
                </div>
                <div class="testimonial-icon position-absolute">
                  <img src="{{ asset('landing/images/quote-blue.PNG') }}" alt="quote image">
                </div>
              </div>
            </div>
            <div class="slide mx-3">
              <div class="testimonial-box p-4 bg-white position-relative">
                <div class="testimonial-review mb-3">
                  <ul class="list-unstyled d-flex gap-1 justify-content-start mb-2">
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="fas fa-star primary"></i></li>
                    <li><i class="far fa-star primary"></i></li>
                  </ul>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Rem asperiores assumenda reprehenderit totam repellendus ex libero alias nobis nihil culpa, nam voluptatem earum voluptatem expedita officia quia modi ullam facere Consequuntur.</p>
                </div>
                <div class="testimonial-info">
                  <ul class="list-unstyled d-flex align-items-center gap-3">
                    <li><img src="{{ asset('landing/images/review2.jpg') }}" class="object-fit-cover rounded-circle" alt="review image" style="height: 70px; width: 70px;"></li>
                    <li>
                      <p class="fw-bold playfair blue h5 mb-1">Camerron Steve</p>
                      <span class="small">Volunteer Officer</span>
                  </ul>
                </div>
                <div class="testimonial-icon position-absolute">
                  <img src="{{ asset('landing/images/quote-blue.PNG') }}" alt="quote image">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Testimonial Section Ends -->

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
