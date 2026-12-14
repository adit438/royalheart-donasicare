@extends('admin.layouts.app')

@section('content')
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-xl-4 row-cols-xxl-4">
    <div class="col">
        <div class="card radius-10 border-0 border-start border-primary border-4 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary fw-semibold">Total Donasi Terkumpul</p>
                        <h4 class="mb-0 text-primary fw-bold">Rp {{ number_format($totalDonation, 0, ',', '.') }}</h4>
                    </div>
                    <div class="ms-auto widget-icon bg-primary text-white">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3 text-success font-13">
                    <i class="bi bi-arrow-up-right me-1"></i>
                    <span>Tersalurkan ke program kebaikan</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-success border-4 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary fw-semibold">Jumlah Donatur</p>
                        <h4 class="mb-0 text-success fw-bold">{{ number_format($totalDonors, 0, ',', '.') }}</h4>
                    </div>
                    <div class="ms-auto widget-icon bg-success text-white">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3 text-secondary font-13">
                    <i class="bi bi-heart-fill text-danger me-1"></i>
                    <span>Orang baik bergabung</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-info border-4 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary fw-semibold">Kampanye Aktif</p>
                        <h4 class="mb-0 text-info fw-bold">{{ $activeCampaigns }}</h4>
                    </div>
                    <div class="ms-auto widget-icon bg-info text-white">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3 text-secondary font-13">
                    <i class="bi bi-broadcast text-info me-1"></i>
                    <span>Siap menerima donasi</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-warning border-4 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary fw-semibold">Transaksi Berhasil</p>
                        <h4 class="mb-0 text-warning fw-bold">{{ $successTransactions }}</h4>
                    </div>
                    <div class="ms-auto widget-icon bg-warning text-white">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3 font-13">
                    @if($pendingTransactions > 0)
                        <span class="badge bg-warning text-dark rounded-pill">{{ $pendingTransactions }} Menunggu Pembayaran Midtrans</span>
                    @else
                        <span class="text-success"><i class="bi bi-check-all me-1"></i>Semua transaksi Midtrans lunas</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 d-flex">
        <div class="card radius-10 w-100 shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h6 class="mb-1 fw-bold">Tren Pertumbuhan Donasi ({{ date('Y') }})</h6>
                        <p class="mb-0 text-secondary font-13">Grafik akumulasi donasi terverifikasi per bulan</p>
                    </div>
                    <a href="{{ route('admin.donations') }}" class="btn btn-outline-primary btn-sm rounded-5">Lihat Semua</a>
                </div>
                <div id="chart-donasi-tren" style="min-height: 320px;"></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4 d-flex">
        <div class="card radius-10 w-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="mb-3 fw-bold">Kategori Donasi</h6>
                <div class="d-flex flex-column gap-3">
                    @foreach($categoryStats as $cat)
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fw-semibold font-13"><i class="bi {{ $cat->icon ?? 'bi-tag' }} text-primary me-2"></i>{{ $cat->name }}</span>
                                <span class="font-13 text-secondary">{{ $cat->campaigns_count }} Kampanye</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                @php
                                    $catPercent = $totalDonation > 0 ? min(100, round(($cat->campaigns_sum_collected_amount / $totalDonation) * 100)) : 0;
                                @endphp
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $catPercent }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1 font-12 text-muted">
                                <span>Terkumpul</span>
                                <span class="fw-bold text-dark">Rp {{ number_format($cat->campaigns_sum_collected_amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 d-flex">
        <div class="card radius-10 w-100 shadow-sm border-0">
            <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between py-3">
                <h6 class="mb-0 fw-bold">Aktivitas Donasi Terbaru</h6>
                <a href="{{ route('admin.donations') }}" class="btn btn-sm btn-light rounded-5">Lihat Semua</a>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Donatur</th>
                                <th>Kampanye</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDonations as $donation)
                                <tr>
                                    <td><span class="badge bg-light text-dark fw-bold border">{{ $donation->donation_code }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ms-2">
                                                <h6 class="mb-0 font-14">{{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : $donation->donor_name }}</h6>
                                                <span class="text-secondary font-12">{{ $donation->payment_method }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 180px;">
                                            {{ $donation->campaign->title ?? 'Donasi Umum' }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-primary">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($donation->status === 'verified')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Berhasil</span>
                                        @elseif($donation->status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">Pending</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="font-12 text-secondary">{{ $donation->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary">Belum ada aktivitas donasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 d-flex">
        <div class="card radius-10 w-100 shadow-sm border-0">
            <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between py-3">
                <h6 class="mb-0 fw-bold">Kampanye Terbaik</h6>
                <a href="{{ route('admin.campaigns') }}" class="btn btn-sm btn-light rounded-5">Semua</a>
            </div>
            <div class="card-body pt-0">
                <div class="d-flex flex-column gap-3">
                    @forelse($topCampaigns as $c)
                        <div class="border-bottom pb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <h6 class="mb-0 font-14 text-truncate" style="max-width: 200px;">
                                    <a href="{{ route('admin.campaigns.edit', $c->id) }}" class="text-dark">{{ $c->title }}</a>
                                </h6>
                                <span class="badge bg-primary-subtle text-primary">{{ $c->progress_percentage }}%</span>
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $c->progress_percentage }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 font-12">
                                <span class="text-secondary">Terkumpul: <strong class="text-dark">Rp {{ number_format($c->collected_amount, 0, ',', '.') }}</strong></span>
                                <span class="text-secondary">Target: Rp {{ number_format($c->target_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-4 text-secondary">Belum ada kampanye.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card radius-10 shadow-sm border-0">
            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Aktivitas Admin Terbaru</h6>
                <a href="{{ route('admin.activities') }}" class="btn btn-sm btn-light rounded-5">Lihat Log Aktivitas</a>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Admin</th>
                                <th>Aksi</th>
                                <th>Modul</th>
                                <th>Keterangan</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities as $act)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-light rounded-circle text-primary me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <span class="fw-semibold font-13">{{ $act->user->name ?? 'System' }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary text-white">{{ $act->action }}</span></td>
                                    <td><span class="text-secondary font-13">{{ $act->module }}</span></td>
                                    <td class="font-13 text-secondary">{{ $act->description }}</td>
                                    <td class="font-12 text-muted">{{ $act->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-secondary">Belum ada catatan aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var options = {
            series: [{
                name: 'Total Donasi (Rp)',
                data: {!! json_encode($chartAmounts) !!}
            }],
            chart: {
                height: 310,
                type: 'area',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: 3,
                colors: ['#0d6efd']
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.05,
                    stops: [20, 100]
                }
            },
            colors: ['#0d6efd'],
            xaxis: {
                categories: {!! json_encode($chartMonths) !!},
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart-donasi-tren"), options);
        chart.render();
    });
</script>
@endpush
