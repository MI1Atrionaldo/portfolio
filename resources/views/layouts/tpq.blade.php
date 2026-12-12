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
                <!-- Dashboard Utama (Single Link) -->
                <a href="{{ route('tpq.dashboard') }}" class="portal-nav-link {{ request()->routeIs('tpq.dashboard') ? 'active' : '' }} mb-3">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard Utama</span>
                </a>

                @php
                    $isKesiswaanActive = (request()->routeIs('tpq.students*') && !request()->has('level')) || request()->routeIs('tpq.attendance*');
                    $studentCount = \App\Models\Student::count();
                @endphp
                <!-- Group 1: Kesiswaan & Presensi -->
                <div class="portal-nav-dropdown">
                    <button type="button" class="portal-nav-dropdown-toggle {{ $isKesiswaanActive ? 'has-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#dropdownKesiswaan" aria-expanded="{{ $isKesiswaanActive ? 'true' : 'false' }}">
                        <i class='bx bxs-user-detail nav-icon' style="color:#10b981;"></i>
                        <span class="flex-grow-1">Kesiswaan</span>
                        <span class="badge bg-emerald-subtle text-emerald rounded-pill px-2 me-1" style="font-size:0.7rem;background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);">{{ $studentCount }}</span>
                        <i class='bx bx-chevron-down dropdown-arrow'></i>
                    </button>
                    <div class="collapse {{ $isKesiswaanActive ? 'show' : '' }}" id="dropdownKesiswaan">
                        <div class="portal-nav-submenu">
                            <a href="{{ route('tpq.students') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.students') && !request('level') ? 'active' : '' }}">
                                <i class='bx bx-list-ul'></i>
                                <span>Data Siswa</span>
                            </a>
                            <a href="{{ route('tpq.students.create') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.students.create') ? 'active' : '' }}">
                                <i class='bx bx-user-plus'></i>
                                <span>Tambah Siswa</span>
                            </a>
                            <a href="{{ route('tpq.attendance.scanner') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.attendance*') ? 'active' : '' }}">
                                <i class='bx bx-scan'></i>
                                <span>Presensi QR Scan</span>
                            </a>
                            <a href="{{ route('tpq.students.all-cards') }}" class="portal-nav-sublink" target="_blank">
                                <i class='bx bx-id-card' style="color:#fbbf24;"></i>
                                <span>Cetak Kartu QR</span>
                                <i class='bx bx-link-external ms-auto text-muted' style="font-size:0.75rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $isProgramActive = request()->routeIs('tpq.students') && request()->has('level');
                @endphp
                <!-- Group 2: Program Belajar -->
                <div class="portal-nav-dropdown">
                    <button type="button" class="portal-nav-dropdown-toggle {{ $isProgramActive ? 'has-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#dropdownProgram" aria-expanded="{{ $isProgramActive ? 'true' : 'false' }}">
                        <i class='bx bx-book-bookmark nav-icon' style="color:#fbbf24;"></i>
                        <span class="flex-grow-1">Program Belajar</span>
                        <i class='bx bx-chevron-down dropdown-arrow'></i>
                    </button>
                    <div class="collapse {{ $isProgramActive ? 'show' : '' }}" id="dropdownProgram">
                        <div class="portal-nav-submenu">
                            <a href="{{ route('tpq.students', ['level' => 'Tahfidz']) }}" class="portal-nav-sublink {{ request('level') === 'Tahfidz' ? 'active' : '' }}">
                                <i class='bx bxs-medal' style="color:#fbbf24;"></i>
                                <span>Tahfidz Qur'an</span>
                            </a>
                            <a href="{{ route('tpq.students', ['level' => 'Tahsin']) }}" class="portal-nav-sublink {{ request('level') === 'Tahsin' ? 'active' : '' }}">
                                <i class='bx bx-microphone' style="color:#38bdf8;"></i>
                                <span>Tahsin Tartil</span>
                            </a>
                            <a href="{{ route('tpq.students', ['level' => 'TPA']) }}" class="portal-nav-sublink {{ request('level') === 'TPA' ? 'active' : '' }}">
                                <i class='bx bx-book-open' style="color:#34d399;"></i>
                                <span>Khusus Iqro'</span>
                            </a>
                            <a href="{{ route('tpq.students', ['level' => 'Quran']) }}" class="portal-nav-sublink {{ in_array(request('level'), ['Quran', 'Al-Qur\'an']) ? 'active' : '' }}">
                                <i class='bx bx-book-bookmark' style="color:#c084fc;"></i>
                                <span>Khusus Al-Qur'an</span>
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $isFinanceActive = request()->routeIs('tpq.spp*') || request()->routeIs('tpq.cash*');
                @endphp
                <!-- Group 3: Keuangan & Kas -->
                <div class="portal-nav-dropdown">
                    <button type="button" class="portal-nav-dropdown-toggle {{ $isFinanceActive ? 'has-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#dropdownFinance" aria-expanded="{{ $isFinanceActive ? 'true' : 'false' }}">
                        <i class='bx bx-wallet-alt nav-icon' style="color:#10b981;"></i>
                        <span class="flex-grow-1">Kas & Keuangan</span>
                        <span class="badge rounded-pill px-2 me-1" style="font-size:0.68rem;background:rgba(16,185,129,0.18);color:#34d399;border:1px solid rgba(16,185,129,0.3);">Kas</span>
                        <i class='bx bx-chevron-down dropdown-arrow'></i>
                    </button>
                    <div class="collapse {{ $isFinanceActive ? 'show' : '' }}" id="dropdownFinance">
                        <div class="portal-nav-submenu">
                            <a href="{{ route('tpq.spp.index') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.spp.index') ? 'active' : '' }}">
                                <i class='bx bx-money'></i>
                                <span>Kas SPP Santri</span>
                                <span class="badge rounded-pill px-1.5 ms-auto" style="font-size:0.65rem;background:rgba(16,185,129,0.2);color:#34d399;">15 Rb</span>
                            </a>
                            <a href="{{ route('tpq.spp.report') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.spp.report') ? 'active' : '' }}">
                                <i class='bx bx-file'></i>
                                <span>Laporan Rekap SPP</span>
                            </a>
                            <a href="{{ route('tpq.cash.index') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.cash.index') ? 'active' : '' }}">
                                <i class='bx bx-book-content'></i>
                                <span>Buku Kas Umum</span>
                            </a>
                            <a href="{{ route('tpq.cash.report') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.cash.report') ? 'active' : '' }}">
                                <i class='bx bx-line-chart'></i>
                                <span>Rekap Arus Kas</span>
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $isContentActive = request()->routeIs('tpq.materials*') || request()->routeIs('tpq.articles*');
                    $matCount = \App\Models\LearningMaterial::count();
                    $articleCount = \App\Models\Article::count();
                @endphp
                <!-- Group 4: Materi & Dokumentasi Cerita -->
                <div class="portal-nav-dropdown">
                    <button type="button" class="portal-nav-dropdown-toggle {{ $isContentActive ? 'has-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#dropdownContent" aria-expanded="{{ $isContentActive ? 'true' : 'false' }}">
                        <i class='bx bxs-graduation nav-icon' style="color:#a855f7;"></i>
                        <span class="flex-grow-1">Materi & Cerita</span>
                        <span class="badge rounded-pill px-2 me-1" style="font-size:0.68rem;background:rgba(168,85,247,0.18);color:#c084fc;border:1px solid rgba(168,85,247,0.3);">{{ $matCount + $articleCount }}</span>
                        <i class='bx bx-chevron-down dropdown-arrow'></i>
                    </button>
                    <div class="collapse {{ $isContentActive ? 'show' : '' }}" id="dropdownContent">
                        <div class="portal-nav-submenu">
                            <a href="{{ route('tpq.materials.index') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.materials.index') || request()->routeIs('tpq.materials.create') || request()->routeIs('tpq.materials.edit') || request()->routeIs('tpq.materials.quiz') ? 'active' : '' }}">
                                <i class='bx bx-book-reader'></i>
                                <span>Materi & Kuis Ceria</span>
                            </a>
                            <a href="{{ route('tpq.materials.orders') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.materials.orders*') ? 'active' : '' }}">
                                <i class='bx bxs-shopping-bag' style="color:#fbbf24;"></i>
                                <span>Pesanan Modul PDF</span>
                            </a>
                            <a href="{{ route('tpq.articles.index') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.articles.index') ? 'active' : '' }}">
                                <i class='bx bx-news'></i>
                                <span>Artikel & Cerita TPQ</span>
                            </a>
                            <a href="{{ route('tpq.articles.create') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.articles.create') ? 'active' : '' }}">
                                <i class='bx bx-edit-alt'></i>
                                <span>Tulis Cerita Baru</span>
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $isSettingActive = request()->routeIs('tpq.profile*');
                @endphp
                <!-- Group 5: Akses & Pengaturan -->
                <div class="portal-nav-dropdown">
                    <button type="button" class="portal-nav-dropdown-toggle {{ $isSettingActive ? 'has-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#dropdownSetting" aria-expanded="{{ $isSettingActive ? 'true' : 'false' }}">
                        <i class='bx bx-cog nav-icon' style="color:#38bdf8;"></i>
                        <span class="flex-grow-1">Akses & Akun</span>
                        <i class='bx bx-chevron-down dropdown-arrow'></i>
                    </button>
                    <div class="collapse {{ $isSettingActive ? 'show' : '' }}" id="dropdownSetting">
                        <div class="portal-nav-submenu">
                            <a href="{{ route('tpq.profile') }}" class="portal-nav-sublink {{ request()->routeIs('tpq.profile*') ? 'active' : '' }}">
                                <i class='bx bx-user-pin'></i>
                                <span>Profil & Sandi Admin</span>
                            </a>
                            <a href="{{ route('santri.portal') }}" class="portal-nav-sublink" target="_blank">
                                <i class='bx bx-book-reader' style="color:#10b981;"></i>
                                <span>Portal Nilai Santri</span>
                                <i class='bx bx-link-external ms-auto text-muted' style="font-size:0.75rem;"></i>
                            </a>
                            <a href="{{ route('home') }}" class="portal-nav-sublink" target="_blank">
                                <i class='bx bx-globe'></i>
                                <span>Web Publik Utama</span>
                                <i class='bx bx-link-external ms-auto text-muted' style="font-size:0.75rem;"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="portal-nav-sublink">
                                <i class='bx bx-envelope'></i>
                                <span>Kotak Pesan Publik</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar User Profile Footer -->
            <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;background:rgba(0,0,0,0.2);">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('tpq.profile') }}" class="text-decoration-none d-flex align-items-center gap-2 flex-grow-1 overflow-hidden" title="Kelola Profil & Sandi Admin">
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name ?? 'Admin' }}" style="width:38px;height:38px;border-radius:10px;object-fit:cover;border:2px solid #10b981;flex-shrink:0;background:#14243d;">
                        <div class="overflow-hidden flex-grow-1">
                            <p class="mb-0 text-white fw-semibold text-truncate" style="font-size:0.85rem;">{{ Auth::user()->name ?? 'Admin TPQ' }}</p>
                            <small class="text-emerald d-block text-truncate" style="font-size:0.7rem;"><i class='bx bxs-shield-check me-1'></i>Profil & Sandi</small>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 border-0 ms-1" title="Keluar / Logout">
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

                <div class="d-none d-md-flex align-items-center gap-2 overflow-hidden me-2" style="min-width: 0; max-width: 45%;">
                    <span class="text-white fw-bold text-truncate" style="font-size:0.95rem;">@yield('title', 'Dashboard')</span>
                    <span class="text-secondary opacity-50 d-none d-xl-inline">•</span>
                    <span class="text-secondary small text-truncate d-none d-xl-inline">Mushalla Al-Muttaqin</span>
                </div>

                <div class="ms-auto portal-topbar-actions">
                    <!-- Theme Toggle Switcher -->
                    <button type="button" class="portal-topbar-btn theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                        <i class='bx bx-sun theme-toggle-icon'></i>
                        <span class="d-none d-md-inline theme-toggle-text">Mode Terang</span>
                    </button>

                    <!-- Web Publik -->
                    <a href="{{ route('home') }}" class="portal-topbar-btn btn-tpq-outline d-none d-sm-inline-flex" target="_blank" title="Lihat Website Publik">
                        <i class='bx bx-globe'></i>
                        <span>Web Publik</span>
                    </a>

                    <!-- Santri Baru -->
                    <a href="{{ route('tpq.students.create') }}" class="portal-topbar-btn btn-tpq-primary" title="Tambah Santri Baru">
                        <i class='bx bx-plus-circle fs-6'></i>
                        <span class="d-none d-sm-inline">Santri Baru</span>
                    </a>

                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <button class="portal-topbar-btn btn-tpq-outline p-1 px-2.5 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name ?? 'Admin' }}" style="width:28px;height:28px;border-radius:8px;object-fit:cover;border:1.5px solid #10b981;flex-shrink:0;background:#14243d;">
                            <span class="d-none d-md-inline text-white small fw-semibold text-truncate" style="max-width:110px;">{{ Auth::user()->name ?? 'Admin TPQ' }}</span>
                            <i class='bx bx-chevron-down text-muted'></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="background:#0f1c30;border:1px solid var(--tpq-border);border-radius:14px;padding:0.5rem;min-width:220px;">
                            <li><h6 class="dropdown-header text-emerald" style="font-size:0.75rem;">Akun Pengurus Aktif</h6></li>
                            <li class="px-3 py-1">
                                <span class="d-block text-white fw-bold small text-truncate">{{ Auth::user()->name ?? 'Admin TPQ' }}</span>
                                <small class="text-secondary text-truncate d-block" style="font-size:0.75rem;">{{ Auth::user()->email ?? '' }}</small>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:var(--tpq-border);"></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2 {{ request()->routeIs('tpq.profile') ? 'active' : '' }}" href="{{ route('tpq.profile') }}"><i class='bx bx-user-circle me-2 text-info fs-5 align-middle'></i>Profil & Ganti Sandi</a></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('tpq.dashboard') }}"><i class='bx bx-home-alt me-2 text-emerald fs-5 align-middle'></i>Dashboard</a></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('tpq.students') }}"><i class='bx bx-user-check me-2 text-emerald fs-5 align-middle'></i>Data Santri</a></li>
                            <li><a class="dropdown-item text-white rounded-2 py-2" href="{{ route('home') }}"><i class='bx bx-world me-2 text-warning fs-5 align-middle'></i>Halaman Depan</a></li>
                            <li><hr class="dropdown-divider" style="border-color:var(--tpq-border);"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger rounded-2 py-2">
                                        <i class='bx bx-log-out-circle me-2 fs-5 align-middle'></i> Keluar (Logout)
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

                @if(isset($errors) && $errors->any())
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

    <!-- Modal Peringatan Sesi Habis Otomatis (30 Menit Tidak Ada Aktivitas) -->
    <div class="modal fade" id="idleTimeoutWarningModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content tpq-modal-content text-center p-4" style="background:#0f1c30;border:1px solid rgba(245,158,11,0.4);border-radius:20px;box-shadow:0 25px 60px rgba(0,0,0,0.95), 0 0 35px rgba(245,158,11,0.2);">
                <div class="mx-auto mb-3" style="width:68px;height:68px;border-radius:20px;background:rgba(245,158,11,0.2);display:flex;align-items:center;justify-content:center;color:#fbbf24;font-size:2.2rem;">
                    <i class='bx bx-time-five bx-tada'></i>
                </div>
                <h5 class="fw-bold text-white mb-2">Peringatan Keamanan Sesi</h5>
                <p class="text-secondary small mb-3">
                    Anda terdeteksi tidak mengetik atau melakukan aktivitas selama <strong>28 menit</strong>. Sesi Anda akan otomatis keluar (logout) dalam:
                </p>
                <div class="display-6 fw-bold text-warning mb-3" id="idleCountdownText" style="letter-spacing:1px;">02:00</div>
                <p class="text-secondary small mb-4" style="font-size:0.75rem;">
                    Klik tombol di bawah ini untuk tetap masuk dan melanjutkan pekerjaan Anda.
                </p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-tpq-gold py-2.5 fw-bold shadow" id="btnExtendSession">
                        <i class='bx bx-check-circle me-1'></i> Saya Masih Bekerja (Tetap Masuk)
                    </button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none mt-1">
                            Keluar Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Pemantau Aktivitas Pengguna (Inactivity 30 Menit Auto-Logout) -->
    <script>
        (function() {
            const IDLE_LIMIT_MS = 30 * 60 * 1000;      // 30 menit = 1.800.000 ms
            const WARNING_TIME_MS = 28 * 60 * 1000;    // Peringatan di menit ke-28 (sisa 2 menit)
            
            let lastActivityTime = Date.now();
            let warningModalInstance = null;
            let isWarningActive = false;
            let countdownInterval = null;

            function updateActivity() {
                if (!isWarningActive) {
                    lastActivityTime = Date.now();
                }
            }

            function showIdleWarning() {
                isWarningActive = true;
                const modalEl = document.getElementById('idleTimeoutWarningModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    if (!warningModalInstance) {
                        warningModalInstance = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
                    }
                    warningModalInstance.show();

                    const countdownEl = document.getElementById('idleCountdownText');
                    let remainingSeconds = Math.max(0, Math.floor((IDLE_LIMIT_MS - (Date.now() - lastActivityTime)) / 1000));

                    if (countdownInterval) clearInterval(countdownInterval);
                    countdownInterval = setInterval(function() {
                        remainingSeconds--;
                        if (countdownEl) {
                            const m = Math.floor(remainingSeconds / 60);
                            const s = remainingSeconds % 60;
                            countdownEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
                        }
                        if (remainingSeconds <= 0) {
                            clearInterval(countdownInterval);
                            triggerAutoLogout();
                        }
                    }, 1000);
                }
            }

            function dismissIdleWarning() {
                isWarningActive = false;
                lastActivityTime = Date.now();
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;
                }
                if (warningModalInstance) {
                    warningModalInstance.hide();
                }
            }

            function triggerAutoLogout() {
                window.location.href = "{{ route('login') }}?timeout=1";
            }

            // Dengarkan seluruh interaksi pengguna: ketik keyboard, klik mouse, pergerakan mouse, sentuhan layar, scroll
            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function(eventName) {
                window.addEventListener(eventName, updateActivity, { passive: true });
            });

            // Tombol "Saya Masih Bekerja"
            const extendBtn = document.getElementById('btnExtendSession');
            if (extendBtn) {
                extendBtn.addEventListener('click', function() {
                    dismissIdleWarning();
                    // Kirim sinyal keep-alive ke server
                    fetch("{{ route('tpq.dashboard') }}", { method: 'GET', credentials: 'same-origin' }).catch(function(){});
                });
            }

            // Cek setiap 10 detik apakah telah mencapai 28 atau 30 menit
            setInterval(function() {
                const elapsed = Date.now() - lastActivityTime;
                if (elapsed >= IDLE_LIMIT_MS) {
                    triggerAutoLogout();
                } else if (elapsed >= WARNING_TIME_MS && !isWarningActive) {
                    showIdleWarning();
                }
            }, 10000);
        })();
    </script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
