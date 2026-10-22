<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kuis Interaktif Anak TPQ Mushalla Al-Muttaqin - {{ $quiz->title }}">
    <title>{{ $quiz->title }} • Kuis Interaktif Santri • TPQ Mushalla Al-Muttaqin</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">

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
        .arabic-text {
            font-family: 'Amiri', serif;
            font-size: 2.2rem;
            line-height: 2;
            color: #fef08a;
            text-shadow: 0 0 15px rgba(234, 179, 8, 0.3);
        }
        .question-card {
            background: #0f1c30;
            border: 2px solid rgba(16, 185, 129, 0.25);
            border-radius: 24px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }
        .question-card:hover {
            border-color: rgba(16, 185, 129, 0.55);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }
        .question-badge {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.15rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        .option-label {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
            margin-bottom: 0.85rem;
        }
        .option-label:hover {
            background: rgba(16, 185, 129, 0.08);
            border-color: rgba(16, 185, 129, 0.4);
            transform: translateX(4px);
        }
        .option-radio {
            display: none;
        }
        .option-radio:checked + .option-label {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(6, 78, 59, 0.4) 100%);
            border-color: #10b981;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.25);
        }
        .option-radio:checked + .option-label .opt-key {
            background: #10b981;
            color: #ffffff;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.6);
        }
        .opt-key {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }
        .opt-text {
            font-size: 1.05rem;
            color: #e2e8f0;
            font-weight: 500;
        }
        .sticky-progress-bar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(9, 18, 34, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--tpq-border-emerald);
        }
        .hero-quiz-card {
            background: linear-gradient(135deg, rgba(15, 28, 48, 0.98) 0%, rgba(6, 78, 59, 0.5) 100%);
            border: 2px solid var(--tpq-border-emerald);
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>
<body>

    <!-- Top Sticky Progress & Nav -->
    <header class="sticky-progress-bar py-3 shadow-sm">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <a href="{{ route('santri.materi', $quiz->material ?? $quiz->learning_material_id) }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                    <i class='bx bx-arrow-back'></i> <span class="d-none d-sm-inline">Kembali ke Materi</span>
                </a>

                <div class="text-center flex-grow-1 px-2">
                    <span class="d-block small text-secondary">Progres Pengerjaan Soal:</span>
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <div class="progress flex-grow-1" style="height: 10px; max-width: 320px; background: rgba(255,255,255,0.08); border-radius: 10px;">
                            <div id="liveProgressBar" class="progress-bar bg-emerald" style="width: 0%; border-radius: 10px; transition: width 0.3s ease;"></div>
                        </div>
                        <span id="liveProgressText" class="small fw-bold text-emerald">0 / {{ $quiz->questions->count() }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <!-- Theme Toggle Switcher -->
                    <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                        <i class='bx bx-sun theme-toggle-icon'></i>
                    </button>

                    <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill" style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.4);color:#fbbf24;font-weight:700;">
                        <span>⭐</span> <span class="small d-none d-md-inline">{{ $student ? $student->totalStarsEarned() : 0 }} Bintang</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="container py-4 py-lg-5">
        
        <!-- Hero Header Kuis Ceria -->
        <div class="hero-quiz-card p-4 p-md-5 mb-5 text-center position-relative overflow-hidden">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow" style="width:72px;height:72px;background:linear-gradient(135deg, #f59e0b, #d97706);font-size:2.2rem;">
                🎯
            </div>
            
            <span class="badge bg-emerald-subtle text-emerald px-3 py-1 rounded-pill mb-2 fw-semibold">
                Ruang Kuis Ceria Santri
            </span>

            <h1 class="text-white fw-bold kid-font mb-2">{{ $quiz->title }}</h1>
            <p class="text-secondary fs-5 mb-3" style="max-width: 650px; margin: 0 auto;">
                Materi: <strong class="text-emerald">{{ $quiz->material->title ?? 'Pembelajaran TPQ' }}</strong>
            </p>

            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                <span class="badge bg-secondary-subtle text-light px-3 py-2 rounded-pill">
                    <i class='bx bx-help-circle me-1'></i> {{ $quiz->questions->count() }} Soal Pilihan Ganda
                </span>
                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-bold">
                    <i class='bx bxs-star me-1'></i> Target: 3 Bintang Emas
                </span>
                <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">
                    <i class='bx bx-smile me-1'></i> Kerjakan dengan Santai & Jujur
                </span>
            </div>

            @if($previousAttempt)
                <div class="mt-4 p-3 rounded-4 d-inline-block text-start" style="background:rgba(255,255,255,0.04);border:1px solid rgba(245,158,11,0.3);max-width:550px;">
                    <div class="d-flex align-items-center gap-3">
                        <span class="fs-2">🏅</span>
                        <div>
                            <small class="text-secondary d-block">Catatan Latihan Sebelumnya:</small>
                            <span class="text-white fw-bold">
                                Nilai: <span class="text-emerald">{{ $previousAttempt->score }}</span> • 
                                Bintang: <span class="text-warning">{{ str_repeat('⭐', $previousAttempt->stars_earned) }}</span> • 
                                Benar: {{ $previousAttempt->correct_answers }}/{{ $previousAttempt->total_questions }}
                            </span>
                            <small class="d-block text-secondary">Ayo coba kerjakan lagi untuk meningkatkan pemahaman!</small>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Kuis Santri -->
        <form id="quizForm" action="{{ route('santri.kuis.submit', $quiz) }}" method="POST">
            @csrf

            <div class="space-y-5" style="max-width: 860px; margin: 0 auto;">
                @foreach($quiz->questions as $index => $q)
                    <div class="question-card p-4 p-md-5 mb-4" id="card-q-{{ $q->id }}">
                        <!-- Question Header -->
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="question-badge">{{ $index + 1 }}</span>
                                <span class="badge bg-secondary-subtle text-light fw-normal">Pertanyaan {{ $index + 1 }} dari {{ $quiz->questions->count() }}</span>
                            </div>
                            <span class="badge bg-emerald-subtle text-emerald">
                                <i class='bx bx-coin'></i> {{ $q->points }} Poin
                            </span>
                        </div>

                        <!-- Question Text -->
                        <h4 class="text-white fw-bold mb-3 lh-base">
                            {{ $q->question_text }}
                        </h4>

                        <!-- Arabic Text Callout if present -->
                        @if($q->arabic_text)
                            <div class="p-3 my-3 rounded-4 text-center" style="background:linear-gradient(135deg, rgba(6,78,59,0.35), rgba(15,23,42,0.8));border:1px solid rgba(16,185,129,0.35);">
                                <div class="arabic-text" dir="rtl">{{ $q->arabic_text }}</div>
                            </div>
                        @endif

                        <!-- Options List -->
                        <div class="mt-4 pt-2">
                            <!-- Option A -->
                            <div>
                                <input type="radio" name="answers[{{ $q->id }}]" value="A" id="q_{{ $q->id }}_a" class="option-radio" onchange="updateLiveProgress()">
                                <label for="q_{{ $q->id }}_a" class="option-label">
                                    <span class="opt-key">A</span>
                                    <span class="opt-text">{{ $q->option_a }}</span>
                                </label>
                            </div>

                            <!-- Option B -->
                            <div>
                                <input type="radio" name="answers[{{ $q->id }}]" value="B" id="q_{{ $q->id }}_b" class="option-radio" onchange="updateLiveProgress()">
                                <label for="q_{{ $q->id }}_b" class="option-label">
                                    <span class="opt-key">B</span>
                                    <span class="opt-text">{{ $q->option_b }}</span>
                                </label>
                            </div>

                            <!-- Option C -->
                            @if($q->option_c)
                                <div>
                                    <input type="radio" name="answers[{{ $q->id }}]" value="C" id="q_{{ $q->id }}_c" class="option-radio" onchange="updateLiveProgress()">
                                    <label for="q_{{ $q->id }}_c" class="option-label">
                                        <span class="opt-key">C</span>
                                        <span class="opt-text">{{ $q->option_c }}</span>
                                    </label>
                                </div>
                            @endif

                            <!-- Option D -->
                            @if($q->option_d)
                                <div>
                                    <input type="radio" name="answers[{{ $q->id }}]" value="D" id="q_{{ $q->id }}_d" class="option-radio" onchange="updateLiveProgress()">
                                    <label for="q_{{ $q->id }}_d" class="option-label">
                                        <span class="opt-key">D</span>
                                        <span class="opt-text">{{ $q->option_d }}</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Submit Action Box -->
                <div class="p-4 p-md-5 rounded-4 text-center mt-5 shadow-lg" style="background:linear-gradient(135deg, rgba(16,185,129,0.15) 0%, rgba(15,28,48,0.95) 100%);border:2px solid var(--tpq-emerald);">
                    <div class="display-6 mb-2">⭐ 🎉 🌟</div>
                    <h3 class="text-white fw-bold kid-font mb-2">Sudah Selesai Mengerjakan Semua Soal?</h3>
                    <p class="text-secondary fs-6 mb-4" style="max-width:560px;margin:0 auto;">
                        Pastikan kamu sudah memeriksa semua jawaban dengan teliti. Klik tombol di bawah ini untuk melihat nilaimu dan meraih bintang prestasi!
                    </p>

                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <button type="submit" id="submitQuizBtn" class="btn btn-lg btn-tpq-gold px-5 py-3 fw-bold kid-font shadow" style="font-size:1.2rem;">
                            <i class='bx bxs-paper-plane me-2'></i> Kirim Jawaban & Lihat Hasil Kuis!
                        </button>
                    </div>

                    <p class="text-secondary small mt-3 mb-0">
                        <i class='bx bx-heart text-danger me-1'></i> <em>"Man Jadda Wajada" - Siapa yang bersungguh-sungguh, insya Allah pasti berhasil!</em>
                    </p>
                </div>
            </div>
        </form>

    </main>

    <!-- Footer -->
    <footer class="border-top py-4 mt-5 text-center text-secondary small" style="border-color:var(--tpq-border)!important;">
        <div class="container">
            <p class="mb-0">TPQ Mushalla Al-Muttaqin • Ruang Belajar & Kuis Interaktif Santri</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        const totalQuestions = {{ $quiz->questions->count() }};

        function updateLiveProgress() {
            // Count unique questions answered
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            const answeredCount = checkedRadios.length;

            const percentage = totalQuestions > 0 ? Math.round((answeredCount / totalQuestions) * 100) : 0;
            const progressBar = document.getElementById('liveProgressBar');
            const progressText = document.getElementById('liveProgressText');

            if (progressBar && progressText) {
                progressBar.style.width = percentage + '%';
                progressText.textContent = `${answeredCount} / ${totalQuestions}`;
                if (percentage === 100) {
                    progressBar.classList.remove('bg-emerald');
                    progressBar.classList.add('bg-warning');
                } else {
                    progressBar.classList.remove('bg-warning');
                    progressBar.classList.add('bg-emerald');
                }
            }
        }

        document.getElementById('quizForm').addEventListener('submit', function(e) {
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            const answeredCount = checkedRadios.length;

            if (answeredCount < totalQuestions) {
                const unanswered = totalQuestions - answeredCount;
                if (!confirm(`Masih ada ${unanswered} soal yang belum kamu jawab. Apakah kamu yakin ingin mengirim sekarang?`)) {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Initialize progress on load
        document.addEventListener('DOMContentLoaded', updateLiveProgress);
    </script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
