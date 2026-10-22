<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistem Informasi Manajemen Santri - TPQ Mushalla Al-Muttaqin">
    <title>@yield('title', 'Dashboard') • TPQ Mushalla Al-Muttaqin</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons & Core CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/tpq-design.css') }}" rel="stylesheet">
    
    <!-- Anti-flicker Theme Init -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('tpq_theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    
    @stack('styles')
</head>
<body>
    <div class="portal-layout">
        <!-- Mobile Sidebar Overlay Backdrop -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar Navigation -->
        <aside class="portal-sidebar" id="portalSidebar">
            <div class="portal-sidebar-header">
                <a href="{{ route('tpq.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="width:42px;height:42px;border-radius:12px;object-fit:cover;border:2px solid rgba(16,185,129,0.4);box-shadow:0 4px 15px rgba(0,0,0,0.3);">
                    <div>
                        <h6 class="mb-0 fw-bold text-white letter-spacing-wide">TPQ Al-Muttaqin</h6>
                        <small class="text-emerald d-block" style="font-size:0.7rem;font-weight:600;">MUSHALLA AL-MUTTAQIN</small>
                    </div>
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none ms-auto border-0 text-white" id="closeSidebarBtn" aria-label="Tutup Menu">
                    <i class='bx bx-x fs-4'></i>
                </button>
            </div>

            <div class="portal-nav">
                <div class="portal-nav-label">Menu Utama</div>
                
                <a href="{{ route('tpq.dashboard') }}" class="portal-nav-link {{ request()->routeIs('tpq.dashboard') ? 'active' : '' }}">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('tpq.students') }}" class="portal-nav-link {{ request()->routeIs('tpq.students*') && !request()->routeIs('tpq.students.create') ? 'active' : '' }}">
                    <i class='bx bxs-user-detail'></i>
                    <span class="flex-grow-1">Data Siswa</span>
                    @php
                        $badgeCount = \App\Models\Student::count();
                    @endphp
                    <span class="badge bg-emerald-subtle text-emerald rounded-pill px-2" style="font-size:0.72rem;background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);">{{ $badgeCount }}</span>
                </a>

                <a href="{{ route('tpq.students.create') }}" class="portal-nav-link {{ request()->routeIs('tpq.students.create') ? 'active' : '' }}">
                    <i class='bx bx-user-plus'></i>
                    <span>Tambah Siswa</span>
                </a>

                <a href="{{ route('tpq.attendance.scanner') }}" class="portal-nav-link {{ request()->routeIs('tpq.attendance*') ? 'active' : '' }}">
                    <i class="portal-nav-icon-wrap d-inline-flex align-items-center justify-content-center" style="color:#10b981;font-size:1.25rem;width:1.5rem;font-style:normal;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="1.25rem" height="1.25rem" fill="currentColor">
                            <path fill-rule="evenodd" d="M2 2h7v7H2V2zm1 1v5h5V3H3zm1 1h3v3H4V4zM15 2h7v7h-7V2zm1 1v5h5V3h-5zm1 1h3v3h-3V4zM2 15h7v7H2v-7zm1 1v5h5v-5H3zm1 1h3v3H4v-3zm9-13h2v4h-2V2zm-1 5h4v2h-4V7zm1 4h2v2h-2v-2zM2 11h4v2H2v-2zm5 0h2v2H7v-2zm8 0h3v2h-3v-2zm4 0h3v2h-3v-2zm-9 4h2v4h-2v-4zm3 0h2v2h-2v-2zm2 2h3v2h-3v-2zm-2 2h2v2h-2v-2zm4 0h3v2h-3v-2zm-2 2h2v2h-2v-2zm-5 0h2v2h-2v-2zm-3-2h2v2h-2v-2z"/>
                        </svg>
                    </i>
                    <span class="flex-grow-1">Presensi QR Santri</span>
                    <span class="badge bg-emerald-subtle text-emerald rounded-pill px-2" style="font-size:0.7rem;">Scan</span>
                </a>

                <a href="{{ route('tpq.students.all-cards') }}" class="portal-nav-link" target="_blank">
                    <i class='bx bx-id-card' style="color:#f59e0b;"></i>
                    <span>Cetak Kartu QR</span>
                </a>

                <a href="{{ route('tpq.materials.index') }}" class="portal-nav-link {{ request()->routeIs('tpq.materials*') ? 'active' : '' }}">
                    <i class='bx bxs-graduation' style="color:#a855f7;"></i>
                    <span class="flex-grow-1">Materi & Kuis</span>
                    @php
                        $matCount = \App\Models\LearningMaterial::count();
                    @endphp
                    <span class="badge rounded-pill px-2" style="font-size:0.72rem;background:rgba(168,85,247,0.18);color:#c084fc;border:1px solid rgba(168,85,247,0.3);">{{ $matCount }}</span>
                </a>

                <div class="portal-nav-label mt-2">Program Belajar</div>

                <a href="{{ route('tpq.students', ['level' => 'Tahfidz']) }}" class="portal-nav-link {{ request('level') === 'Tahfidz' ? 'active' : '' }}">
                    <i class='bx bx-book-bookmark' style="color:#fbbf24;"></i>
                    <span>Tahfidz Qur'an</span>
                </a>

                <a href="{{ route('tpq.students', ['level' => 'Tahsin']) }}" class="portal-nav-link {{ request('level') === 'Tahsin' ? 'active' : '' }}">
                    <i class='bx bx-microphone' style="color:#38bdf8;"></i>
                    <span>Tahsin Tartil</span>
                </a>

                <a href="{{ route('tpq.students', ['level' => 'TPA']) }}" class="portal-nav-link {{ request('level') === 'TPA' ? 'active' : '' }}">
                    <i class='bx bx-book-open' style="color:#34d399;"></i>
                    <span>TPA / Iqro'</span>
                </a>

                <div class="portal-nav-label mt-2">Akses & Integrasi</div>

                <a href="{{ route('santri.portal') }}" class="portal-nav-link" target="_blank">
                    <i class='bx bx-book-reader' style="color:#10b981;"></i>
                    <span>Lihat Portal Santri</span>
                    <i class='bx bx-link-external ms-auto text-muted' style="font-size:0.85rem;"></i>
                </a>

                <a href="{{ route('home') }}" class="portal-nav-link">
                    <i class='bx bx-globe'></i>
                    <span>Web Publik Utama</span>
                    <i class='bx bx-link-external ms-auto text-muted' style="font-size:0.85rem;"></i>
                </a>

                <a href="{{ route('contact') }}" class="portal-nav-link">
                    <i class='bx bx-envelope'></i>
                    <span>Kotak Pesan</span>
                </a>
            </div>

            <!-- Sidebar User Profile Footer -->
            <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;background:rgba(0,0,0,0.2);">
                <div class="d-flex align-items-center gap-2">
                    <div class="student-avatar" style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#059669,#10b981);font-size:0.85rem;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                    </div>
                    <div class="overflow-hidden flex-grow-1">
                        <p class="mb-0 text-white fw-semibold text-truncate" style="font-size:0.85rem;">{{ Auth::user()->name ?? 'Admin TPQ' }}</p>
                        <small class="text-secondary d-block text-truncate" style="font-size:0.7rem;">{{ Auth::user()->email ?? 'Pengurus TPQ' }}</small>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 border-0" title="Keluar / Logout">
                            <i class='bx bx-log-out fs-5'></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="portal-main">
            <!-- Topbar -->
            <header class="portal-topbar">
                <button type="button" class="btn btn-outline-secondary d-lg-none me-3 p-1 px-2 border-0 text-white" id="openSidebarBtn" aria-label="Buka Menu Navigasi">
                    <i class='bx bx-menu fs-3'></i>
                </button>

                <div class="d-none d-md-flex align-items-center gap-2">
                    <span class="text-white fw-bold">@yield('title', 'Dashboard')</span>
                    <span class="text-secondary">•</span>
                    <span class="text-secondary small">Sistem Informasi TPQ Mushalla Al-Muttaqin</span>
                </div>

                <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">
                    <!-- Theme Toggle Switcher -->
                    <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                        <i class='bx bx-sun theme-toggle-icon'></i>
                        <span class="d-none d-lg-inline theme-toggle-text">Mode Terang</span>
                    </button>

                    <a href="{{ route('home') }}" class="btn btn-sm btn-tpq-outline d-none d-sm-inline-flex" target="_blank">
                        <i class='bx bx-globe'></i>
                        <span>Web Publik</span>
                    </a>

                    <a href="{{ route('tpq.students.create') }}" class="btn btn-sm btn-tpq-primary">
                        <i class='bx bx-plus'></i>
                        <span class="d-none d-sm-inline">Santri Baru</span>
                    </a>

                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-tpq-outline p-1 px-2 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="student-avatar" style="width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#10b981,#059669);font-size:0.75rem;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                            </div>
                            <span class="d-none d-md-inline text-white small fw-semibold">{{ Auth::user()->name ?? 'Admin TPQ' }}</span>
                            <i class='bx bx-chevron-down text-muted'></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="background:#0f1c30;border:1px solid var(--tpq-border);border-radius:14px;padding:0.5rem;min-width:200px;">
                            <li><h6 class="dropdown-header text-emerald" style="font-size:0.75rem;">Akun Pengurus Aktif</h6></li>
                            <li class="px-3 py-1">
                                <span class="d-block text-white fw-bold small text-truncate">{{ Auth::user()->name ?? 'Admin TPQ' }}</span>
                                <small class="text-secondary text-truncate d-block" style="font-size:0.75rem;">{{ Auth::user()->email ?? '' }}</small>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:var(--tpq-border);"></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('tpq.dashboard') }}"><i class='bx bx-home-alt me-2 text-emerald'></i>Dashboard</a></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('tpq.students') }}"><i class='bx bx-user-check me-2 text-emerald'></i>Data Santri</a></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('home') }}"><i class='bx bx-world me-2 text-warning'></i>Halaman Depan</a></li>
                            <li><hr class="dropdown-divider" style="border-color:var(--tpq-border);"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger rounded-2 py-2">
                                        <i class='bx bx-log-out-circle me-2'></i> Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="portal-content">
                @if(session('success'))
                    <div class="tpq-alert-success mb-4 animate-fade-in" id="alertSuccess">
                        <i class='bx bxs-check-circle fs-4 text-emerald flex-shrink-0'></i>
                        <div class="flex-grow-1 fw-medium">{{ session('success') }}</div>
                        <button type="button" class="btn btn-sm text-emerald p-0 border-0" onclick="this.closest('#alertSuccess').remove()">
                            <i class='bx bx-x fs-4'></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="tpq-alert-danger mb-4 animate-fade-in">
                        <i class='bx bxs-error-circle fs-4 text-danger flex-shrink-0 mt-1'></i>
                        <div class="flex-grow-1">
                            <strong class="d-block mb-1">Mohon periksa kembali input data:</strong>
                            <ul class="mb-0 ps-3 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Portal Footer -->
            <footer class="p-3 px-4 border-top text-center text-md-start d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--tpq-border)!important;background:rgba(4,8,16,0.6);">
                <small class="text-secondary">© {{ date('Y') }} <strong>TPQ Mushalla Al-Muttaqin</strong>. Seluruh data santri aman & terorganisir.</small>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" class="text-secondary small hover-white">Beranda</a>
                    <a href="{{ route('about') }}" class="text-secondary small hover-white">Tentang</a>
                    <a href="{{ route('contact') }}" class="text-secondary small hover-white">Bantuan</a>
                </div>
            </footer>
        </div>
    </div>

    <!-- Custom Responsive Confirmation Modal -->
    <div class="tpq-modal-backdrop" id="deleteConfirmModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="tpq-modal-dialog">
            <div class="tpq-modal-icon-danger">
                <i class='bx bx-trash'></i>
            </div>
            <h5 class="text-white fw-bold mb-2" id="deleteModalTitle">Hapus Data Santri?</h5>
            <p class="text-secondary small mb-4 leading-relaxed" id="deleteModalMessage">
                Apakah Anda yakin ingin menghapus data santri ini? Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
            </p>
            <div class="d-flex justify-content-center gap-2 tpq-modal-actions">
                <button type="button" class="btn btn-tpq-outline px-4" id="cancelDeleteBtn">
                    <i class='bx bx-x'></i> Batal
                </button>
                <button type="button" class="btn btn-tpq-danger px-4" id="confirmDeleteBtn">
                    <i class='bx bx-trash'></i> Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile Sidebar Toggle
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const sidebar = document.getElementById('portalSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (overlay) overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);

            // Custom Delete Confirmation Modal Logic
            const modal = document.getElementById('deleteConfirmModal');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const modalMsg = document.getElementById('deleteModalMessage');
            let formToSubmit = null;

            function openDeleteModal(form, studentName) {
                formToSubmit = form;
                if (studentName) {
                    modalMsg.innerHTML = 'Apakah Anda yakin ingin menghapus data santri <strong class="text-white">"' + studentName + '"</strong>?<br><span class="text-danger-emphasis">Tindakan ini permanen dan tidak dapat dibatalkan.</span>';
                } else {
                    modalMsg.innerHTML = 'Apakah Anda yakin ingin menghapus data santri ini?<br><span class="text-danger-emphasis">Tindakan ini bersifat permanen dan tidak dapat dibatalkan.</span>';
                }
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeDeleteModal() {
                modal.classList.remove('show');
                document.body.style.overflow = '';
                formToSubmit = null;
                if (confirmBtn) {
                    confirmBtn.innerHTML = "<i class='bx bx-trash'></i> Ya, Hapus Data";
                    confirmBtn.disabled = false;
                }
            }

            document.querySelectorAll('.delete-confirm').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const studentName = form.getAttribute('data-student-name') 
                        || form.closest('tr')?.querySelector('a.fw-bold, span.fw-bold')?.innerText?.trim() 
                        || '';
                    openDeleteModal(form, studentName);
                });
            });

            if (cancelBtn) cancelBtn.addEventListener('click', closeDeleteModal);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) closeDeleteModal();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('show')) {
                    closeDeleteModal();
                }
            });

            if (confirmBtn) {
                confirmBtn.addEventListener('click', function () {
                    if (formToSubmit) {
                        confirmBtn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menghapus...";
                        confirmBtn.disabled = true;
                        formToSubmit.submit();
                    }
                });
            }

            // Auto-hide success alert
            const alertSuccess = document.getElementById('alertSuccess');
            if (alertSuccess) {
                setTimeout(function() {
                    alertSuccess.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    alertSuccess.style.opacity = '0';
                    alertSuccess.style.transform = 'translateY(-10px)';
                    setTimeout(function() { alertSuccess.remove(); }, 400);
                }, 4500);
            }
        });
    </script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
