<aside class="sidebar-wrapper">
    <div class="sidebar-header">
        <div class="logo-icon">
            <img src="{{ asset('admin/images/logo-icon.png') }}" class="logo-img" alt="DonasiCare">
        </div>
        <div class="logo-name flex-grow-1">
            <h5 class="mb-0 text-primary fw-bold">DonasiCare</h5>
        </div>
        <div class="sidebar-close">
            <span class="material-symbols-outlined">close</span>
        </div>
    </div>
    <div class="sidebar-nav" data-simplebar="true">
        <ul class="metismenu" id="menu">
            <li class="menu-label">MAIN MENU</li>
            <li class="{{ request()->routeIs('dashboard', 'admin.dashboard') ? 'mm-active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">dashboard</span></div>
                    <div class="menu-title">Dashboard</div>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.donations*', 'admin.donors', 'admin.transactions') ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><span class="material-symbols-outlined">volunteer_activism</span></div>
                    <div class="menu-title">Manajemen Donasi</div>
                </a>
                <ul>
                    <li class="{{ request()->routeIs('admin.donations*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.donations') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Data Donasi
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.donors') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.donors') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Data Donatur
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.transactions') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.transactions') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Riwayat Transaksi
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{ request()->routeIs('admin.campaigns*', 'admin.categories*') ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><span class="material-symbols-outlined">campaign</span></div>
                    <div class="menu-title">Kampanye Donasi</div>
                </a>
                <ul>
                    <li class="{{ request()->routeIs('admin.campaigns') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.campaigns') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Daftar Kampanye
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.campaigns.create') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.campaigns.create') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Tambah Kampanye
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.categories*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.categories') }}">
                            <span class="material-symbols-outlined">arrow_right</span>Kategori Donasi
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{ request()->routeIs('admin.payments.verification*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.payments.verification') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">verified</span></div>
                    <div class="menu-title">Verifikasi Pembayaran</div>
                    @php
                        $pendingCount = \App\Models\Donation::where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="badge rounded-pill bg-danger ms-auto">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.events*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.events') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">event</span></div>
                    <div class="menu-title">Kegiatan Sosial</div>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.contacts*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.contacts') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">mail</span></div>
                    <div class="menu-title">Kotak Pesan</div>
                    @php
                        $unreadMsg = \App\Models\Contact::where('status', 'unread')->count();
                    @endphp
                    @if($unreadMsg > 0)
                        <span class="badge rounded-pill bg-warning text-dark ms-auto">{{ $unreadMsg }}</span>
                    @endif
                </a>
            </li>

            <li class="menu-label">ANALITIK & LAPORAN</li>
            <li class="{{ request()->routeIs('admin.reports*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.reports') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">assessment</span></div>
                    <div class="menu-title">Laporan & Statistik</div>
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.ai-analytics*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.ai-analytics') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">psychology</span></div>
                    <div class="menu-title">Analisis AI</div>
                    <span class="badge rounded-pill bg-primary ms-auto">Smart</span>
                </a>
            </li>

            <li class="menu-label">ADMIN & SISTEM</li>
            <li class="{{ request()->routeIs('admin.activities*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.activities') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">history</span></div>
                    <div class="menu-title">Aktivitas Admin</div>
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.users*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.users') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">manage_accounts</span></div>
                    <div class="menu-title">Manajemen Admin</div>
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.settings*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.settings') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">settings</span></div>
                    <div class="menu-title">Pengaturan Website</div>
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.help*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.help') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">help</span></div>
                    <div class="menu-title">Bantuan</div>
                </a>
            </li>

            <li class="menu-label">TAUTAN PUBLIK</li>
            <li>
                <a href="{{ route('home') }}" target="_blank">
                    <div class="parent-icon"><span class="material-symbols-outlined">public</span></div>
                    <div class="menu-title">Lihat Website</div>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidebar-bottom dropdown dropup-center dropup">
        <div class="dropdown-toggle d-flex align-items-center px-3 gap-3 w-100 h-100" data-bs-toggle="dropdown">
            <div class="user-img">
                <img src="{{ asset('admin/images/avatars/01.png') }}" alt="Admin">
            </div>
            <div class="user-info">
                <h5 class="mb-0 user-name">Super Admin</h5>
                <p class="mb-0 user-designation">Administrator DonasiCare</p>
            </div>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('admin.settings') }}">
                    <span class="material-symbols-outlined me-2">tune</span>
                    <span>Pengaturan</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined me-2">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <div class="dropdown-divider mb-0"></div>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('home') }}">
                    <span class="material-symbols-outlined me-2">logout</span>
                    <span>Kembali ke Website</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
