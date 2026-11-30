<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal Santri TPQ Mushalla Al-Muttaqin - Rapor Nilai dan Kehadiran Siswa">
    <title>Portal Santri • {{ $student->name ?? Auth::user()->name }} • TPQ Mushalla Al-Muttaqin</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
        .santri-header {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.45) 0%, rgba(15, 28, 48, 0.95) 100%);
            border-bottom: 1px solid var(--tpq-border-emerald);
        }
        .grade-score-pill {
            font-size: 1.25rem;
            font-weight: 800;
            padding: 0.35rem 0.85rem;
            border-radius: 12px;
            display: inline-block;
        }
        .score-excellent {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .score-good {
            background: rgba(14, 165, 233, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(14, 165, 233, 0.3);
        }
        .score-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body>

    <!-- Top Navigation for Santri -->
    <nav class="navbar navbar-expand-lg border-bottom py-3 sticky-top" style="background:var(--tpq-surface);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-color:var(--tpq-border)!important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="width:40px;height:40px;border-radius:10px;object-fit:cover;border:2px solid rgba(16,185,129,0.4);">
                <div>
                    <span class="d-block fw-bold text-white fs-6 lh-1">TPQ Mushalla Al-Muttaqin</span>
                    <span class="brand-badge" style="font-size:0.62rem;">Portal Khusus Santri & Wali</span>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- Theme Toggle Switcher -->
                <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                    <i class='bx bx-sun theme-toggle-icon'></i>
                    <span class="d-none d-lg-inline theme-toggle-text">Mode Terang</span>
                </button>

                <a href="{{ route('santri.belajar') }}" class="btn btn-sm btn-tpq-gold d-inline-flex align-items-center gap-1 shadow-sm">
                    <i class='bx bxs-book-reader'></i> <span>Ruang Belajar & Kuis ⭐</span>
                </a>

                <a href="{{ route('home') }}" class="btn btn-sm btn-tpq-outline d-none d-md-inline-flex align-items-center gap-1">
                    <i class='bx bx-home-alt'></i> Web Utama
                </a>

                @if(Auth::user()->isAdmin())
                    <a href="{{ route('tpq.dashboard') }}" class="btn btn-sm btn-tpq-outline text-emerald d-none d-sm-inline-flex align-items-center gap-1">
                        <i class='bx bxs-dashboard'></i> Admin
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-tpq-outline text-danger d-inline-flex align-items-center gap-1">
                        <i class='bx bx-log-out'></i> <span class="d-none d-sm-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container py-4 py-lg-5">
        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="tpq-alert-success mb-4 p-3 rounded-3 d-flex align-items-center gap-2">
                <i class='bx bxs-check-circle fs-4 flex-shrink-0'></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="tpq-alert-info mb-4 p-3 rounded-3 d-flex align-items-center gap-2">
                <i class='bx bxs-info-circle fs-4 flex-shrink-0'></i>
                <div>{{ session('info') }}</div>
            </div>
        @endif

        @php
            $studentName = $student ? $student->name : Auth::user()->name;
            $initials = strtoupper(substr($studentName, 0, 2));
            $level = $student ? $student->level : 'TPA';
            $isTahfidz = $level === 'Tahfidz';
            $isTahsin = $level === 'Tahsin';
            $isQuran = in_array($level, ['Quran', "Al-Qur'an"]);
            $avatarGradient = $isTahfidz 
                ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
                : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' 
                : ($isQuran ? 'linear-gradient(135deg, #a855f7, #7c3aed)' : 'linear-gradient(135deg, #10b981, #059669)'));
        @endphp

        <!-- Student Profile Hero Header -->
        <div class="tpq-card mb-4 position-relative overflow-hidden">
            <div class="p-4 p-md-5 santri-header">
                <div class="row align-items-center g-4">
                    <div class="col-auto">
                        @if($student && $student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $studentName }}" class="student-avatar shadow-lg object-fit-cover" style="width:84px;height:84px;border-radius:22px;border:3px solid rgba(16, 185, 129, 0.45);">
                        @else
                            <div class="student-avatar shadow-lg" style="width:84px;height:84px;border-radius:22px;font-size:1.85rem;background:{{ $avatarGradient }};border:3px solid rgba(255,255,255,0.25);">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($level === 'Tahfidz')
                                <span class="badge-program-tahfidz"><i class='bx bxs-medal'></i> Tahfidz Qur'an</span>
                            @elseif($level === 'Tahsin')
                                <span class="badge-program-tahsin"><i class='bx bx-microphone'></i> Tahsin Tartil</span>
                            @elseif(in_array($level, ['Quran', "Al-Qur'an"]))
                                <span class="badge-program-quran"><i class='bx bx-book-bookmark'></i> Al-Qur'an</span>
                            @else
                                <span class="badge-program-tpa"><i class='bx bx-book-open'></i> Iqro'</span>
                            @endif

                            <span class="badge-status-active">
                                <i class='bx bx-check-circle me-1'></i>Santri Terdaftar Aktif
                            </span>

                            <span class="badge bg-secondary-subtle text-light" style="font-size:0.75rem;">
                                Peran: Siswa / Santri
                            </span>
                        </div>

                        <h2 class="text-white fw-bold mb-1">{{ $studentName }}</h2>
                        <p class="text-secondary small font-monospace mb-0">
                            NIS: <span class="text-white fw-bold">{{ $student->nis ?? 'TPQ-2026-001' }}</span> • 
                            Kelas: <span class="text-emerald">{{ $student->class ?? 'Halaqah Bimbingan' }}</span> • 
                            Wali: <span class="text-warning">{{ $student->guardian_name ?? 'Wali Santri' }}</span>
                        </p>
                        <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
                            <a href="{{ route('santri.card') }}" target="_blank" class="btn btn-sm btn-tpq-gold shadow d-inline-flex align-items-center gap-2">
                                <i class='bx bx-id-card fs-5'></i> <strong>Cetak Kartu Santri & QR Kehadiran</strong>
                            </a>
                            @if($grade && $grade->is_published)
                                <a href="{{ route('santri.rapor') }}" target="_blank" class="btn btn-sm btn-tpq-primary shadow d-inline-flex align-items-center gap-1">
                                    <i class='bx bx-printer fs-5'></i> <strong>Lembar Rapor Resmi</strong>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NEW: Kid-Friendly Learning & Quiz Banner -->
        <div class="p-4 p-md-4 rounded-4 mb-4 position-relative overflow-hidden shadow-lg" style="background:linear-gradient(135deg, rgba(6,78,59,0.7) 0%, rgba(15,23,42,0.95) 60%, rgba(245,158,11,0.2) 100%);border:2px solid rgba(16,185,129,0.4);">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill" style="font-size:0.75rem;">
                            ✨ Ruang Belajar & Media Edukasi
                        </span>
                        <span class="text-light small">Belajar Seru & Kuis Berhadiah Bintang!</span>
                    </div>
                    <h3 class="text-white fw-bold mb-2" style="font-family:'Fredoka','Plus Jakarta Sans',sans-serif;">
                        Ayo Belajar Materi & Kerjakan Kuis Ceria! 🌟
                    </h3>
                    <p class="text-light small mb-3 opacity-90">
                        Pelajari huruf Hijaiyah, tajwid, adab, doa harian, dan kisah nabi lengkap dengan video dan modul. Raih bintang prestasi 3 Bintang Emas!
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ route('santri.belajar') }}" class="btn btn-tpq-gold px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow">
                            <i class='bx bxs-rocket fs-5'></i> Buka Ruang Belajar Santri
                        </a>
                        <a href="{{ route('tpq.materials.leaderboard') }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1 text-light">
                            <i class='bx bxs-trophy text-warning'></i> Papan Juara Bintang
                        </a>
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                                <div class="fs-4 text-warning fw-bold">⭐ {{ $myStars ?? 0 }}</div>
                                <small class="text-secondary" style="font-size:0.7rem;">Bintang Diraih</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                                <div class="fs-4 text-emerald fw-bold">{{ $myCompletedQuizzesCount ?? 0 }}</div>
                                <small class="text-secondary" style="font-size:0.7rem;">Kuis Selesai</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                                <div class="fs-4 text-cyan fw-bold">{{ $availableMaterialsCount ?? 4 }}</div>
                                <small class="text-secondary" style="font-size:0.7rem;">Materi Tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content: Data Nilai & Kehadiran & Profil Siswa -->
        <div class="row g-4">
            
            <!-- Left Column: Data Nilai Santri (Rapor Akademik) -->
            <div class="col-12 col-lg-8">
                <!-- Data Nilai Card -->
                <div class="tpq-card mb-4">
                    <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class='bx bx-award text-warning fs-4'></i>
                            <h5 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Data Nilai & Hasil Belajar</h5>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if($grade && $grade->is_published)
                                <a href="{{ route('santri.rapor') }}" target="_blank" class="btn btn-sm btn-tpq-gold shadow d-inline-flex align-items-center gap-1">
                                    <i class='bx bx-printer fs-5'></i> <strong>Cetak / Unduh Rapor Resmi (PDF / JPG)</strong>
                                </a>
                            @else
                                <span class="badge bg-warning/20 text-warning px-3 py-2 rounded-pill" style="font-size:0.75rem;border:1px solid rgba(245,158,11,0.3);">
                                    <i class='bx bx-time me-1'></i> Rapor Belum Diterbitkan Ustadz
                                </span>
                            @endif
                            <span class="badge bg-emerald-subtle text-emerald px-3 py-1">
                                {{ $grade->semester ?? 'Semester Ganjil ' . date('Y') . '/' . (date('Y') + 1) }}
                            </span>
                        </div>
                    </div>

                    <div class="tpq-card-body">
                        @if($grade)
                            <!-- Banner Status Penerbitan Rapor Santri -->
                            @if($grade->is_published)
                                <div class="p-3 rounded-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm" style="background:linear-gradient(135deg, rgba(6,78,59,0.2) 0%, rgba(16,185,129,0.1) 100%);border:1px solid rgba(16,185,129,0.35);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="p-2 rounded-3 text-emerald d-flex align-items-center justify-content-center" style="background:rgba(16,185,129,0.2);width:45px;height:45px;font-size:1.6rem;flex-shrink:0;">
                                            <i class='bx bxs-check-shield'></i>
                                        </div>
                                        <div>
                                            <strong class="d-block" style="color:var(--tpq-text-primary);">Alhamdulillah, Lapor Hasil Belajar Resmi Telah Diterbitkan!</strong>
                                            <small class="text-secondary">Anda dan Orang Tua/Wali dapat melihat lembar lapor resmi, mencetak langsung, atau mengunduh dalam bentuk file PDF dan JPG.</small>
                                        </div>
                                    </div>
                                    <a href="{{ route('santri.rapor') }}" target="_blank" class="btn btn-sm btn-tpq-primary px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow">
                                        <i class='bx bx-printer fs-5'></i> Buka Lembar Rapor Resmi
                                    </a>
                                </div>
                            @else
                                <div class="p-3 rounded-3 mb-4 d-flex align-items-center gap-3" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
                                    <div class="p-2 rounded-3 text-warning d-flex align-items-center justify-content-center" style="background:rgba(245,158,11,0.2);width:45px;height:45px;font-size:1.6rem;flex-shrink:0;">
                                        <i class='bx bx-time'></i>
                                    </div>
                                    <div class="small">
                                        <strong class="d-block text-warning">Pemberitahuan Penerbitan Rapor:</strong>
                                        <span class="text-secondary">Rapor semester ini sedang dalam tahap perampungan & verifikasi akhir oleh Ustadz/Wali Kelas. Rapor resmi (PDF & JPG) akan dapat dibuka dan diunduh setelah resmi diterbitkan oleh admin TPQ.</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Nilai Rata-Rata Highlight Banner -->
                            @php
                                $avg = $grade->rata_rata;
                                $predicate = \App\Models\Grade::getCatatanRataRata($avg);
                            @endphp
                            <div class="p-3 rounded-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);">
                                <div>
                                    <span class="text-secondary small d-block">Nilai Rata-Rata Kumulatif:</span>
                                    <h3 class="text-emerald fw-bold mb-0">{{ $avg }} <span class="fs-6 text-secondary fw-normal">/ 100</span></h3>
                                </div>
                                <div class="text-end">
                                    <span class="text-secondary small d-block">Predikat Evaluasi:</span>
                                    <span class="badge bg-warning/20 text-warning px-3 py-2 fw-bold" style="font-size:0.85rem;">
                                        <i class='bx bxs-star me-1'></i> {{ $predicate }}
                                    </span>
                                </div>
                            </div>

                            <!-- Detail 8 Aspek Nilai Kurikulum TPA / Iqro' -->
                            @php
                                $tpaSubjects = [
                                    ['name' => '1. Tilawah / Membaca', 'score' => $grade->tilawah_membaca ?? $grade->makharijul_huruf, 'color' => 'bg-emerald', 'icon' => 'bx-book-open', 'accent' => 'text-emerald'],
                                    ['name' => '2. Menulis Arab & Hijaiyah', 'score' => $grade->menulis, 'color' => 'bg-cyan', 'icon' => 'bx-pencil', 'accent' => 'text-cyan'],
                                    ['name' => '3. Hafalan Doa & Surat', 'score' => $grade->hafalan ?? $grade->hafalan_surat, 'color' => 'bg-warning', 'icon' => 'bx-brain', 'accent' => 'text-warning'],
                                    ['name' => '4. Aqidah Akhlak Santri', 'score' => $grade->aqidah_akhlak ?? $grade->adab_akhlak, 'color' => 'bg-purple', 'icon' => 'bx-heart', 'accent' => 'text-purple'],
                                    ['name' => '5. Fiqih & Rukun Islam', 'score' => $grade->fiqih, 'color' => 'bg-teal', 'icon' => 'bx-book-content', 'accent' => 'text-teal'],
                                    ['name' => '6. SKI (Sejarah Islam)', 'score' => $grade->ski, 'color' => 'bg-orange', 'icon' => 'bx-landmark', 'accent' => 'text-orange'],
                                    ['name' => '7. Praktek Ibadah', 'score' => $grade->praktek_ibadah, 'color' => 'bg-primary', 'icon' => 'bx-check-double', 'accent' => 'text-primary'],
                                    ['name' => '8. Didikan Subuh', 'score' => $grade->didikan_subuh, 'color' => 'bg-rose', 'icon' => 'bx-sun', 'accent' => 'text-rose'],
                                ];
                            @endphp

                            <div class="row g-3">
                                @foreach($tpaSubjects as $sub)
                                    <div class="col-12 col-sm-6">
                                        <div class="p-3 rounded-3 h-100" style="background:rgba(255,255,255,0.025);border:1px solid var(--tpq-border);">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fw-semibold small d-inline-flex align-items-center gap-2" style="color:var(--tpq-text-primary);">
                                                    <i class='bx {{ $sub["icon"] }} {{ $sub["accent"] }} fs-5'></i> {{ $sub['name'] }}
                                                </span>
                                                <span class="grade-score-pill {{ ($sub['score'] ?? 0) >= 85 ? 'score-excellent' : (($sub['score'] ?? 0) > 0 ? 'score-good' : 'badge bg-secondary') }}">
                                                    {{ $sub['score'] !== null ? $sub['score'] : '-' }}
                                                </span>
                                            </div>
                                            <div class="progress" style="height:8px;background:rgba(255,255,255,0.08);">
                                                <div class="progress-bar {{ $sub['color'] }}" style="width: {{ $sub['score'] ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Capaian & Catatan Ustadz -->
                            <div class="mt-4 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                                <div class="mb-3">
                                    <span class="small fw-bold d-block mb-1" style="color:var(--tpq-text-secondary);">
                                        <i class='bx bx-bookmark-alt text-warning me-1'></i> Capaian Hafalan / Materi Terakhir:
                                    </span>
                                    <div class="p-3 rounded-2" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);color:var(--tpq-text-primary);">
                                        {{ $grade->capaian_hafalan ?: 'Surat An-Naba s/d Al-Muthaffifin (Juz 30)' }}
                                    </div>
                                </div>

                                <div>
                                    <span class="small fw-bold d-block mb-1" style="color:var(--tpq-text-secondary);">
                                        <i class='bx bx-message-rounded-dots text-emerald me-1'></i> Catatan & Pesan Ustadz Pembimbing:
                                    </span>
                                    <div class="p-3 rounded-2 fst-italic" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);color:var(--tpq-text-secondary);">
                                        "{{ $grade->catatan_ustadz ?: 'Alhamdulillah santri menunjukkan perkembangan yang sangat memuaskan. Tingkatkan murajaah hafalan secara istiqomah di rumah.' }}"
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 text-secondary">
                                <i class='bx bx-time fs-1 text-warning mb-2'></i>
                                <p class="mb-0">Rapor nilai untuk santri ini sedang dalam proses evaluasi oleh Ustadz/Admin TPQ.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rekap Kehadiran Santri Card -->
                <div class="tpq-card">
                    <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class='bx bx-calendar-check text-emerald fs-4'></i>
                            <h5 class="text-white fw-bold mb-0">Data Kehadiran Santri</h5>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-1">
                            {{ $attendance->bulan ?? 'Oktober 2026' }}
                        </span>
                    </div>

                    <div class="tpq-card-body">
                        @if($attendance)
                            <div class="row g-3 mb-4">
                                <div class="col-6 col-md-3">
                                    <div class="p-3 rounded-3 text-center" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);">
                                        <span class="text-secondary small d-block">Hadir</span>
                                        <h3 class="text-emerald fw-bold mb-0">{{ $attendance->hadir }}</h3>
                                        <small class="text-secondary" style="font-size:0.7rem;">Pertemuan</small>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="p-3 rounded-3 text-center" style="background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.3);">
                                        <span class="text-secondary small d-block">Sakit</span>
                                        <h3 class="text-info fw-bold mb-0">{{ $attendance->sakit }}</h3>
                                        <small class="text-secondary" style="font-size:0.7rem;">Hari</small>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="p-3 rounded-3 text-center" style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);">
                                        <span class="text-secondary small d-block">Izin</span>
                                        <h3 class="text-warning fw-bold mb-0">{{ $attendance->izin }}</h3>
                                        <small class="text-secondary" style="font-size:0.7rem;">Hari</small>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="p-3 rounded-3 text-center" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);">
                                        <span class="text-secondary small d-block">Alpa</span>
                                        <h3 class="text-danger fw-bold mb-0">{{ $attendance->alpa }}</h3>
                                        <small class="text-secondary" style="font-size:0.7rem;">Hari</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Bar Kehadiran -->
                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-white small fw-bold">Persentase Kehadiran Bulanan</span>
                                    <span class="text-emerald fw-bold">{{ $attendance->persentase_hadir }}%</span>
                                </div>
                                <div class="progress" style="height:10px;background:rgba(255,255,255,0.08);">
                                    <div class="progress-bar bg-emerald" style="width: {{ $attendance->persentase_hadir }}%"></div>
                                </div>
                                <div class="d-flex justify-content-between text-secondary small mt-2" style="font-size:0.75rem;">
                                    <span>Total Agenda: {{ $attendance->total_pertemuan }} Sesi Belajar</span>
                                    <span>Status: {{ $attendance->persentase_hadir >= 85 ? 'Sangat Rajin' : 'Perlu Ditingkatkan' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 text-secondary">
                                <i class='bx bx-calendar fs-1 text-warning mb-2'></i>
                                <p class="mb-0">Data absensi kehadiran bulan ini belum diinput oleh pengurus TPQ.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Status Iuran SPP / Syahriah Santri -->
                <div class="tpq-card mb-4">
                    <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class='bx bx-wallet-alt text-emerald fs-4'></i>
                            <h5 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Status Iuran Syahriah / SPP Santri</h5>
                        </div>
                        <span class="badge rounded-pill px-3 py-1" style="background:rgba(16,185,129,0.18);color:#34d399;border:1px solid rgba(16,185,129,0.3);font-size:0.75rem;">
                            Tahun {{ $currentYear }} • Rp 15.000 / Bulan
                        </span>
                    </div>

                    <div class="tpq-card-body">
                        <!-- Progress Pelunasan -->
                        <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-white small fw-bold">Progress Pelunasan Iuran Tahun {{ $currentYear }}</span>
                                <span class="text-emerald fw-bold">{{ $sppPaidCount }} dari 12 Bulan Lunas (Rp {{ number_format($sppPaidCount * 15000, 0, ',', '.') }})</span>
                            </div>
                            <div class="progress" style="height:10px;background:rgba(255,255,255,0.08);">
                                <div class="progress-bar bg-emerald" style="width: {{ round(($sppPaidCount / 12) * 100) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between text-secondary small mt-2" style="font-size:0.75rem;">
                                <span>Tarif Resmi: Rp 15.000 per anak / bulan</span>
                                <span>{{ 12 - $sppPaidCount }} Bulan Belum Dibayar</span>
                            </div>
                        </div>

                        <!-- Grid 12 Bulan SPP -->
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-2">
                            @php
                                $mNames = [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ];
                            @endphp
                            @foreach($mNames as $mIdx => $mName)
                                @php
                                    $pmt = $mySppPayments->get($mIdx);
                                    $isPaid = $pmt && $pmt->isPaid();
                                @endphp
                                <div class="col">
                                    <div class="p-2 rounded-3 text-center h-100 d-flex flex-column justify-content-between" 
                                         style="background: {{ $isPaid ? 'rgba(16,185,129,0.08)' : 'rgba(255,255,255,0.02)' }};border: 1px solid {{ $isPaid ? 'rgba(16,185,129,0.35)' : 'var(--tpq-border)' }};">
                                        <div>
                                            <div class="fw-semibold text-white small">{{ $mName }}</div>
                                            <div class="font-monospace text-secondary" style="font-size:0.7rem;">Rp 15.000</div>
                                        </div>
                                        <div class="mt-2">
                                            @if($isPaid)
                                                <span class="badge w-100 py-1" style="background:rgba(16,185,129,0.2);color:#34d399;font-size:0.7rem;border:1px solid rgba(16,185,129,0.3);">
                                                    <i class='bx bx-check'></i> Lunas
                                                </span>
                                                @if($pmt)
                                                    <a href="{{ route('santri.spp.receipt', $pmt) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none text-emerald p-0 mt-1 d-block" style="font-size:0.68rem;">
                                                        <i class='bx bx-printer'></i> Kuitansi
                                                    </a>
                                                @endif
                                            @else
                                                <span class="badge w-100 py-1" style="background:rgba(239,68,68,0.12);color:#f87171;font-size:0.7rem;border:1px solid rgba(239,68,68,0.25);">
                                                    Belum Lunas
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 p-2 rounded-2" style="background:rgba(255,255,255,0.02);border:1px dashed var(--tpq-border);">
                            <small class="text-secondary d-block" style="font-size:0.75rem;">
                                <i class='bx bx-info-circle text-info me-1'></i> Pembayaran iuran syahriah dapat dititipkan melalui ananda atau diserahkan langsung secara tunai ke Kantor Sekretariat TPQ Mushalla Al-Muttaqin pada jam belajar.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Data Profil Siswa & Info Kontak TPQ -->
            <div class="col-12 col-lg-4">
                <!-- Data Siswa (Profil) -->
                <div class="tpq-card mb-4">
                    <div class="tpq-card-header">
                        <h6 class="text-white fw-bold mb-0"><i class='bx bx-user-pin text-emerald me-2'></i>Data Siswa (Profil Santri)</h6>
                    </div>
                    <div class="tpq-card-body">
                        <div class="space-y-3 small">
                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Nomor Induk (NIS)</span>
                                <strong class="text-white font-monospace">{{ $student->nis ?? '-' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Nama Lengkap</span>
                                <strong class="text-white">{{ $student->name ?? Auth::user()->name }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Jenis Kelamin</span>
                                <strong class="text-white">{{ $student->gender ?? 'Laki-laki' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Program Belajar</span>
                                <strong class="text-emerald">{{ $student->level ?? 'TPA' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Kelas / Kelompok</span>
                                <strong class="text-white">{{ $student->class ?? 'Halaqah Sore' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">Wali Santri</span>
                                <strong class="text-white">{{ $student->guardian_name ?? 'Wali' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                                <span class="text-secondary">No. WhatsApp</span>
                                <strong class="text-white">{{ $student->phone ?? '-' }}</strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Status</span>
                                <span class="text-emerald fw-bold">{{ $student->status ?? 'Aktif' }}</span>
                            </div>
                        </div>

                        <div class="p-3 rounded-2 mt-4" style="background:rgba(255,255,255,0.02);border:1px dashed var(--tpq-border);">
                            <small class="text-secondary d-block leading-relaxed">
                                <i class='bx bx-info-circle text-warning me-1'></i> Catatan: Akun santri hanya berhak melihat data nilai, kehadiran, dan profil sendiri. Untuk perubahan data, silakan hubungi admin TPQ.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Hubungi Ustadz / Admin TPQ -->
                <div class="tpq-card">
                    <div class="tpq-card-header">
                        <h6 class="text-white fw-bold mb-0"><i class='bx bxl-whatsapp text-emerald me-2'></i>Bantuan & Informasi TPQ</h6>
                    </div>
                    <div class="tpq-card-body">
                        <p class="text-secondary small leading-relaxed mb-3">
                            Ada pertanyaan terkait nilai, kegiatan TPQ, atau ujian kenaikan tingkat? Hubungi Ustadz/Admin sekretariat TPQ Mushalla Al-Muttaqin:
                        </p>
                        <a href="https://wa.me/6281234567890?text=Assalamu'alaikum%20Admin%20TPQ,%20saya%20wali%20santri%20dari%20{{ urlencode($studentName) }}" target="_blank" class="btn btn-sm btn-tpq-primary w-100 py-2">
                            <i class='bx bxl-whatsapp fs-5'></i> Hubungi Admin via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Bootstrap Bundle JS & Theme Switcher -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
