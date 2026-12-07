  <!-- Footer Starts -->
  <footer class="section-padding position-relative pb-0">
    <div class="overlay"></div>
    <div class="container position-relative">
      <div class="footer-inner white text-center text-lg-start">
        <div class="footer-top pb-6 border-bottom border-1 border-light20">
          <div class="row gx-md-5 gy-5">
            <div class="col-lg-3">
              <div class="footer-info">
                <div class="footer-logo mb-3">
                  <a href="{{ route('home') }}" class="text-decoration-none">
                    <span class="fs-2 fw-bold text-white">Donasi<span style="color: #ff5722;">Care</span></span>
                  </a>
                </div>
                <div class="footer-info-inner"> 
                  <p class="mb-4">DonasiCare adalah platform donasi dan aksi sosial terpercaya yang menghubungkan para dermawan dengan masyarakat yang membutuhkan di seluruh Indonesia.</p>
                  <ul class="d-flex social-links list-unstyled gap-2 justify-content-center justify-content-lg-start">
                    <li><a href="#"><i class="fab fa-facebook text-center text-white rounded-circle bg-facebook"></i></a></li>
                    <li><a href="#"><i class="fab fa-twitter text-center text-white rounded-circle bg-twitter"></i></a></li>
                    <li><a href="#"><i class="fab fa-youtube text-center text-white rounded-circle bg-youtube"></i></a></li>
                    <li><a href="#"><i class="fab fa-instagram text-center text-white rounded-circle bg-instagram"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-6">
              <div class="footer-links">
                <h4 class="white mb-4">Tautan Cepat</h4>
                <ul class="list-unstyled">
                  <li class="mb-3"><a href="{{ route('causes.index') }}">Program Donasi</a></li>
                  <li class="mb-3"><a href="{{ route('about') }}">Tentang Kami</a></li>
                  <li class="mb-3"><a href="{{ route('events.index') }}">Kegiatan Sosial</a></li>
                  <li class="mb-3"><a href="{{ route('contact') }}">Kontak Kami</a></li>
                  <li><a href="{{ route('donate') }}">Donasi Sekarang</a></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="footer-contact">
                <h4 class="white mb-4">Hubungi Kami</h4>
                <ul class="list-unstyled">
                  <li class="mb-3"><i class="fas fa-map-marker-alt me-2 primary"></i>Jl. Kebaikan No. 88, Jakarta Selatan, Indonesia</li>
                  <li class="mb-3"><i class="far fa-envelope me-2 primary"></i>info@donasicare.org</li>
                  <li><i class="fas fa-phone me-2 primary"></i>+62 812-3456-7890</li>
                </ul>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="footer-newsletter">
                <h4 class="white mb-4">Buletin Mingguan</h4>
                <form action="#" method="POST">
                  @csrf
                  <input type="text" placeholder="Nama Anda" class="mb-3 w-100 p-2" required>
                  <input type="email" placeholder="Email Anda" class="mb-3 w-100 p-2" required>
                  <button type="submit" class="btn-primary w-100 border-0 py-2">Berlangganan</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <div class="footer-copyright py-3">
          <p class="mb-0 text-center">© {{ date('Y') }} DonasiCare. Seluruh hak cipta dilindungi undang-undang.</p>
        </div>
      </div>
    </div>
  </footer>
  <!-- Footer Ends -->
