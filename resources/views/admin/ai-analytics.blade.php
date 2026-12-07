@extends('admin.layouts.app')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Analisis AI</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">DonasiCare AI Smart Insights</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card bg-primary text-white radius-10 mb-4 shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="badge bg-white text-primary mb-2 font-12 fw-bold"><i class="bi bi-stars me-1"></i>AI Engine Active</span>
                <h4 class="mb-1 fw-bold text-white">Analisis Kecerdasan DonasiCare</h4>
                <p class="mb-0 text-white-50 font-14">Prediksi tren penggalangan dana, rekomendasi optimasi kampanye, dan perilaku donatur berbasis data.</p>
            </div>
            <div class="d-none d-md-block">
                <i class="bi bi-cpu text-white-50" style="font-size: 70px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <div class="col">
        <div class="card radius-10 border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-graph-up-arrow font-20"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Skor Momentum Kampanye</h6>
                        <span class="text-secondary font-12">Tingkat keberhasilan pendanaan</span>
                    </div>
                </div>
                <h3 class="fw-bold text-success mb-1">87.4%</h3>
                <p class="font-13 text-secondary mb-0">Rata-rata kampanye aktif diproyeksikan mencapai target sebelum batas waktu berakhir.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card radius-10 border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-clock-history font-20"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Waktu Terbaik Publikasi</h6>
                        <span class="text-secondary font-12">Peak engagement donatur</span>
                    </div>
                </div>
                <h3 class="fw-bold text-info mb-1">11:00 - 13:30</h3>
                <p class="font-13 text-secondary mb-0">Waktu konversi donasi tertinggi terpantau pada jam istirahat siang hari Jumat dan akhir pekan.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card radius-10 border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                        <i class="bi bi-arrow-repeat font-20"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Retensi Donatur Berulang</h6>
                        <span class="text-secondary font-12">Loyalitas donatur kebaikan</span>
                    </div>
                </div>
                <h3 class="fw-bold text-warning mb-1">42.8%</h3>
                <p class="font-13 text-secondary mb-0">Donatur cenderung kembali berdonasi setelah menerima update penyaluran dana transparan.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card radius-10 shadow-sm border-0 mb-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Rekomendasi Cerdas AI untuk Admin</h6>
            </div>
            <div class="card-body pt-0">
                <div class="d-flex flex-column gap-3">
                    <div class="p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center mb-1">
                            <span class="badge bg-primary me-2">Prioritas Tinggi</span>
                            <h6 class="mb-0 font-14 fw-bold">Tingkatkan Publikasi Kampanye Air Bersih</h6>
                        </div>
                        <p class="font-13 text-secondary mb-0">Kategori Air Bersih mencatat tingkat penyelesaian tercepat per nominal. Promosikan kampanye terkait di media sosial untuk memaksimalkan capaian.</p>
                    </div>

                    <div class="p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center mb-1">
                            <span class="badge bg-success me-2">Efisiensi Transaksi</span>
                            <h6 class="mb-0 font-14 fw-bold">Adopsi Metode Pembayaran Instan (QRIS & VA)</h6>
                        </div>
                        <p class="font-13 text-secondary mb-0">Donasi dengan verifikasi otomatis mengurangi waktu tunggu donatur hingga 90% dan menurunkan tingkat pembatalan transfer.</p>
                    </div>

                    <div class="p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center mb-1">
                            <span class="badge bg-info text-dark me-2">Engagement</span>
                            <h6 class="mb-0 font-14 fw-bold">Kirimkan Laporan Penyaluran ke Donatur Dek Alif</h6>
                        </div>
                        <p class="font-13 text-secondary mb-0">Kampanye operasi telah mencapai 100%. Dokumentasi foto penyaluran dana akan meningkatkan kepuasan dan loyalitas para donatur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card radius-10 shadow-sm border-0 mb-4">
            <div class="card-header bg-transparent border-0 py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Kategori Paling Diminati Donatur</h6>
            </div>
            <div class="card-body pt-0">
                <div class="d-flex flex-column gap-3">
                    @foreach($topCategories as $tc)
                        <div>
                            <div class="d-flex justify-content-between font-13 mb-1">
                                <span class="fw-bold">{{ $tc->name }}</span>
                                <span class="text-success fw-bold">Rp {{ number_format($tc->campaigns_sum_collected_amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                @php
                                    $p = $totalDonation > 0 ? min(100, round(($tc->campaigns_sum_collected_amount / $totalDonation) * 100)) : 0;
                                @endphp
                                <div class="progress-bar bg-primary" style="width: {{ $p }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
