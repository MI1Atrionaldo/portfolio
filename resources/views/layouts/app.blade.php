<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Taman Pendidikan Al-Qur'an (TPQ) Mushalla Al-Muttaqin - Lembaga pembinaan Al-Qur'an dengan metode Tartil, bimbingan Tahfidz, dan pembentukan akhlak karimah santri.">
    <title>@yield('title', 'TPQ Mushalla Al-Muttaqin') • Taman Pendidikan Al-Qur'an</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Core & Custom Design -->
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

    @stack('styles')
</head>
<body>
    <!-- Top Announcement Bar -->
    <div class="py-2 px-3 border-bottom d-none d-sm-block text-center small" style="background:#040810;border-color:var(--tpq-border)!important;">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <span class="text-secondary">
                <i class='bx bx-map-pin text-emerald me-1'></i> Jl. Sisingamangaraja IV No 2 Kel.Simpang Haru  Kec.Padang Timur Kota Padang • Membuka Pendaftaran Santri Baru Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}
            </span>
            <div class="d-flex align-items-center gap-3">
                <a href="https://wa.me/6281234567890" target="_blank" class="text-emerald text-decoration-none">
                    <i class='bx bxl-whatsapp me-1'></i> Hubungi via WA
                </a>
                <span class="text-secondary">|</span>
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('tpq.dashboard') }}" class="text-warning text-decoration-none fw-semibold">
                            <i class='bx bx-shield-quarter me-1'></i> {{ Auth::user()->name }} (Admin)
                        </a>
                    @else
                        <a href="{{ route('santri.portal') }}" class="text-emerald text-decoration-none fw-semibold">
                            <i class='bx bx-user-check me-1'></i> {{ Auth::user()->name }} (Santri)
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="text-warning text-decoration-none fw-semibold">
                        <i class='bx bx-user-plus me-1'></i> Daftar Jadi Santri
                    </a>
                    <span class="text-secondary">|</span>
                    <a href="{{ route('login') }}" class="text-emerald text-decoration-none fw-semibold">
                        <i class='bx bx-log-in-circle me-1'></i> Masuk / Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Public Navbar -->
    <nav class="navbar navbar-expand-lg tpq-navbar-public py-3">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="width:44px;height:44px;border-radius:12px;object-fit:cover;border:2px solid rgba(16,185,129,0.4);box-shadow:0 4px 15px rgba(0,0,0,0.3);">
                <div>
                    <span class="d-block fw-bold text-white fs-5 lh-1 letter-spacing-wide">TPQ Mushalla Al-Muttaqin</span>
                    <span class="brand-badge" style="font-size:0.65rem;">Padang Timur</span>
                </div>
            </a>

            <!-- Mobile Toggle Hamburger -->
            <button class="navbar-toggler border-0 text-white p-2" type="button" data-bs-toggle="collapse" data-bs-target="#tpqNavCollapse" aria-controls="tpqNavCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <i class='bx bx-menu fs-1 text-emerald'></i>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse mt-3 mt-lg-0" id="tpqNavCollapse">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home*') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class='bx bx-home-alt d-lg-none me-1'></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class='bx bx-info-circle d-lg-none me-1'></i> Tentang TPQ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}" href="{{ route('projects') }}">
                            <i class='bx bx-book-bookmark d-lg-none me-1'></i> Program Belajar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class='bx bx-envelope d-lg-none me-1'></i> Kontak & Lokasi
                        </a>
                    </li>
                    @auth
                        @if(!Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('santri.belajar*') ? 'active' : '' }}" href="{{ route('santri.belajar') }}">
                                    <i class='bx bxs-star text-warning me-1'></i> Belajar & Kuis ⭐
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Right Action Buttons -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    <!-- Theme Toggle Switcher (Terang / Gelap) -->
                    <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                        <i class='bx bx-sun theme-toggle-icon'></i>
                        <span class="d-none d-xl-inline theme-toggle-text">Mode Terang</span>
                    </button>

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('tpq.dashboard') }}" class="btn btn-sm btn-tpq-primary">
                                <i class='bx bxs-dashboard'></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('santri.belajar') }}" class="btn btn-sm btn-tpq-gold d-inline-flex align-items-center gap-1">
                                <i class='bx bxs-book-reader'></i> Ruang Belajar ⭐
                            </a>
                            <a href="{{ route('santri.card') }}" target="_blank" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                                <i class='icon-qr'></i> Kartu QR
                            </a>
                            <a href="{{ route('santri.portal') }}" class="btn btn-sm btn-tpq-outline">
                                <i class='bx bx-id-card'></i> Rapor
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-tpq-outline text-danger" title="Keluar / Logout">
                                <i class='bx bx-log-out'></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-sm btn-tpq-gold">
                            <i class='bx bx-user-plus'></i> Daftar Jadi Santri
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-tpq-primary">
                            <i class='bx bx-log-in-circle'></i> Masuk / Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Slot -->
    <main>
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="tpq-footer">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-12 col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="width:48px;height:48px;border-radius:12px;object-fit:cover;border:2px solid rgba(16,185,129,0.3);">
                        <div>
                            <h5 class="text-white fw-bold mb-0">TPQ Mushalla Al-Muttaqin</h5>
                            <small class="text-emerald" style="font-weight:600;">Taman Pendidikan Al-Qur'an</small>
                        </div>
                    </div>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Lembaga pendidikan Islam non-formal yang berdedikasi membimbing putra-putri kaum muslimin agar mahir membaca Al-Qur'an dengan tartil, hafal surat-surat pilihan, dan berakhlak mulia sesuai tuntunan Rasulullah ﷺ.
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-tpq-outline p-2 px-3 text-emerald">
                            <i class='bx bxl-whatsapp fs-5'></i> WhatsApp Resmi
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-tpq-outline p-2 px-3 text-warning">
                            <i class='bx bx-lock-alt fs-5'></i> Masuk Portal TPQ
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Program Unggulan</h6>
                    <ul class="list-unstyled small space-y-2">
                        <li class="mb-2"><a href="{{ route('projects') }}" class="text-secondary hover-white">• TPA / Iqro' Dasar</a></li>
                        <li class="mb-2"><a href="{{ route('projects') }}" class="text-secondary hover-white">• Tahsin Tilawah Tartil</a></li>
                        <li class="mb-2"><a href="{{ route('projects') }}" class="text-secondary hover-white">• Tahfidz Juz 'Amma</a></li>
                        <li class="mb-2"><a href="{{ route('projects') }}" class="text-secondary hover-white">• Praktik Ibadah & Doa</a></li>
                        <li><a href="{{ route('projects') }}" class="text-secondary hover-white">• Pembentukan Karakter</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small space-y-2">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-secondary hover-white">• Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-secondary hover-white">• Profil & Visi Misi</a></li>
                        <li class="mb-2"><a href="{{ route('tpq.students') }}" class="text-secondary hover-white">• Daftar Siswa Terdata</a></li>
                        <li class="mb-2"><a href="{{ route('tpq.students.create') }}" class="text-secondary hover-white">• Formulir Pendaftaran</a></li>
                        <li><a href="{{ route('contact') }}" class="text-secondary hover-white">• Kontak Sekretariat</a></li>
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Sekretariat TPQ</h6>
                    <div class="small text-secondary space-y-2">
                        <p class="mb-2"><i class='bx bx-map text-emerald me-2'></i> Jl. Sisingamangaraja IV No 2 Kel.Simpang Haru  Kec.Padang Timur Kota Padang</p>
                        <p class="mb-2"><i class='bx bx-phone text-emerald me-2'></i> (021) 8899-7766 / 0812-3456-7890</p>
                        <p class="mb-3"><i class='bx bx-time-five text-emerald me-2'></i> Senin - Kamis: 15.30 - 17.30 WIB<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sabtu: 08.00 - 11.00 WIB</p>
                    </div>
                </div>
            </div>

            <div class="tpq-footer-bottom d-flex flex-wrap align-items-center justify-content-between gap-3 text-secondary small">
                <div>
                    © {{ date('Y') }} <strong>TPQ Mushalla Al-Muttaqin</strong>. Semua Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-emerald"><i class='bx bx-check-circle me-1'></i>TPQ Mushalla Al-Muttaqin</span>
                    <span>•</span>
                    <a href="{{ route('tpq.dashboard') }}" class="text-secondary hover-white">Akses Portal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS & Theme Switcher -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
