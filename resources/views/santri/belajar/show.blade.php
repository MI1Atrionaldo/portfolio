<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $material->title }} - TPQ Mushalla Al-Muttaqin">
    <title>{{ $material->title }} • Belajar Santri • TPQ Mushalla Al-Muttaqin</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fredoka:wght@500;600;700&display=swap" rel="stylesheet">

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
        .content-card {
            background: #0f1c30;
            border: 1px solid var(--tpq-border-emerald);
            border-radius: 24px;
        }
        .arabic-verse-box {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.4), rgba(15, 23, 42, 0.8));
            border: 2px solid rgba(16, 185, 129, 0.35);
            border-radius: 20px;
            padding: 1.75rem;
            text-align: center;
            margin: 2rem 0;
        }
        .quiz-callout-banner {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.25) 0%, rgba(30, 27, 75, 0.85) 100%);
            border: 2px solid rgba(245, 158, 11, 0.5);
            border-radius: 24px;
            padding: 2.25rem 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 25px rgba(245, 158, 11, 0.2);
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg border-bottom py-3 sticky-top" style="background:var(--tpq-surface);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-color:var(--tpq-border)!important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('santri.belajar') }}">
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

                <a href="{{ route('santri.belajar') }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                    <i class='bx bx-arrow-back'></i> Semua Materi
                </a>
                <a href="{{ route('santri.portal') }}" class="btn btn-sm btn-tpq-outline d-none d-sm-inline-flex align-items-center gap-1">
                    <i class='bx bx-id-card'></i> Rapor Santri
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container py-4 py-lg-5">
        <!-- Quiz Result Alert / Celebration Modal -->
        @if(session('quiz_result'))
            @php $res = session('quiz_result'); @endphp
            <div class="p-4 rounded-4 mb-4 text-center position-relative overflow-hidden shadow-lg" style="background:linear-gradient(135deg, rgba(5,150,105,0.3) 0%, rgba(15,23,42,0.95) 100%);border:2px solid var(--tpq-emerald);">
                <div class="display-3 mb-2">🎉 {{ str_repeat('⭐', $res['stars']) }}</div>
                <h3 class="text-white fw-bold kid-font mb-1">{{ $res['badge'] }}</h3>
                <p class="text-light fs-5 mb-2">{{ $res['message'] }}</p>
                <div class="d-inline-flex align-items-center gap-3 px-4 py-2 rounded-pill mb-3" style="background:rgba(255,255,255,0.06);border:1px solid var(--tpq-border-emerald);">
                    <span class="text-secondary">Nilai: <strong class="text-emerald fs-5">{{ $res['score'] }}</strong> / 100</span>
                    <span class="text-secondary">•</span>
                    <span class="text-secondary">Benar: <strong class="text-white">{{ $res['correct'] }}</strong> dari {{ $res['total'] }} soal</span>
                    <span class="text-secondary">•</span>
                    <span class="text-warning fw-bold">+{{ $res['stars'] }} Bintang Diraih!</span>
                </div>
                <div>
                    <a href="{{ route('santri.belajar') }}" class="btn btn-sm btn-tpq-primary px-4 py-2">
                        <i class='bx bx-right-arrow-alt'></i> Lanjut Pelajari Materi Lain
                    </a>
                </div>
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Main Column: Material Detail & Content -->
            <div class="col-12 col-lg-8">
                <article class="content-card p-4 p-md-5 mb-4 shadow">
                    <!-- Badges Header -->
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge rounded-pill px-3 py-1 fw-bold bg-emerald-subtle text-emerald" style="font-size:0.8rem;">
                            <i class='bx {{ $material->badge_icon }} me-1'></i>{{ $material->category }}
                        </span>
                        <span class="badge bg-secondary-subtle text-light" style="font-size:0.75rem;">
                            Program: {{ $material->level }}
                        </span>
                        <span class="badge bg-dark border border-secondary-subtle text-secondary ms-auto" style="font-size:0.75rem;">
                            <i class='bx bx-show me-1'></i>{{ $material->views_count }} santri membaca
                        </span>
                    </div>

                    <!-- Material Title -->
                    <h1 class="text-white fw-bold kid-font display-6 mb-3">
                        {{ $material->title }}
                    </h1>

                    <!-- Summary Callout -->
                    <div class="p-3 rounded-3 mb-4" style="background:rgba(255,255,255,0.02);border-left:4px solid var(--tpq-emerald);color:#cbd5e1;font-size:0.95rem;line-height:1.6;">
                        {{ $material->summary }}
                    </div>

                    <!-- Video Embed if media_type == video_link and valid YouTube link -->
                    @if($material->media_type === 'video_link' && $material->external_url)
                        @php
                            $ytUrl = $material->external_url;
                            $embedUrl = null;
                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $ytUrl, $match)) {
                                $embedUrl = 'https://www.youtube.com/embed/' . $match[1];
                            }
                        @endphp
                        @if($embedUrl)
                            <div class="ratio ratio-16x9 rounded-4 overflow-hidden mb-4 shadow" style="border:2px solid var(--tpq-border);">
                                <iframe src="{{ $embedUrl }}" title="Video Edukasi Pembelajaran" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                            </div>
                        @else
                            <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);">
                                <div class="d-flex align-items-center gap-2">
                                    <i class='bx bxl-youtube text-danger fs-3'></i>
                                    <div>
                                        <strong class="text-white d-block small">Tonton Video Pembelajaran</strong>
                                        <small class="text-secondary">Buka tautan video edukasi ini di tab baru</small>
                                    </div>
                                </div>
                                <a href="{{ $material->external_url }}" target="_blank" class="btn btn-sm btn-tpq-danger">
                                    <i class='bx bx-play'></i> Buka Video
                                </a>
                            </div>
                        @endif
                    @endif

                    <!-- Attached Document / PDF Download Button if available -->
                    @if($material->file_path)
                        <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between" style="background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.3);">
                            <div class="d-flex align-items-center gap-3">
                                <i class='bx bxs-file-pdf text-info fs-2'></i>
                                <div>
                                    <strong class="text-white d-block small">Lembar Modul / Mewarnai Santri</strong>
                                    <small class="text-secondary">Unduh dan cetak untuk belajar mandiri di rumah</small>
                                </div>
                            </div>
                            <a href="{{ $material->file_url }}" target="_blank" download class="btn btn-sm btn-tpq-outline text-info">
                                <i class='bx bx-download'></i> Unduh File
                            </a>
                        </div>
                    @endif

                    <!-- Main Article Content -->
                    <div class="article-body text-light lh-lg" style="font-size:1.05rem;">
                        {!! nl2br(e($material->content)) !!}
                    </div>

                    <!-- Interactive Quiz Callout Banner -->
                    @if($material->quiz)
                        <div class="quiz-callout-banner mt-5 text-center">
                            <div class="display-4 mb-2">⭐ ⭐ ⭐</div>
                            <h3 class="text-white fw-bold kid-font mb-2">
                                Sudah Paham Materinya? Ayo Ikut Kuis!
                            </h3>
                            <p class="text-light opacity-90 small mb-4" style="max-width:500px;margin:auto;">
                                Buktikan kemampuanmu dengan menjawab {{ $material->quiz->questions->count() }} soal pilihan ganda seru dan raih <strong>3 Bintang Prestasi</strong> untuk rapormu!
                            </p>

                            @if($myAttempt)
                                <div class="mb-3 d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill" style="background:rgba(16,185,129,0.15);border:1px solid var(--tpq-emerald);color:#34d399;font-size:0.85rem;">
                                    <i class='bx bxs-check-circle'></i> Nilai Terakhirmu: <strong>{{ $myAttempt->score }}/100</strong> ({{ str_repeat('⭐', $myAttempt->stars_earned) }})
                                </div>
                            @endif

                            <div>
                                <a href="{{ route('santri.kuis', $material->quiz) }}" class="btn btn-lg btn-tpq-gold px-4 py-2 kid-font shadow">
                                    <i class='bx bxs-star me-1'></i> {{ $myAttempt ? 'Ulangi Kuis Lagi' : 'Mulai Kerjakan Kuis Sekarang!' }}
                                </a>
                            </div>
                        </div>
                    @endif
                </article>
            </div>

            <!-- Right Column: Sidebar / Quiz Info & Related Lessons -->
            <div class="col-12 col-lg-4">
                <!-- Quiz Summary Card -->
                @if($material->quiz)
                    <div class="tpq-card p-4 mb-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:rgba(245,158,11,0.15);color:#fbbf24;font-size:1.5rem;">
                                🎯
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0">Latihan Soal Kuis</h6>
                                <small class="text-secondary">{{ $material->quiz->title }}</small>
                            </div>
                        </div>

                        <div class="space-y-3 pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                            <div class="d-flex justify-content-between small">
                                <span class="text-secondary">Jumlah Soal</span>
                                <strong class="text-white">{{ $material->quiz->questions->count() }} Pertanyaan</strong>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-secondary">Format Soal</span>
                                <strong class="text-white">Pilihan Ganda Ceria</strong>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-secondary">Hadiah Prestasi</span>
                                <strong class="text-warning">Maks. 3 Bintang ⭐</strong>
                            </div>
                        </div>

                        <div class="pt-3">
                            <a href="{{ route('santri.kuis', $material->quiz) }}" class="btn btn-tpq-gold w-100 py-2 fw-bold kid-font">
                                <i class='bx bxs-star me-1'></i> {{ $myAttempt ? 'Ulangi Kuis' : 'Kerjakan Kuis Sekarang' }}
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Related Materials -->
                @if($relatedMaterials->isNotEmpty())
                    <div class="tpq-card p-4">
                        <h6 class="text-white fw-bold mb-3"><i class='bx bx-book-bookmark text-emerald me-2'></i>Materi Sejenis Lainnya</h6>
                        <div class="space-y-3">
                            @foreach($relatedMaterials as $rel)
                                <div class="p-3 rounded-3 mb-2" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                    <span class="badge bg-secondary-subtle text-light mb-1" style="font-size:0.65rem;">{{ $rel->category }}</span>
                                    <h6 class="text-white small fw-bold mb-1">
                                        <a href="{{ route('santri.materi', $rel) }}" class="text-white text-decoration-none hover-emerald">
                                            {{ $rel->title }}
                                        </a>
                                    </h6>
                                    <small class="text-secondary d-block" style="font-size:0.75rem;">{{ Str::limit($rel->summary, 60) }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="border-top py-4 mt-5 text-center text-secondary small" style="border-color:var(--tpq-border)!important;">
        <div class="container">
            <p class="mb-0">TPQ Mushalla Al-Muttaqin • Pusat Pendidikan Al-Qur'an & Pembinaan Karakter Santri</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS & Theme Switcher -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
