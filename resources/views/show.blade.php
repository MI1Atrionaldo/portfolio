@extends('layouts.app')

@section('title', 'Detail Program TPQ • TPQ Mushalla Al-Muttaqin')

@section('content')
<section class="py-5">
    <div class="container py-lg-3">
        <div class="mb-4">
            <a href="{{ route('projects') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 hover-white">
                <i class='bx bx-arrow-back'></i> Kembali ke Program Belajar
            </a>
            <h2 class="text-white fw-bold display-6 mb-2">Kurikulum & Capaian Pembelajaran</h2>
            <p class="text-secondary lead" style="font-size:1.05rem;">Bimbingan terarah agar setiap santri memiliki bacaan Al-Qur'an yang tartil dan hafalan yang mutqin.</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <div class="tpq-card p-4 p-md-5">
                    <span class="brand-badge mb-2 d-inline-block">Standar Pendidikan</span>
                    <h4 class="text-white fw-bold mb-3">Tiga Pilar Utama Pembinaan</h4>
                    
                    <div class="space-y-4">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-wrapper icon-emerald" style="width:44px;height:44px;">
                                <i class='bx bx-check-circle fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Makharijul Huruf & Tajwid</h6>
                                <p class="text-secondary small mb-0">Memastikan ketepatan keluarnya huruf hijaiyah dari pangkal hingga bibir secara murni.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-3">
                            <div class="stat-icon-wrapper icon-cyan" style="width:44px;height:44px;">
                                <i class='bx bx-microphone fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Tartil Berirama Teratur</h6>
                                <p class="text-secondary small mb-0">Membaca dengan tempo tenang, menaati panjang mad, waqaf, dan ghunnah.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-3">
                            <div class="stat-icon-wrapper icon-gold" style="width:44px;height:44px;">
                                <i class='bx bxs-medal fs-4'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Hafalan & Pengamalan Adab</h6>
                                <p class="text-secondary small mb-0">Menghafal surat-surat Juz 'Amma dan mempraktikkannya dalam shalat lima waktu.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <a href="{{ route('tpq.students.create') }}" class="btn btn-tpq-primary me-2">
                            <i class='bx bx-user-plus'></i> Daftar Sekarang
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-tpq-outline">
                            Konsultasi Program
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="tpq-card p-4 p-md-5">
                    <h5 class="text-white fw-bold mb-3"><i class='bx bx-layer text-warning me-2'></i>Program yang Tersedia</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge-program-tpa py-2 px-3 fs-6">Khusus Iqro'</span>
                        <span class="badge-program-quran py-2 px-3 fs-6">Khusus Al-Qur'an</span>
                        <span class="badge-program-tahsin py-2 px-3 fs-6">Tahsin Tartil</span>
                        <span class="badge-program-tahfidz py-2 px-3 fs-6">Tahfidz Santri</span>
                    </div>

                    <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <small class="text-secondary d-block mb-2">Ingin mengecek data santri yang sedang menempuh program ini?</small>
                        <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-tpq-outline w-100">
                            <i class='bx bx-list-ul'></i> Buka Direktori Santri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
