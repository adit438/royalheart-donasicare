<!--start header-->
     <header class="top-header">
      <nav class="navbar navbar-expand justify-content-between">
          <div class="btn-toggle-menu">
            <span class="material-symbols-outlined">menu</span>
          </div>
          <div class="position-relative search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <input class="form-control form-control-sm rounded-5 px-5" disabled type="search" placeholder="Search">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
          </div>
            <ul class="navbar-nav top-right-menu gap-2">
              <li class="nav-item d-lg-none d-block" data-bs-toggle="modal" data-bs-target="#exampleModal">
                 <a class="nav-link" href="javascript:;"><span class="material-symbols-outlined">
                  search
                  </span></a>
              </li>
              <li class="nav-item dark-mode">
                <a class="nav-link dark-mode-icon" href="javascript:;"><span class="material-symbols-outlined">dark_mode</span></a>
              </li>
              <li class="nav-item dropdown dropdown-app">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown" href="javascript:;"><span class="material-symbols-outlined">
                  apps
                  </span></a>
                <div class="dropdown-menu dropdown-menu-end mt-lg-2 p-0">
                    <div class="app-container p-2 my-2">
                      <div class="row gx-0 gy-2 row-cols-3 justify-content-center p-2">
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/slack.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Slack</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/behance.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Behance</p>
                              </div>
                              </div>
                          </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                <img src="{{asset('admin/images/icons/google-drive.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Dribble</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/outlook.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Outlook</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/github.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">GitHub</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/stack-overflow.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Stack</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/figma.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Stack</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/twitter.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Twitter</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/google-calendar.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Calendar</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/spotify.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Spotify</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/google-photos.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Photos</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/pinterest.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Photos</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/linkedin.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">linkedin</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/dribble.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Dribble</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/youtube.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">YouTube</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/google.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">News</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/envato.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Envato</p>
                              </div>
                              </div>
                            </a>
                         </div>
                         <div class="col">
                          <a href="javascript:;">
                            <div class="app-box text-center">
                              <div class="app-icon">
                                  <img src="{{asset('admin/images/icons/safari.png')}}" width="30" alt="">
                              </div>
                              <div class="app-name">
                                  <p class="mb-0 mt-1">Safari</p>
                              </div>
                              </div>
                            </a>
                         </div>

                      </div><!--end row-->

                    </div>
                </div>
              </li>
              @php
                $notifDonations = \App\Models\Donation::with('campaign')->latest()->take(5)->get();
                $notifContacts = \App\Models\Contact::where('status', 'unread')->latest()->take(3)->get();
                $notifPendingDonations = \App\Models\Donation::where('status', 'pending')->count();
                $notifUnreadContacts = \App\Models\Contact::where('status', 'unread')->count();
                $notifTotalBadge = $notifPendingDonations + $notifUnreadContacts;
              @endphp
              <li class="nav-item dropdown dropdown-large">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="javascript:;" data-bs-toggle="dropdown">
                  <div class="position-relative">
                    @if($notifTotalBadge > 0)
                      <span class="notify-badge">{{ $notifTotalBadge }}</span>
                    @endif
                    <span class="material-symbols-outlined">
                      notifications_none
                      </span>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end mt-lg-2">
                  <a href="{{ route('admin.payments.verification') }}">
                    <div class="msg-header">
                      <p class="msg-header-title">Notifikasi</p>
                      <p class="msg-header-clear ms-auto">{{ $notifTotalBadge }} Perlu Perhatian</p>
                    </div>
                  </a>
                  <div class="header-notifications-list">
                    @foreach($notifDonations as $nd)
                      <a class="dropdown-item" href="{{ route('admin.payments.verification') }}">
                        <div class="d-flex align-items-center">
                          <div class="notify {{ $nd->status === 'verified' ? 'text-success' : ($nd->status === 'pending' ? 'text-warning' : 'text-danger') }} border">
                            <span class="material-symbols-outlined">
                              {{ $nd->status === 'verified' ? 'check_circle' : ($nd->status === 'pending' ? 'hourglass_top' : 'cancel') }}
                            </span>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="msg-name">
                              Donasi {{ $nd->status === 'verified' ? 'Lunas' : ($nd->status === 'pending' ? 'Pending' : 'Gagal') }}
                              <span class="msg-time float-end">{{ $nd->created_at->diffForHumans() }}</span>
                            </h6>
                            <p class="msg-info">{{ $nd->donor_name }} &bull; Rp {{ number_format((float) $nd->amount, 0, ',', '.') }}</p>
                          </div>
                        </div>
                      </a>
                    @endforeach

                    @foreach($notifContacts as $nc)
                      <a class="dropdown-item" href="{{ route('admin.contacts') }}">
                        <div class="d-flex align-items-center">
                          <div class="notify text-info border">
                            <span class="material-symbols-outlined">mail</span>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="msg-name">Pesan Baru <span class="msg-time float-end">{{ $nc->created_at->diffForHumans() }}</span></h6>
                            <p class="msg-info">{{ $nc->name }}: {{ \Illuminate\Support\Str::limit($nc->subject ?? $nc->message, 35) }}</p>
                          </div>
                        </div>
                      </a>
                    @endforeach

                    @if($notifDonations->isEmpty() && $notifContacts->isEmpty())
                      <div class="dropdown-item text-center py-4 text-secondary">
                        <p class="mb-0 small">Belum ada notifikasi terbaru.</p>
                      </div>
                    @endif
                  </div>
                  <a href="{{ route('admin.activities') }}">
                    <div class="text-center msg-footer">Lihat Semua Aktivitas</div>
                  </a>
                </div>
              </li>
             
               <li class="nav-item">
                 <a class="nav-link" data-bs-toggle="offcanvas" href="#ThemeCustomizer"><span class="material-symbols-outlined">
                  settings
                  </span></a>
               </li>
            </ul>
       </nav>
     </header>
     <!--end header-->

<!-- Search Modal -->
    <div class="modal" id="exampleModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header gap-2">
            <div class="position-relative popup-search w-100">
              <input id="adminGlobalSearchInput" class="form-control form-control-lg ps-5 border border-3 border-primary" type="search" placeholder="Cari kampanye, kode donasi, resi, atau nama donatur...">
              <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
            </div>
            <button type="button" class="btn-close d-xl-none" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="search-list">
                 <p class="mb-2 fw-semibold">Kampanye Donasi</p>
                 <div class="list-group mb-3" id="adminSearchCampaigns">
                    <div class="list-group-item text-secondary small">Ketik untuk mencari kampanye...</div>
                 </div>
                 <p class="mb-2 fw-semibold">Transaksi Donasi</p>
                 <div class="list-group" id="adminSearchDonations">
                    <div class="list-group-item text-secondary small">Ketik untuk mencari donasi...</div>
                 </div>
              </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('exampleModal');
        const inputEl = document.getElementById('adminGlobalSearchInput');
        const campaignsEl = document.getElementById('adminSearchCampaigns');
        const donationsEl = document.getElementById('adminSearchDonations');
        const searchEndpoint = @json(route('admin.search'));

        if (!modalEl || !inputEl || !campaignsEl || !donationsEl) return;

        let debounceTimer = null;

        function renderEmpty(container, text) {
          container.innerHTML = '';
          const div = document.createElement('div');
          div.className = 'list-group-item text-secondary small';
          div.textContent = text;
          container.appendChild(div);
        }

        function renderCampaigns(items) {
          if (!items || items.length === 0) {
            renderEmpty(campaignsEl, 'Tidak ada kampanye yang cocok.');
            return;
          }
          campaignsEl.innerHTML = '';
          items.forEach(function (item) {
            const a = document.createElement('a');
            a.href = item.url;
            a.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2';

            const left = document.createElement('div');
            const title = document.createElement('div');
            title.className = 'fw-semibold small';
            title.textContent = item.title;
            const sub = document.createElement('small');
            sub.className = 'text-secondary';
            sub.textContent = item.category + ' • Terkumpul ' + item.collected;
            left.appendChild(title);
            left.appendChild(sub);

            const icon = document.createElement('i');
            icon.className = 'bi bi-chevron-right text-secondary';

            a.appendChild(left);
            a.appendChild(icon);
            campaignsEl.appendChild(a);
          });
        }

        function renderDonations(items) {
          if (!items || items.length === 0) {
            renderEmpty(donationsEl, 'Tidak ada donasi yang cocok.');
            return;
          }
          donationsEl.innerHTML = '';
          items.forEach(function (item) {
            const a = document.createElement('a');
            a.href = item.url;
            a.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2';

            const left = document.createElement('div');
            const title = document.createElement('div');
            title.className = 'fw-semibold small';
            title.textContent = item.code + ' — ' + item.donor_name;
            const sub = document.createElement('small');
            sub.className = 'text-secondary';
            sub.textContent = item.amount;
            left.appendChild(title);
            left.appendChild(sub);

            const badge = document.createElement('span');
            badge.className = 'badge ' + (item.status === 'verified' ? 'bg-success' : (item.status === 'pending' ? 'bg-warning text-dark' : 'bg-danger'));
            badge.textContent = item.status === 'verified' ? 'Lunas' : (item.status === 'pending' ? 'Pending' : 'Gagal');

            a.appendChild(left);
            a.appendChild(badge);
            donationsEl.appendChild(a);
          });
        }

        function fetchResults(query) {
          fetch(searchEndpoint + '?q=' + encodeURIComponent(query), {
            headers: { 'Accept': 'application/json' }
          })
            .then(function (res) { return res.json(); })
            .then(function (data) {
              renderCampaigns(data.campaigns);
              renderDonations(data.donations);
            })
            .catch(function () {});
        }

        modalEl.addEventListener('shown.bs.modal', function () {
          inputEl.focus();
          fetchResults(inputEl.value.trim());
        });

        inputEl.addEventListener('input', function () {
          clearTimeout(debounceTimer);
          const q = inputEl.value.trim();
          debounceTimer = setTimeout(function () {
            fetchResults(q);
          }, 250);
        });
      });
    </script>


    