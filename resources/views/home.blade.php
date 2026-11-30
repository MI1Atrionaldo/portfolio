@extends('layouts.app')

@section('title', 'Beranda • TPQ Mushalla Al-Muttaqin')

@section('content')
<!-- Hero Section -->
<section class="py-5 position-relative overflow-hidden">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <!-- Left Hero Content -->
            <div class="col-12 col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.3);">
                    <span class="animate-pulse-glow" style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                    <span class="text-emerald small fw-bold">Penerimaan Santri Baru Tahun {{ date('Y') }}/{{ date('Y')+1 }}</span>
                </div>

                <h1 class="display-5 fw-bolder text-white mb-3" style="letter-spacing:-0.02em;line-height:1.2;">
                    Membentuk Generasi <span class="text-emerald font-arabic">Qur'ani</span> yang Cerdas & Berakhlak Mulia
                </h1>

                <p class="text-secondary lead mb-4" style="font-size:1.05rem;line-height:1.75;">
                    Taman Pendidikan Al-Qur'an (TPQ) Mushalla Al-Muttaqin adalah wadah pembinaan baca tulis Al-Qur'an terpadu dengan metode Tartil, bimbingan Tahfidz Juz 'Amma, dan penanaman adab islami sejak usia dini.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('tpq.dashboard') }}" class="btn btn-tpq-primary btn-lg px-4 py-3">
                                <i class='bx bxs-dashboard fs-5'></i>
                                <span>Buka Dashboard Admin</span>
                            </a>
                            <a href="{{ route('tpq.students') }}" class="btn btn-tpq-gold btn-lg px-4 py-3">
                                <i class='bx bx-group fs-5'></i>
                                <span>Kelola Data Santri</span>
                            </a>
                        @else
                            <a href="{{ route('santri.portal') }}" class="btn btn-tpq-primary btn-lg px-4 py-3">
                                <i class='bx bx-book-reader fs-5'></i>
                                <span>Portal Nilai Santri Saya</span>
                            </a>
                            <a href="{{ route('projects') }}" class="btn btn-tpq-outline btn-lg px-4 py-3">
                                <i class='bx bx-book-open fs-5'></i>
                                <span>Program Belajar</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-tpq-gold btn-lg px-4 py-3 shadow">
                            <i class='bx bx-user-plus fs-5'></i>
                            <span>Daftar Jadi Santri</span>
                        </a>

                        <a href="{{ route('login') }}" class="btn btn-tpq-primary btn-lg px-4 py-3">
                            <i class='bx bx-log-in-circle fs-5'></i>
                            <span>Masuk / Login</span>
                        </a>

                        <a href="{{ route('projects') }}" class="btn btn-tpq-outline btn-lg px-4 py-3">
                            <i class='bx bx-book-open fs-5'></i>
                            <span>Program Belajar</span>
                        </a>
                    @endauth
                </div>

                <!-- Quick Key Metrics -->
                <div class="row g-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                    <div class="col-4">
                        <h4 class="text-white fw-bold mb-0">{{ $totalStudents }}+</h4>
                        <small class="text-secondary">Santri Terbina</small>
                    </div>
                    <div class="col-4 border-start border-end px-3" style="border-color:var(--tpq-border)!important;">
                        <h4 class="text-warning fw-bold mb-0">{{ $tahfidzStudents }}+</h4>
                        <small class="text-secondary">Santri Tahfidz</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-emerald fw-bold mb-0">100%</h4>
                        <small class="text-secondary">Metode Tartil</small>
                    </div>
                </div>
            </div>

            <!-- Right Hero Image with Floating Badges -->
            <div class="col-12 col-lg-6">
                <div class="position-relative">
                    <!-- Main Hero Image Frame -->
                    <div class="rounded-4 overflow-hidden shadow-2xl border" style="border-color:rgba(16,185,129,0.3);box-shadow:0 25px 60px rgba(0,0,0,0.6);">
                        <img src="{{ asset('assets/images/hero_tpq.jpg') }}" alt="Santri Belajar Al-Qur'an TPQ Mushalla Al-Muttaqin" class="img-fluid w-100" style="object-fit:cover;max-height:460px;transform:scale(1.01);transition:transform 0.5s ease;">
                    </div>

                    <!-- Floating Card 1: Kurikulum Tartil -->
                    <div class="position-absolute d-none d-sm-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="bottom:-20px;left:-20px;background:rgba(9,15,26,0.92);backdrop-filter:blur(16px);border:1px solid rgba(16,185,129,0.3);max-width:260px;">
                        <div class="stat-icon-wrapper icon-emerald" style="width:44px;height:44px;">
                            <i class='bx bx-check-shield fs-4'></i>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold small">Terstandarisasi TPQ</span>
                            <small class="text-secondary" style="font-size:0.75rem;">Metode Tartil Tilawati/Qiroati</small>
                        </div>
                    </div>

                    <!-- Floating Card 2: Tahfidz Santri -->
                    <div class="position-absolute d-none d-sm-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="top:-15px;right:-15px;background:rgba(9,15,26,0.92);backdrop-filter:blur(16px);border:1px solid rgba(245,158,11,0.3);max-width:240px;">
                        <div class="stat-icon-wrapper icon-gold" style="width:44px;height:44px;">
                            <i class='bx bxs-medal fs-4'></i>
                        </div>
                        <div>
                            <span class="d-block text-white fw-bold small">Tahfidz Juz 'Amma</span>
                            <small class="text-secondary" style="font-size:0.75rem;">Mutaba'ah hafalan berkala</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quranic Ayat Quote Banner -->
<section class="py-4">
    <div class="container">
        <div class="quran-verse-card">
            <p class="quran-arabic-text mb-2">
                وَرَتِّلِ الْقُرْاٰنَ تَرْتِيْلًا
            </p>
            <p class="quran-translation mb-1">
                "Dan bacalah Al-Qur'an itu dengan perlahan-lahan (tartil)."
            </p>
            <small class="text-emerald fw-semibold">— QS. Al-Muzzammil: 4</small>
        </div>
    </div>
</section>

<!-- Program Pembelajaran Section -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="text-center max-w-3xl mx-auto mb-5">
            <span class="brand-badge mb-2 d-inline-block">Kurikulum & Program</span>
            <h2 class="text-white fw-bold display-6 mb-3">Jenjang Pendidikan di TPQ Mushalla Al-Muttaqin</h2>
            <p class="text-secondary lead" style="font-size:1.05rem;">
                Program disusun berjenjang sesuai dengan usia dan kemampuan santri untuk memastikan pemahaman tajwid dan hafalan yang mutqin.
            </p>
        </div>

        <div class="row g-4">
            <!-- Program 1: TPA -->
            <div class="col-12 col-md-4">
                <div class="tpq-card tpq-card-hover h-100 p-4 d-flex flex-column">
                    <div class="stat-icon-wrapper icon-emerald mb-4">
                        <i class='bx bx-book-open'></i>
                    </div>
                    <span class="badge-program-tpa align-self-start mb-2"><i class='bx bx-tag'></i> Tingkat Pemula</span>
                    <h4 class="text-white fw-bold mb-2">TPA / Iqro' Dasar</h4>
                    <p class="text-secondary small leading-relaxed flex-grow-1 mb-4">
                        Mengenalkan huruf hijaiyah, makharijul huruf yang benar, tanda baca harakat, dan menyambung huruf hingga lancar membaca Al-Qur'an.
                    </p>
                    <ul class="list-unstyled small text-secondary space-y-2 mb-4">
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-emerald'></i> Buku Panduan Iqro' jilid 1 - 6</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-emerald'></i> Hafalan Doa Sehari-hari</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-emerald'></i> Praktik Wudhu & Shalat Fardhu</li>
                    </ul>
                    <a href="{{ route('tpq.students', ['level' => 'TPA']) }}" class="btn btn-sm btn-tpq-outline w-100 mt-auto">
                        Lihat Santri TPA ({{ $tpaStudents }})
                    </a>
                </div>
            </div>

            <!-- Program 2: Tahsin -->
            <div class="col-12 col-md-4">
                <div class="tpq-card tpq-card-hover h-100 p-4 d-flex flex-column">
                    <div class="stat-icon-wrapper icon-cyan mb-4">
                        <i class='bx bx-microphone'></i>
                    </div>
                    <span class="badge-program-tahsin align-self-start mb-2"><i class='bx bx-tag'></i> Tingkat Lanjutan</span>
                    <h4 class="text-white fw-bold mb-2">Tahsin & Tartil Tajwid</h4>
                    <p class="text-secondary small leading-relaxed flex-grow-1 mb-4">
                        Penyempurnaan bacaan Al-Qur'an dengan penguasaan hukum tajwid (Nun mati, Mim mati, Mad, Waqaf & Ibtida') secara mendalam.
                    </p>
                    <ul class="list-unstyled small text-secondary space-y-2 mb-4">
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-info'></i> Standar Lagu & Irama Tartil</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-info'></i> Bedah Hukum Tajwid Lengkap</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-info'></i> Ujian Kenaikan Tingkat BKS</li>
                    </ul>
                    <a href="{{ route('tpq.students', ['level' => 'Tahsin']) }}" class="btn btn-sm btn-tpq-outline w-100 mt-auto">
                        Lihat Santri Tahsin ({{ $tahsinStudents }})
                    </a>
                </div>
            </div>

            <!-- Program 3: Tahfidz -->
            <div class="col-12 col-md-4">
                <div class="tpq-card tpq-card-hover h-100 p-4 d-flex flex-column">
                    <div class="stat-icon-wrapper icon-gold mb-4">
                        <i class='bx bxs-medal'></i>
                    </div>
                    <span class="badge-program-tahfidz align-self-start mb-2"><i class='bx bx-tag'></i> Program Unggulan</span>
                    <h4 class="text-white fw-bold mb-2">Tahfidz Qur'an Santri</h4>
                    <p class="text-secondary small leading-relaxed flex-grow-1 mb-4">
                        Bimbingan menghafal Al-Qur'an dimulai dari Juz 30 (Juz 'Amma) dan surat-surat pilihan dengan metode tasmi' dan muraja'ah rutin.
                    </p>
                    <ul class="list-unstyled small text-secondary space-y-2 mb-4">
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-warning'></i> Target Mutaba'ah Mingguan</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-warning'></i> Tasmi' Hafalan di Depan Guru</li>
                        <li class="d-flex align-items-center gap-2"><i class='bx bx-check text-warning'></i> Wisuda & Syahadah Tahfidz</li>
                    </ul>
                    <a href="{{ route('tpq.students', ['level' => 'Tahfidz']) }}" class="btn btn-sm btn-tpq-outline w-100 mt-auto">
                        Lihat Santri Tahfidz ({{ $tahfidzStudents }})
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan & Activities Section -->
<section class="py-5" style="background:rgba(12,20,36,0.4);">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <!-- Left Image -->
            <div class="col-12 col-lg-6">
                <div class="position-relative">
                    <div class="rounded-4 overflow-hidden border shadow-2xl" style="border-color:rgba(245,158,11,0.25);">
                        <img src="{{ asset('assets/images/tpq_activity.jpg') }}" alt="Bimbingan Tahfidz Al-Qur'an Santri" class="img-fluid w-100" style="object-fit:cover;max-height:440px;">
                    </div>
                    <div class="position-absolute bottom-0 end-0 m-3 p-3 rounded-3" style="background:rgba(9,14,24,0.9);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.1);">
                        <span class="d-block text-warning fw-bold small"><i class='bx bx-heart me-1'></i> Suasana Belajar Bahagia</span>
                        <small class="text-secondary">Ustadz & Ustadzah sabar membimbing santri</small>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-12 col-lg-6">
                <span class="brand-badge mb-2 d-inline-block">Mengapa Memilih Kami</span>
                <h2 class="text-white fw-bold display-6 mb-4">Keunggulan Pendidikan di TPQ Mushalla Al-Muttaqin</h2>
                
                <div class="row g-4">
                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-emerald" style="width:44px;height:44px;">
                                <i class='bx bx-user-check fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Pengajar Kompeten</h6>
                                <p class="text-secondary small mb-0">Ustadz & ustadzah berpengalaman, ramah, dan menguasai tajwid bersanad.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-gold" style="width:44px;height:44px;">
                                <i class='bx bx-book-reader fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Metode Interaktif</h6>
                                <p class="text-secondary small mb-0">Pendekatan visual dan keteladanan yang membuat anak gembira membaca Al-Qur'an.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-cyan" style="width:44px;height:44px;">
                                <i class='bx bx-devices fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Sistem Digital Rapi</h6>
                                <p class="text-secondary small mb-0">Pencatatan santri, kelas, dan mutaba'ah dapat diakses melalui portal online.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-purple" style="width:44px;height:44px;">
                                <i class='bx bx-home-heart fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Pendidikan Karakter</h6>
                                <p class="text-secondary small mb-0">Penanaman adab kepada orang tua, guru, teman, dan pembiasaan shalat berjamaah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3">
                    <a href="{{ route('about') }}" class="btn btn-tpq-primary me-2">
                        <span>Pelajari Profil Lengkap</span> <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jadwal & Kegiatan Harian -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="tpq-card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-5">
                    <span class="brand-badge mb-2 d-inline-block">Waktu & Jadwal</span>
                    <h3 class="text-white fw-bold mb-3">Jadwal Kegiatan Belajar TPQ Mushalla Al-Muttaqin</h3>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Kegiatan belajar dibagi menjadi beberapa sesi yang disesuaikan dengan jam pulang sekolah santri agar tidak membebani aktivitas harian.
                    </p>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
                        <i class='bx bx-calendar-check text-emerald fs-2'></i>
                        <div>
                            <span class="d-block text-white fw-bold small">Tahun Ajaran Aktif</span>
                            <small class="text-secondary">Semester Berjalan {{ date('Y') }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <div class="p-4 rounded-3 h-100" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <span class="badge bg-emerald-subtle text-emerald mb-2">Sesi Reguler Sore</span>
                                <h5 class="text-white fw-bold mb-1">Senin s/d Kamis</h5>
                                <p class="text-warning fw-semibold mb-2"><i class='bx bx-time'></i> 15.30 - 17.15 WIB</p>
                                <small class="text-secondary d-block">Materi: Iqro'/Al-Qur'an, Tajwid, Hafalan Doa & Surat Pendek, Shalat Ashar Berjamaah.</small>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="p-4 rounded-3 h-100" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <span class="badge bg-warning-subtle text-warning mb-2">Sesi Khusus Tahfidz</span>
                                <h5 class="text-white fw-bold mb-1">Sabtu Pagi</h5>
                                <p class="text-warning fw-semibold mb-2"><i class='bx bx-time'></i> 08.00 - 10.30 WIB</p>
                                <small class="text-secondary d-block">Materi: Bimbingan intensif hafalan Juz 30, tasmi' hafalan individu, dan muraja'ah massal.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Santri Terdaftar & Transparansi Data -->
<section class="py-5" style="background:rgba(12,20,36,0.3);">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
            <div>
                <span class="brand-badge mb-2 d-inline-block">Transparansi Data</span>
                <h3 class="text-white fw-bold mb-1">Santri yang Sedang Aktif Membina Diri</h3>
                <p class="text-secondary small mb-0">Contoh data santri terdata di sistem informasi TPQ Mushalla Al-Muttaqin.</p>
            </div>
            <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-tpq-primary">
                <span>Lihat Seluruh Santri</span> <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>

        <div class="row g-3">
            @forelse($recentStudents as $student)
                @php
                    $initials = strtoupper(substr($student->name, 0, 2));
                    $isTahfidz = $student->level === 'Tahfidz';
                    $isTahsin = $student->level === 'Tahsin';
                    $isQuran = in_array($student->level, ['Quran', "Al-Qur'an"]);
                    $avatarGradient = $isTahfidz 
                        ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
                        : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' 
                        : ($isQuran ? 'linear-gradient(135deg, #a855f7, #7c3aed)' : 'linear-gradient(135deg, #10b981, #059669)'));
                @endphp
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="tpq-card p-3 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            @if($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="student-avatar object-fit-cover shadow-sm" style="width:40px;height:40px;border-radius:12px;">
                            @else
                                <div class="student-avatar" style="background:{{ $avatarGradient }};">
                                    {{ $initials }}
                                </div>
                            @endif
                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold mb-0 text-truncate">{{ $student->name }}</h6>
                                <small class="text-secondary font-monospace" style="font-size:0.75rem;">{{ $student->nis }}</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color:var(--tpq-border)!important;">
                            <span class="small text-secondary">{{ $student->class ?? 'Kelas Belum Set' }}</span>
                            @if($student->level === 'Tahfidz')
                                <span class="badge-program-tahfidz" style="font-size:0.7rem;padding:0.2rem 0.5rem;">Tahfidz</span>
                            @elseif($student->level === 'Tahsin')
                                <span class="badge-program-tahsin" style="font-size:0.7rem;padding:0.2rem 0.5rem;">Tahsin</span>
                            @elseif(in_array($student->level, ['Quran', "Al-Qur'an"]))
                                <span class="badge-program-quran" style="font-size:0.7rem;padding:0.2rem 0.5rem;">Al-Qur'an</span>
                            @else
                                <span class="badge-program-tpa" style="font-size:0.7rem;padding:0.2rem 0.5rem;">Iqro'</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-secondary">
                    Belum ada data santri yang ditampilkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Kabar, Cerita Sejarah & Dokumentasi Terkini TPQ Section -->
@if(isset($recentArticles) && $recentArticles->count() > 0)
<section class="py-5 position-relative overflow-hidden">
    <div class="container py-lg-3">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">
            <div>
                <span class="brand-badge mb-2 d-inline-block">Kilas Balik & Dokumentasi</span>
                <h2 class="text-white fw-bold display-6 mb-2">Kabar, Cerita & Sejarah TPQ</h2>
                <p class="text-secondary small mb-0">Catatan sejarah berdirinya mushalla, dokumentasi kegiatan santri, dan kisah inspiratif seputar pembinaan Al-Qur'an.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-tpq-primary d-inline-flex align-items-center gap-2">
                <span>Lihat Seluruh Cerita</span> <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($recentArticles as $article)
                <div class="col-12 col-md-4">
                    <article class="article-card h-100">
                        <div class="article-cover-wrapper">
                            <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="article-cover-img" loading="lazy">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="{{ $article->category_badge_class }}">
                                    {{ $article->category }}
                                </span>
                            </div>
                        </div>
                        <div class="article-card-body">
                            <div class="d-flex align-items-center justify-content-between small text-secondary mb-2">
                                <span><i class='bx bx-calendar me-1'></i> {{ $article->formatted_date }}</span>
                                <span><i class='bx bx-time me-1'></i> {{ $article->reading_time }}</span>
                            </div>
                            <h5 class="fw-bold mb-2 flex-grow-0" style="line-height:1.4;">
                                <a href="{{ route('articles.show', $article->slug) }}" class="article-title-link">
                                    {{ $article->title }}
                                </a>
                            </h5>
                            <p class="text-secondary small leading-relaxed flex-grow-1 mb-3">
                                {{ $article->clean_excerpt }}
                            </p>
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto" style="border-color:var(--tpq-border)!important;">
                                <small class="text-secondary d-flex align-items-center gap-1">
                                    <i class='bx bx-show'></i> {{ number_format($article->views_count, 0, ',', '.') }} dibaca
                                </small>
                                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                                    Baca Cerita <i class='bx bx-right-arrow-alt'></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Testimoni Wali Santri -->
<section class="py-5">
    <div class="container py-lg-4">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="brand-badge mb-2 d-inline-block">Kesan & Pengalaman</span>
            <h3 class="text-white fw-bold display-6 mb-2">Apa Kata Orang Tua Santri?</h3>
            <p class="text-secondary small">Kisah inspiratif para wali murid setelah menitipkan buah hatinya belajar di TPQ Mushalla Al-Muttaqin.</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="tpq-card p-4 h-100 d-flex flex-column">
                    <div class="text-warning mb-3">
                        <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                    </div>
                    <p class="text-secondary small fst-italic flex-grow-1 leading-relaxed mb-4">
                        "Alhamdulillah, anak saya yang dulunya malas membaca Iqro sekarang sudah fasih masuk juz 30 dan sangat antusias tiap jam 3 sore untuk berangkat ke TPQ."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <div class="student-avatar" style="width:36px;height:36px;background:linear-gradient(135deg,#059669,#10b981);font-size:0.8rem;">HW</div>
                        <div>
                            <h6 class="text-white fw-bold mb-0 small">H. Hendra Wijaya</h6>
                            <small class="text-secondary" style="font-size:0.75rem;">Wali dari Al-Fatih (Tahfidz)</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="tpq-card p-4 h-100 d-flex flex-column">
                    <div class="text-warning mb-3">
                        <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                    </div>
                    <p class="text-secondary small fst-italic flex-grow-1 leading-relaxed mb-4">
                        "Ustadzahnya sangat telaten dan sabar membimbing tajwid anak perempuan saya. Bacaannya sekarang jauh lebih tartil dan tenang saat shalat."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <div class="student-avatar" style="width:36px;height:36px;background:linear-gradient(135deg,#0ea5e9,#0284c7);font-size:0.8rem;">SA</div>
                        <div>
                            <h6 class="text-white fw-bold mb-0 small">Ibu Siti Aminah</h6>
                            <small class="text-secondary" style="font-size:0.75rem;">Wali dari Aisyah (Tahsin)</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="tpq-card p-4 h-100 d-flex flex-column">
                    <div class="text-warning mb-3">
                        <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                    </div>
                    <p class="text-secondary small fst-italic flex-grow-1 leading-relaxed mb-4">
                        "Sistemnya sangat rapi dan transparan. Wali santri dapat memantau info kegiatan dan perkembangan anak secara berkala. Luar biasa!"
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <div class="student-avatar" style="width:36px;height:36px;background:linear-gradient(135deg,#f59e0b,#d97706);font-size:0.8rem;">RS</div>
                        <div>
                            <h6 class="text-white fw-bold mb-0 small">Bapak Rudi Santoso</h6>
                            <small class="text-secondary" style="font-size:0.75rem;">Wali dari Ibrahim (Tahfidz)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5">
    <div class="container">
        <div class="tpq-hero-panel p-4 p-md-5 text-center position-relative">
            <h2 class="text-white fw-bold display-6 mb-3">
                Mari Tanamkan Cinta Al-Qur'an Sejak Dini
            </h2>
            <p class="text-white-50 lead max-w-2xl mx-auto mb-4" style="font-size:1.05rem;">
                Daftarkan putra-putri tercinta di TPQ Mushalla Al-Muttaqin untuk mendapatkan bimbingan Al-Qur'an yang tartil, terarah, dan penuh kasih sayang.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('tpq.students.create') }}" class="btn btn-tpq-gold btn-lg px-4 py-3">
                    <i class='bx bx-user-plus'></i> Formulir Pendaftaran Online
                </a>
                <a href="https://wa.me/6281234567890?text=Assalamu'alaikum%20Admin%20TPQ%20Mushalla%20Al-Muttaqin,%20saya%20ingin%20bertanya%20seputar%20pendaftaran%20santri%20baru" target="_blank" class="btn btn-tpq-outline btn-lg px-4 py-3 text-white">
                    <i class='bx bxl-whatsapp text-emerald'></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
