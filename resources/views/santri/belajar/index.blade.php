<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Ruang Belajar Ceria & Kuis Santri - TPQ Mushalla Al-Muttaqin">
    <title>Ruang Belajar Ceria & Kuis Santri • TPQ Mushalla Al-Muttaqin</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fredoka:wght@500;600;700&display=swap" rel="stylesheet">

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

    <style>
        .kid-font {
            font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif;
        }
        .kid-hero-banner {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.6) 0%, rgba(30, 27, 75, 0.85) 50%, rgba(15, 23, 42, 0.95) 100%);
            border: 2px solid var(--tpq-border-emerald);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }
        .star-badge-glow {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.4);
            border: 2px solid #fef08a;
            border-radius: 20px;
            padding: 0.6rem 1.4rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .kid-card {
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 20px;
            overflow: hidden;
        }
        .kid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5), 0 0 20px rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.5) !important;
        }
        .category-pill {
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border: 1px solid var(--tpq-border);
            color: var(--tpq-text-secondary);
            background: rgba(15, 23, 42, 0.6);
        }
        .category-pill:hover, .category-pill.active {
            color: #fff;
            background: linear-gradient(135deg, #059669, #10b981);
            border-color: #34d399;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body>
    @php
        $myCompletedQuizIds = $myCompletedQuizIds ?? [];
    @endphp

    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg border-bottom py-3 sticky-top" style="background:var(--tpq-surface);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-color:var(--tpq-border)!important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('santri.portal') }}">
                <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ" style="width:40px;height:40px;border-radius:10px;object-fit:cover;border:2px solid rgba(16,185,129,0.4);">
                <div>
                    <span class="d-block fw-bold text-white fs-6 lh-1">TPQ Mushalla Al-Muttaqin</span>
                    <span class="brand-badge" style="font-size:0.62rem;">Ruang Belajar Ceria Santri</span>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <!-- Theme Toggle Switcher -->
                <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                    <i class='bx bx-sun theme-toggle-icon'></i>
                    <span class="d-none d-md-inline theme-toggle-text">Mode Terang</span>
                </button>

                <a href="{{ route('santri.portal') }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                    <i class='bx bx-id-card'></i> Rapor & Profil
                </a>
                <a href="{{ route('home') }}" class="btn btn-sm btn-tpq-outline d-none d-sm-inline-flex align-items-center gap-1">
                    <i class='bx bx-home-alt'></i> Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container py-4 py-lg-5">
        <!-- Hero Banner Ceria -->
        <div class="kid-hero-banner p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background:rgba(245,158,11,0.2);border:1px solid rgba(245,158,11,0.4);color:#fbbf24;font-size:0.8rem;font-weight:700;">
                        <span>✨ Belajar Asyik, Kumpulkan Bintang!</span>
                    </div>

                    <h1 class="text-white fw-bold kid-font display-6 mb-2">
                        Assalamu'alaikum, <span class="text-warning">{{ $student->name ?? Auth::user()->name }}</span>! 👋
                    </h1>

                    <p class="text-light opacity-90 fs-6 mb-4 lh-base" style="max-width:620px;">
                        Selamat datang di Ruang Belajar Ceria TPQ Mushalla Al-Muttaqin! Yuk baca materi seru tentang tajwid, hafalan, dan kisah nabi, lalu kerjakan kuis berhadiah bintang prestasi! ⭐
                    </p>

                    <!-- Student Star Counter -->
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="star-badge-glow">
                            <i class='bx bxs-star fs-4 text-warning' style="animation:pulse 1.5s infinite;"></i>
                            <div class="text-start lh-1">
                                <span class="d-block small text-warning-subtle" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.5px;">Bintang Prestasimu:</span>
                                <strong class="fs-4 fw-extrabold">{{ $myStars }} Bintang</strong>
                            </div>
                        </div>

                        <span class="text-secondary small">
                            <i class='bx bx-check-circle text-emerald me-1'></i>{{ count($myCompletedQuizIds) }} kuis telah kamu taklukkan!
                        </span>
                    </div>
                </div>

                <div class="col-12 col-lg-4 text-center d-none d-lg-block">
                    <div class="display-1" style="font-size:7rem;filter:drop-shadow(0 15px 25px rgba(0,0,0,0.5));">
                        📖⭐
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Section -->
        <div class="mb-4">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Category Pills -->
                <div class="col-12 col-lg-8">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('santri.belajar') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">
                            <i class='bx bx-grid-alt'></i> Semua Materi
                        </a>
                        @foreach($categories as $catKey => $catData)
                            <a href="{{ route('santri.belajar', ['category' => $catKey]) }}" class="category-pill {{ request('category') === $catKey ? 'active' : '' }}">
                                <i class='bx {{ $catData['icon'] }}'></i> {{ $catData['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Search Input -->
                <div class="col-12 col-lg-4">
                    <form action="{{ route('santri.belajar') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                                <i class='bx bx-search'></i>
                            </span>
                            <input type="text" name="search" class="form-control tpq-form-control" placeholder="Cari materi kesukaanmu..." value="{{ request('search') }}">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Materials Cards Grid -->
        <div class="row g-4">
            @forelse($materials as $material)
                @php
                    $isQuizDone = $material->quiz && in_array($material->quiz->id, $myCompletedQuizIds);
                    $themeColors = [
                        'emerald' => ['border' => 'rgba(16, 185, 129, 0.4)', 'bg' => 'rgba(16, 185, 129, 0.12)', 'text' => '#34d399', 'btn' => 'btn-tpq-primary'],
                        'gold' => ['border' => 'rgba(245, 158, 11, 0.4)', 'bg' => 'rgba(245, 158, 11, 0.12)', 'text' => '#fbbf24', 'btn' => 'btn-tpq-gold'],
                        'sky' => ['border' => 'rgba(14, 165, 233, 0.4)', 'bg' => 'rgba(14, 165, 233, 0.12)', 'text' => '#38bdf8', 'btn' => 'btn-tpq-outline text-info'],
                        'rose' => ['border' => 'rgba(244, 63, 94, 0.4)', 'bg' => 'rgba(244, 63, 94, 0.12)', 'text' => '#fb7185', 'btn' => 'btn-tpq-outline text-danger'],
                        'purple' => ['border' => 'rgba(168, 85, 247, 0.4)', 'bg' => 'rgba(168, 85, 247, 0.12)', 'text' => '#c084fc', 'btn' => 'btn-tpq-outline text-purple'],
                    ];
                    $curTheme = $themeColors[$material->color_theme] ?? $themeColors['emerald'];
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="tpq-card kid-card h-100 d-flex flex-column" style="border-top: 4px solid {{ $curTheme['text'] }};">
                        <div class="tpq-card-body p-4 flex-grow-1">
                            <!-- Category Badge & Type -->
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:{{ $curTheme['bg'] }};color:{{ $curTheme['text'] }};border:1px solid {{ $curTheme['border'] }};font-size:0.75rem;">
                                    <i class='bx {{ $material->badge_icon }} me-1'></i>{{ $material->category }}
                                </span>

                                @if($material->media_type === 'video_link')
                                    <span class="badge bg-danger-subtle text-danger" style="font-size:0.7rem;"><i class='bx bx-video'></i> Video Edukasi</span>
                                @elseif($material->media_type === 'document')
                                    <span class="badge bg-info-subtle text-info" style="font-size:0.7rem;"><i class='bx bx-file'></i> Lembar Modul</span>
                                @else
                                    <span class="badge bg-success-subtle text-emerald" style="font-size:0.7rem;"><i class='bx bx-book-reader'></i> Bacaan Santri</span>
                                @endif
                            </div>

                            <!-- Title -->
                            <h5 class="text-white fw-bold mb-2 kid-font">
                                <a href="{{ route('santri.materi', $material) }}" class="text-white text-decoration-none hover-emerald">
                                    {{ $material->title }}
                                </a>
                            </h5>

                            <!-- Summary -->
                            <p class="text-secondary small mb-3 lh-base" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                                {{ $material->summary }}
                            </p>

                            <!-- Quiz Badge Status -->
                            @if($material->quiz)
                                <div class="p-2 px-3 rounded-3 mb-2 d-flex align-items-center justify-content-between" style="background:rgba(255,255,255,0.02);border:1px dashed {{ $isQuizDone ? 'var(--tpq-emerald)' : 'rgba(245,158,11,0.4)' }};">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fs-5">{{ $isQuizDone ? '🏆' : '⭐' }}</span>
                                        <div>
                                            <span class="d-block text-white small fw-bold" style="font-size:0.75rem;">{{ $material->quiz->title }}</span>
                                            <small class="{{ $isQuizDone ? 'text-emerald' : 'text-warning' }}" style="font-size:0.7rem;">
                                                {{ $isQuizDone ? 'Alhamdulillah sudah dikerjakan!' : 'Tersedia: Hadiah 3 Bintang' }}
                                            </small>
                                        </div>
                                    </div>
                                    @if($isQuizDone)
                                        <i class='bx bxs-check-circle text-emerald fs-4'></i>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Card Actions Footer -->
                        <div class="tpq-card-footer p-3 d-flex align-items-center justify-content-between gap-2">
                            <a href="{{ route('santri.materi', $material) }}" class="btn btn-sm btn-tpq-primary flex-grow-1">
                                <i class='bx bx-book-open'></i> Buka Materi
                            </a>

                            @if($material->quiz)
                                <a href="{{ route('santri.kuis', $material->quiz) }}" class="btn btn-sm {{ $isQuizDone ? 'btn-tpq-outline text-warning' : 'btn-tpq-gold' }}" title="Kerjakan Kuis">
                                    <i class='bx bxs-star'></i> {{ $isQuizDone ? 'Ulangi Kuis' : 'Kuis ⭐' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="display-1 mb-3">🔍</div>
                    <h5 class="text-white fw-bold">Belum Ada Materi untuk Kategori Ini</h5>
                    <p class="text-secondary small mb-3">Ustadz dan Ustadzah sedang menyiapkan materi seru lainnya. Yuk cek kategori lain!</p>
                    <a href="{{ route('santri.belajar') }}" class="btn btn-sm btn-tpq-primary">
                        <i class='bx bx-reset'></i> Lihat Semua Materi
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $materials->links('pagination::bootstrap-5') }}
        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="border-top py-4 mt-5 text-center text-secondary small" style="border-color:var(--tpq-border)!important;">
        <div class="container">
            <p class="mb-0">TPQ Mushalla Al-Muttaqin • Pusat Pendidikan Al-Qur'an & Pembinaan Karakter Santri</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
