<!-- Header Section Start -->
  <header class="position-relative z-3">

    <style>
      .user-nav-dropdown .dropdown-menu {
        margin-top: 0 !important;
      }
      .user-nav-dropdown:hover .dropdown-menu,
      .user-nav-dropdown .dropdown-menu:hover {
        display: block;
      }
    </style>

    <div class="header-top py-1 bg-secondary white">
      <div class="container">
        <div class="header-top-inner">
          <div class="row align-items-center">
            <div class="col-lg-6">
              <div class="header-top-left">
                <ul class="list-unstyled d-flex gap-4 small mb-0">
                  <li><i class="fas fa-phone me-2 primary"></i>+62 812-3456-7890</li>
                  <li><i class="far fa-envelope me-2 primary"></i>info@donasicare.org</li>
                  <li><i class="far fa-clock me-2 primary"></i>Sen - Jum: 09:00 - 17:00</li>
                </ul>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="header-top-left d-flex align-items-center justify-content-end gap-2">
                <ul class="list-unstyled d-flex gap-4 me-3 small mb-0">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                </ul>

                @auth
                  @if (Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light fw-semibold" style="padding: 9px 15px;">
                      <i class="fas fa-tachometer-alt me-1"></i> Dashboard Admin
                    </a>
                  @endif
                @else
                  <a href="{{ route('login') }}" class="btn-primary" style="padding: 10px 20px;">
                    Donasi Sekarang<i class="fas fa-arrow-right ms-2"></i>
                  </a>
                @endauth
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="header-nav header-nav-menu py-3" id="header-nav-menu">
      <div class="container">
        <div class="header-nav-inner d-flex justify-content-between">
          <div class="header-logo">
            <a href="{{ route('home') }}" class="text-decoration-none">
              <span class="fs-3 fw-bold" style="color: #0b2545;">Donasi<span style="color: #ff5722;">Care</span></span>
            </a>
          </div>
          <div class="header-nav-right d-flex align-items-center">
            <div class="navbar-collapse justify-content-center playfair" id="bs-example-navbar-collapse-1">
                <ul class="navbar-nav flex-row align-items-center" id="responsive-menu">
                  <li class="nav-item">
                    <a class="nav-link text fw-bold {{ request()->routeIs('Home', 'home') ? 'active' : '' }}" href="{{ route('home') }}">
                      Beranda
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text fw-bold {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text fw-bold {{ request()->routeIs('causes.*') ? 'active' : '' }}" href="#" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Program Donasi
                    </a>
                    <ul class="dropdown-menu bg-lightgrey p-0 rounded-0 border-0">
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('causes.index') }}">Daftar Program</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('causes.detail') }}">Detail Program</a></li>
                    </ul>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text fw-bold {{ request()->routeIs('events.*') ? 'active' : '' }}" href="#" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Kegiatan
                    </a>
                    <ul class="dropdown-menu bg-lightgrey p-0 rounded-0 border-0">
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('events.index') }}">Daftar Kegiatan</a></li> 
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('events.detail') }}">Detail Kegiatan</a></li>
                    </ul>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text fw-bold {{ request()->routeIs('pages.*', 'movie.*') ? 'active' : '' }}" href="#" role="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      Halaman
                    </a>
                    <ul class="dropdown-menu bg-lightgrey p-0 rounded-0 border-0">
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0" 
                        href="{{ route('pages.faq') }}">Tanya Jawab (FAQ)</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('pages.testimonial') }}">Testimoni</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('pages.gallery') }}">Galeri</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('movie.index') }}">Video & Dokumenter</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('pages.volunteer') }}">Relawan</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('pages.search-result') }}">Pencarian</a></li>
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0" 
                          href="{{ route('pages.error') }}">Error 404</a></li>   
                      <li><a class="dropdown-item fw-bold text-capitalize black border-0"
                          href="{{ route('pages.coming-soon') }}">Segera Hadir</a></li>
                    </ul>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text fw-bold {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                  </li>
                  @auth
                    <li class="nav-item">
                      <a class="nav-link text fw-bold {{ request()->routeIs('donate') ? 'active' : '' }}" href="{{ route('donate') }}">Donasi</a>
                    </li>
                  @endauth
                </ul>
              </div>
              <a href="#search1" class="mt_search text px-3">
                <i class="fa fa-search"></i>
              </a>

              @auth
                <div class="dropdown ms-2 user-nav-dropdown">
                  <a href="#" class="d-flex flex-column align-items-center text-decoration-none text-dark"
                     id="userProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ Auth::user()->avatar_url }}"
                         alt="{{ Auth::user()->name }}"
                         class="rounded-circle border"
                         style="width: 36px; height: 36px; object-fit: cover;">
                    <span class="mt-1 fw-semibold text-truncate" style="font-size: 11px; max-width: 90px; line-height: 1.1; color: #0b2545;">
                      {{ Auth::user()->name }}
                    </span>
                  </a>

                  <ul class="dropdown-menu dropdown-menu-end bg-lightgrey p-0 rounded-0 border-0 shadow-sm mt-0" aria-labelledby="userProfileDropdown">
                    <li>
                      <a class="dropdown-item fw-bold black border-0 py-2" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-edit me-2"></i> Edit Profil
                      </a>
                    </li>
                    <li>
                      <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item fw-bold text-danger border-0 py-2 w-100 text-start">
                          <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                      </form>
                    </li>
                  </ul>
                </div>
              @endauth
          </div>
          <div id="slicknav-mobile"></div>
        </div>
      </div>
      <div id="search1" class="search-popup">
        <button type="button" class="close">×</button>
        <form action="{{ route('pages.search-result') }}" method="GET">
          <input type="search" name="keyword" placeholder="Cari program donasi...">
          <button type="submit" class="btn-primary rounded-0 border-0">
            <i class="fa fa-search text-white" aria-hidden="true"></i>
          </button>
        </form>
      </div>
    </div>


  </header>
  <!-- Header Section End -->