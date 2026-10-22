@extends('layouts.app')

@section('title', 'Tentang TPQ Mushalla Al-Muttaqin • Profil, Visi & Misi')

@section('content')
<!-- Page Header Banner -->
<section class="py-5 position-relative">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-8">
                <span class="brand-badge mb-2 d-inline-block">Profil Lembaga</span>
                <h1 class="display-6 fw-bold text-white mb-3">
                    Mengenal Lebih Dekat <span class="text-emerald">TPQ Mushalla Al-Muttaqin</span>
                </h1>
                <p class="text-secondary lead mb-0" style="font-size:1.05rem;">
                    Taman Pendidikan Al-Qur'an (TPQ) Mushalla Al-Muttaqin berdedikasi mendidik tunas bangsa dalam mencintai kalamullah, memahami tajwid, dan meneladani akhlak Rasulullah ﷺ.
                </p>
            </div>
            <div class="col-12 col-lg-4 text-lg-end">
                <a href="{{ route('tpq.students.create') }}" class="btn btn-tpq-primary btn-lg">
                    <i class='bx bx-user-plus'></i> Daftar Santri Baru
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi Section -->
<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <!-- Visi Card -->
            <div class="col-12 col-lg-5">
                <div class="tpq-card h-100 p-4 p-md-5 d-flex flex-column" style="background:linear-gradient(135deg,rgba(6,78,59,0.35),rgba(15,28,48,0.9));border-color:rgba(16,185,129,0.3);">
                    <div class="stat-icon-wrapper icon-gold mb-4">
                        <i class='bx bx-bulb'></i>
                    </div>
                    <span class="text-warning fw-bold text-uppercase tracking-wider small mb-2 d-block">Visi Utama Kami</span>
                    <h3 class="text-white fw-bold mb-3">Generasi Qur'ani yang Beradab & Tartil</h3>
                    <p class="text-secondary lead mb-0" style="font-size:1.05rem;line-height:1.75;">
                        "Terwujudnya generasi santri yang fasih membaca Al-Qur'an secara tartil, memiliki kecintaan menghafal kalamullah, serta berakhlak mulia sebagai teladan di keluarga dan masyarakat."
                    </p>
                </div>
            </div>

            <!-- Misi Card -->
            <div class="col-12 col-lg-7">
                <div class="tpq-card h-100 p-4 p-md-5">
                    <span class="brand-badge mb-2 d-inline-block">Langkah Strategis</span>
                    <h3 class="text-white fw-bold mb-4">Misi Pembinaan TPQ Mushalla Al-Muttaqin</h3>
                    
                    <div class="space-y-4">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-emerald" style="width:40px;height:40px;">
                                <span class="fw-bold fs-6">1</span>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Metode Tartil yang Menyenangkan</h6>
                                <p class="text-secondary small mb-0">Menyelenggarakan pembelajaran baca tulis Al-Qur'an dengan kaidah tajwid yang benar dan ramah anak.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-3">
                            <div class="stat-icon-wrapper icon-cyan" style="width:40px;height:40px;">
                                <span class="fw-bold fs-6">2</span>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Bimbingan Tahfidz Bertahap</h6>
                                <p class="text-secondary small mb-0">Membimbing hafalan surat-surat Juz 'Amma dan doa harian dengan mutaba'ah hafalan yang mutqin.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-3">
                            <div class="stat-icon-wrapper icon-purple" style="width:40px;height:40px;">
                                <span class="fw-bold fs-6">3</span>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Penanaman Adab & Karakter Islami</h6>
                                <p class="text-secondary small mb-0">Membiasakan shalat berjamaah, berbakti kepada orang tua, menghormati guru, dan sopan santun sehari-hari.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-3">
                            <div class="stat-icon-wrapper icon-gold" style="width:40px;height:40px;">
                                <span class="fw-bold fs-6">4</span>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Manajemen Administrasi Digital Terpadu</h6>
                                <p class="text-secondary small mb-0">Menyediakan sistem informasi santri yang tertata rapi untuk kemudahan pengurus dan transparansi wali murid.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai Budaya Belajar Section -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="brand-badge mb-2 d-inline-block">Fondasi Pembinaan</span>
            <h3 class="text-white fw-bold display-6 mb-2">5 Nilai Luhur TPQ Mushalla Al-Muttaqin</h3>
            <p class="text-secondary small">Prinsip dasar yang diinternalisasikan ke dalam jiwa setiap santri dan tenaga pengajar.</p>
        </div>

        <div class="row g-3">
            @php
                $values = [
                    ['icon' => 'bx-book-heart', 'title' => 'Mahabbah Qur\'an', 'desc' => 'Menumbuhkan rasa cinta dan rindu membaca Al-Qur\'an setiap hari.'],
                    ['icon' => 'bx-badge-check', 'title' => 'Tartil & Tajwid', 'desc' => 'Menjaga kemurnian makhraj dan kaidah bacaan sesuai sunnah.'],
                    ['icon' => 'bx-heart', 'title' => 'Akhlakul Karimah', 'desc' => 'Menjadikan Al-Qur\'an sebagai cermin perilaku dan budi pekerti luhur.'],
                    ['icon' => 'bx-time-five', 'title' => 'Disiplin & Istiqomah', 'desc' => 'Membiasakan kehadiran tepat waktu dan ketekunan muraja\'ah hafalan.'],
                    ['icon' => 'bx-group', 'title' => 'Ukhuwah Islamiyah', 'desc' => 'Menjalin persaudaraan yang rukun dan tolong-menolong sesama santri.']
                ];
            @endphp

            @foreach($values as $val)
                <div class="col-12 col-md-4 col-lg">
                    <div class="tpq-card p-4 h-100 text-center">
                        <div class="stat-icon-wrapper icon-emerald mx-auto mb-3" style="width:48px;height:48px;">
                            <i class='bx {{ $val['icon'] }} fs-4'></i>
                        </div>
                        <h6 class="text-white fw-bold mb-2">{{ $val['title'] }}</h6>
                        <small class="text-secondary leading-relaxed d-block">{{ $val['desc'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Fasilitas Belajar Section -->
<section class="py-5" style="background:rgba(12,20,36,0.3);">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-12 col-lg-6">
                <span class="brand-badge mb-2 d-inline-block">Sarana & Prasarana</span>
                <h3 class="text-white fw-bold display-6 mb-3">Fasilitas Penunjang Belajar</h3>
                <p class="text-secondary small leading-relaxed mb-4">
                    Kenyamanan dan ketenangan belajar santri adalah prioritas kami. Ruang belajar dirancang bersih, tertata, dan sarat dengan nuansa islami yang menyenangkan.
                </p>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);">
                            <i class='bx bx-wind text-emerald fs-3 mb-2 d-block'></i>
                            <h6 class="text-white fw-bold mb-1 small">Ruang Kelas Nyaman</h6>
                            <small class="text-secondary">Sejuk, terang, dan meja rehal kayu bersih.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);">
                            <i class='bx bx-book-reader text-warning fs-3 mb-2 d-block'></i>
                            <h6 class="text-white fw-bold mb-1 small">Perpustakaan Santri</h6>
                            <small class="text-secondary">Koleksi kisah nabi & komik adab islami.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);">
                            <i class='bx bx-desktop text-info fs-3 mb-2 d-block'></i>
                            <h6 class="text-white fw-bold mb-1 small">Media Audio-Visual</h6>
                            <small class="text-secondary">Peraga makhraj hijaiyah interaktif.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.03);border:1px solid var(--tpq-border);">
                            <i class='bx bx-check-shield text-emerald fs-3 mb-2 d-block'></i>
                            <h6 class="text-white fw-bold mb-1 small">Area Aman & Terbuka</h6>
                            <small class="text-secondary">Pengawasan asatidz selama jam TPQ.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="tpq-card p-4 p-md-5">
                    <h5 class="text-white fw-bold mb-3"><i class='bx bx-calendar text-emerald me-2'></i>Informasi Administrasi Santri</h5>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Seluruh arsip santri dikelola secara profesional menggunakan Sistem Informasi Manajemen TPQ Mushalla Al-Muttaqin untuk mempermudah mutasi kelas dan rekapitulasi capaian santri.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tpq.students') }}" class="btn btn-tpq-primary">
                            <i class='bx bx-group'></i> Cek Data Santri Aktif
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-tpq-outline">
                            <i class='bx bx-envelope'></i> Kontak Pengurus
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
