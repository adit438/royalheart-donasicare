@extends('landing.layouts.app')

@section('content')
<section class="page-header position-relative py-5 bg-light">
    <div class="container text-center py-4">
        <h1 class="fw-bold mb-2">Video Dokumenter & Kisah Inspiratif</h1>
        <p class="text-muted mb-0">Saksikan kisah nyata perjalanan kebaikan dan kepedulian DonasiCare.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/SJH3HIYKikQ?si=WyB8mJheFZaHovQc" title="Penyaluran Air Bersih untuk Wilayah Pelosok" allowfullscreen></iframe>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold">Penyaluran Air Bersih untuk Wilayah Pelosok</h4>
                        <p class="card-text text-muted">Dokumentasi tim relawan DonasiCare menyalurkan fasilitas sanitasi dan air bersih untuk warga desa.</p>
                        <a href="{{ route('donate') }}" class="btn btn-primary rounded-pill px-4">Bantu Program Ini</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/cLapCN0MPQM?si=UTDYwtYzEK-Hy4ki" title="Beasiswa Pendidikan Anak Bangsa" allowfullscreen></iframe>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold">Beasiswa Pendidikan Anak Bangsa</h4>
                        <p class="card-text text-muted">Kisah adik-adik penerima manfaat bantuan pendidikan yang kini bisa terus menggapai cita-citanya.</p>
                        <a href="{{ route('donate') }}" class="btn btn-primary rounded-pill px-4">Bantu Program Ini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
