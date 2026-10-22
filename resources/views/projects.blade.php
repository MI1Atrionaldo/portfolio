@extends('layouts.app')

@section('title', 'Program Pembelajaran • TPQ Mushalla Al-Muttaqin')

@section('content')
<!-- Header Banner -->
<section class="py-5 position-relative">
    <div class="container py-lg-3">
        <div class="text-center max-w-3xl mx-auto">
            <span class="brand-badge mb-2 d-inline-block">Kurikulum & Silabus</span>
            <h1 class="display-6 fw-bold text-white mb-3">
                Program Pembelajaran Al-Qur'an TPQ Mushalla Al-Muttaqin
            </h1>
            <p class="text-secondary lead" style="font-size:1.05rem;">
                Kurikulum terstruktur yang memadukan penguasaan makhraj huruf, kaidah tajwid tartil, hafalan Al-Qur'an, serta pembiasaan ibadah praktis.
            </p>
        </div>
    </div>
</section>

<!-- 3 Detailed Program Sections -->
<section class="py-4">
    <div class="container space-y-5">
        <!-- 1. TPA & Iqro' Dasar -->
        <div class="tpq-card p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-7">
                    <span class="badge-program-tpa mb-2"><i class='bx bx-book-open'></i> Jenjang Dasar (Usia 4 - 8 Tahun)</span>
                    <h3 class="text-white fw-bold mb-3">TPA / Iqro' Dasar: Fondasi Membaca Kalamullah</h3>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Program pengenalan huruf hijaiyah tunggal dan sambung dengan metode praktis dan bertahap. Santri diajarkan melafalkan makhraj secara tepat sejak awal agar terhindar dari kekeliruan membaca.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bx-target-lock text-emerald me-1'></i> Target Pembelajaran:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Tuntas membaca buku Iqro' jilid 1 - 6</li>
                                <li>• Hafal 15 Doa Harian & Dzikir Pagi</li>
                                <li>• Mengenal tanda baca fatah, kasrah, dhammah</li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bx-sun text-warning me-1'></i> Praktik Ibadah:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Tata cara wudhu yang sempurna</li>
                                <li>• Gerakan & bacaan shalat fardhu</li>
                                <li>• Adab makan, minum, dan adab kepada guru</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tpq.students', ['level' => 'TPA']) }}" class="btn btn-sm btn-tpq-primary">
                            <i class='bx bx-group'></i> Lihat Santri TPA Terdata
                        </a>
                        <a href="{{ route('tpq.students.create') }}" class="btn btn-sm btn-tpq-outline">
                            Daftar Program Ini
                        </a>
                    </div>
                </div>

                <div class="col-12 col-lg-5 text-center">
                    <div class="p-4 rounded-4" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.25);">
                        <i class='bx bx-book-reader text-emerald mb-3' style="font-size:4rem;"></i>
                        <h5 class="text-white fw-bold mb-1">Metode Praktis & Cepat</h5>
                        <p class="text-secondary small mb-3">Santri rata-rata mampu membaca Al-Qur'an lancar dalam 6-12 bulan bimbingan konsisten.</p>
                        <span class="badge bg-white/10 text-white rounded-pill px-3 py-2">Halaqah Maksimal 10 Santri/Guru</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Tahsin Tartil -->
        <div class="tpq-card p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-5 text-center order-2 order-lg-1">
                    <div class="p-4 rounded-4" style="background:rgba(14,165,233,0.06);border:1px solid rgba(14,165,233,0.25);">
                        <i class='bx bx-microphone text-info mb-3' style="font-size:4rem;"></i>
                        <h5 class="text-white fw-bold mb-1">Tartil Sesuai Sunnah</h5>
                        <p class="text-secondary small mb-3">Bimbingan makhraj dan sifat huruf secara detail untuk menghasilkan bacaan merdu dan fasih.</p>
                        <span class="badge bg-white/10 text-white rounded-pill px-3 py-2">Ujian Kenaikan Berstandar TPQ</span>
                    </div>
                </div>

                <div class="col-12 col-lg-7 order-1 order-lg-2">
                    <span class="badge-program-tahsin mb-2"><i class='bx bx-microphone'></i> Jenjang Lanjutan (Usia 8 - 15 Tahun)</span>
                    <h3 class="text-white fw-bold mb-3">Tahsin Al-Qur'an: Tartil, Tajwid & Fashahah</h3>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Ditujukan bagi santri yang sudah lancar membaca Al-Qur'an namun ingin memantapkan kaidah hukum tajwid, panjang pendek (Mad), ghunnah, serta tempat waqaf (berhenti) dan ibtida' (memulai bacaan).
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bx-book-bookmark text-info me-1'></i> Materi Tajwid:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Hukum Nun Sukun & Tanwin</li>
                                <li>• Hukum Mim Sukun & Idgham</li>
                                <li>• Hukum Alif Lam & Pembagian Mad</li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bx-badge-check text-warning me-1'></i> Output Kelulusan:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Mampu membaca tartil dengan irama teratur</li>
                                <li>• Mengetahui alasan setiap hukum bacaan</li>
                                <li>• Sertifikat kelulusan Tahsin TPQ</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tpq.students', ['level' => 'Tahsin']) }}" class="btn btn-sm btn-tpq-primary">
                            <i class='bx bx-group'></i> Lihat Santri Tahsin Terdata
                        </a>
                        <a href="{{ route('tpq.students.create') }}" class="btn btn-sm btn-tpq-outline">
                            Daftar Program Ini
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Tahfidz Santri -->
        <div class="tpq-card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-7">
                    <span class="badge-program-tahfidz mb-2"><i class='bx bxs-medal'></i> Program Prestasi Santri</span>
                    <h3 class="text-white fw-bold mb-3">Tahfidz Qur'an: Menghafal Juz 'Amma & Surat Pilihan</h3>
                    <p class="text-secondary small leading-relaxed mb-4">
                        Bimbingan intensif menghafal kalamullah dengan metode talaqqi dan muraja'ah berkala. Setiap santri memiliki buku mutaba'ah hafalan pribadi yang dipantau langsung oleh Ustadz pembimbing.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bxs-check-shield text-warning me-1'></i> Target Hafalan:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Hafal mutqin 37 surat di Juz 30</li>
                                <li>• Hafalan Surat Pilihan: Al-Mulk, Yasin, Ar-Rahman</li>
                                <li>• Tasmi' bil ghaib (hafalan tanpa melihat mushaf)</li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="text-white fw-semibold small mb-2"><i class='bx bx-star text-warning me-1'></i> Apresiasi & Wisuda:</h6>
                            <ul class="list-unstyled small text-secondary space-y-1 mb-0">
                                <li>• Wisuda Tahfidz Tahunan TPQ</li>
                                <li>• Piagam penghargaan & medali santri</li>
                                <li>• Kesempatan seleksi musabaqah hifdzil qur'an</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tpq.students', ['level' => 'Tahfidz']) }}" class="btn btn-sm btn-tpq-gold">
                            <i class='bx bx-group'></i> Lihat Santri Tahfidz Terdata
                        </a>
                        <a href="{{ route('tpq.students.create') }}" class="btn btn-sm btn-tpq-outline">
                            Daftar Program Tahfidz
                        </a>
                    </div>
                </div>

                <div class="col-12 col-lg-5 text-center">
                    <div class="p-4 rounded-4" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.25);">
                        <i class='bx bxs-medal text-warning mb-3' style="font-size:4rem;"></i>
                        <h5 class="text-white fw-bold mb-1">Metode Muraja'ah Harian</h5>
                        <p class="text-secondary small mb-3">Menjaga hafalan tetap kuat dengan setoran sabbaq, sabqi, dan manzil secara berkelanjutan.</p>
                        <span class="badge bg-warning/20 text-warning rounded-pill px-3 py-2 border border-warning/30">Target 1 Pekan 1-2 Surat Mutqin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
