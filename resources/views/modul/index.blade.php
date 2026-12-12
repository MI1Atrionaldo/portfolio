@extends('layouts.app')

@section('title', 'Katalog Modul, Buku Panduan & Bank Soal PDF • TPQ Mushalla Al-Muttaqin')

@section('content')
<!-- Hero Header Catalog -->
<section class="py-5 position-relative overflow-hidden" style="background: radial-gradient(circle at top, rgba(168,85,247,0.12) 0%, rgba(10,17,30,0) 70%);">
    <div class="container py-lg-4">
        <div class="text-center max-w-3xl mx-auto mb-4">
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background:rgba(168,85,247,0.12);border:1px solid rgba(168,85,247,0.3);">
                <i class='bx bxs-book-bookmark text-purple'></i>
                <span class="small fw-bold" style="color:#c084fc;">Koleksi Resmi TPQ Mushalla Al-Muttaqin</span>
                @if($promoCount > 0)
                    <span class="badge bg-danger ms-1 px-2 py-0.5 rounded-pill">{{ $promoCount }} Promo Spesial</span>
                @endif
            </div>

            <h1 class="display-5 fw-bolder text-white mb-3" style="letter-spacing:-0.02em;">
                Buku Panduan, Modul & Bank Soal Ujian PDF
            </h1>
            <p class="text-secondary lead mb-4" style="font-size:1.05rem;line-height:1.75;">
                Materi pembelajaran Al-Qur'an terpadu, lembar kerja santri, panduan tajwid tartil, dan bank soal evaluasi semester siap unduh serta cetak.
            </p>

            <!-- Santri Free Access Alert -->
            <div class="p-3 rounded-4 mx-auto text-start d-flex align-items-center gap-3 shadow-lg" style="max-width:680px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.35);">
                <div class="stat-icon-wrapper icon-emerald flex-shrink-0" style="width:48px;height:48px;">
                    <i class='bx bxs-check-shield fs-3'></i>
                </div>
                <div class="flex-grow-1">
                    <span class="d-block text-white fw-bold small">Akses Gratis 100% untuk Santri Resmi</span>
                    <small class="text-secondary" style="font-size:0.82rem;">
                        Seluruh santri aktif TPQ Mushalla Al-Muttaqin dapat langsung mengunduh dan membaca materi secara cuma-cuma setelah masuk ke portal santri.
                    </small>
                </div>
                @auth
                    @if(Auth::user()->isSantri() || Auth::user()->isAdmin())
                        <span class="badge bg-emerald-subtle text-emerald px-3 py-2 flex-shrink-0">
                            <i class='bx bx-check-double'></i> Akun Santri Aktif
                        </span>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-tpq-primary flex-shrink-0">
                        <i class='bx bx-log-in-circle'></i> Masuk Santri
                    </a>
                @endauth
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="tpq-card p-3 p-md-4 mt-4 shadow-xl">
            <form action="{{ route('modul.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text border-0" style="background:rgba(15,23,42,0.8);color:#94a3b8;">
                            <i class='bx bx-search fs-5'></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-tpq border-0" placeholder="Cari judul modul, bank soal, tajwid...">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <select name="category" class="form-select form-control-tpq border-0">
                        <option value="">-- Semua Kategori Materi --</option>
                        <option value="Bank Soal & Ujian" {{ request('category') == 'Bank Soal & Ujian' ? 'selected' : '' }}>📝 Bank Soal & Ujian</option>
                        <option value="Modul Panduan Santri" {{ request('category') == 'Modul Panduan Santri' ? 'selected' : '' }}>📘 Modul Panduan Santri</option>
                        <option value="Buku Iqro & Tajwid" {{ request('category') == 'Buku Iqro & Tajwid' ? 'selected' : '' }}>📖 Buku Iqro & Tajwid</option>
                        <option value="Kurikulum & Materi" {{ request('category') == 'Kurikulum & Materi' ? 'selected' : '' }}>📑 Kurikulum & Materi</option>
                        <option value="Fiqih & Ibadah" {{ request('category') == 'Fiqih & Ibadah' ? 'selected' : '' }}>🕌 Fiqih & Ibadah</option>
                        <option value="Hadits & Doa" {{ request('category') == 'Hadits & Doa' ? 'selected' : '' }}>🤲 Hadits & Doa</option>
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-tpq-primary flex-grow-1">
                        <i class='bx bx-filter-alt'></i> Saring
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('modul.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class='bx bx-reset'></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Product List Section -->
<section class="py-5">
    <div class="container">
        @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="tpq-card tpq-card-hover h-100 d-flex flex-column overflow-hidden position-relative">
                            <!-- Cover Header -->
                            <div class="position-relative overflow-hidden" style="height:210px;background:rgba(15,23,42,0.85);">
                                @if($item->cover_image)
                                    <img src="{{ $item->cover_url }}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background:linear-gradient(135deg, rgba(168,85,247,0.18), rgba(15,23,42,0.95));">
                                        <i class='bx bxs-file-pdf display-2 text-warning mb-2' style="opacity:0.85;"></i>
                                        <span class="badge bg-purple-subtle text-purple">{{ $item->category }}</span>
                                    </div>
                                @endif

                                <!-- Promo Badge -->
                                @if($item->discount_percentage)
                                    <div class="position-absolute top-0 end-0 m-3 badge bg-danger text-white shadow-lg fw-bold px-2.5 py-1.5" style="border-radius:8px;">
                                        HEMAT {{ $item->discount_percentage }}%
                                    </div>
                                @endif

                                <!-- Category Badge -->
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge" style="background:rgba(9,15,26,0.85);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.1);color:#e2e8f0;font-size:0.75rem;">
                                        <i class='bx bx-bookmark me-1 text-purple'></i> {{ $item->category }}
                                    </span>
                                </div>

                                <!-- Free for santri badge -->
                                @if($item->is_free_for_santri)
                                    <div class="position-absolute bottom-0 start-0 m-3">
                                        <span class="badge bg-emerald-subtle text-emerald" style="border:1px solid rgba(16,185,129,0.3);font-size:0.72rem;">
                                            <i class='bx bx-check-circle me-1'></i> Gratis Santri
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Body -->
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between small text-secondary mb-2">
                                    <span><i class='bx bx-layer me-1'></i> Level {{ $item->level }}</span>
                                    @if($item->total_pages)
                                        <span><i class='bx bx-file-blank me-1'></i> {{ $item->total_pages }} Hal</span>
                                    @endif
                                </div>

                                <h5 class="text-white fw-bold mb-2 leading-snug">
                                    <a href="{{ route('modul.show', $item->id) }}" class="text-white text-decoration-none hover-emerald">
                                        {{ $item->title }}
                                    </a>
                                </h5>

                                <p class="text-secondary small leading-relaxed flex-grow-1 mb-3">
                                    {{ Str::limit($item->summary ?? $item->description, 110) }}
                                </p>

                                <!-- Price Footer -->
                                <div class="pt-3 border-top mt-auto" style="border-color:var(--tpq-border)!important;">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div>
                                            @if($item->is_for_sale)
                                                @if($item->promo_price && $item->promo_price < $item->price)
                                                    <span class="text-secondary small text-decoration-line-through d-block" style="font-size:0.8rem;">
                                                        {{ $item->formatted_price }}
                                                    </span>
                                                    <span class="text-warning fw-bold fs-5 font-monospace">
                                                        {{ $item->formatted_promo_price }}
                                                    </span>
                                                @else
                                                    <span class="text-white fw-bold fs-5 font-monospace">
                                                        {{ $item->formatted_price }}
                                                    </span>
                                                @endif
                                            @else
                                                <span class="badge bg-emerald-subtle text-emerald fs-6 px-3 py-1">Gratis</span>
                                            @endif
                                        </div>

                                        <div class="text-end">
                                            @if($item->download_count > 0)
                                                <small class="text-secondary d-block" style="font-size:0.75rem;">
                                                    <i class='bx bx-download me-1'></i>{{ $item->download_count }} diunduh
                                                </small>
                                            @endif
                                            <small class="badge bg-dark text-secondary border" style="border-color:var(--tpq-border)!important;font-size:0.7rem;">
                                                Format PDF
                                            </small>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <a href="{{ route('modul.show', $item->id) }}" class="btn btn-tpq-primary btn-sm d-flex align-items-center justify-content-center gap-2">
                                            <span>Lihat Modul & Beli</span>
                                            <i class='bx bx-right-arrow-alt'></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="tpq-card p-5 text-center my-4">
                <i class='bx bx-book-open display-1 text-secondary opacity-50 mb-3'></i>
                <h4 class="text-white fw-bold mb-2">Belum Ada Materi Ditemukan</h4>
                <p class="text-secondary small max-w-md mx-auto mb-4">
                    Belum ada modul atau bank soal yang sesuai dengan kriteria pencarian Anda. Silakan coba kata kunci lain atau lihat seluruh katalog.
                </p>
                <a href="{{ route('modul.index') }}" class="btn btn-tpq-primary">
                    <i class='bx bx-refresh'></i> Tampilkan Semua Modul
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Features Info Section -->
<section class="py-5" style="background:rgba(12,20,36,0.5);">
    <div class="container py-lg-3">
        <div class="row g-4 text-center">
            <div class="col-12 col-md-4">
                <div class="p-4 rounded-3 h-100" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <div class="stat-icon-wrapper icon-emerald mx-auto mb-3" style="width:52px;height:52px;">
                        <i class='bx bxs-check-shield fs-3'></i>
                    </div>
                    <h5 class="text-white fw-bold mb-2">Kurikulum Terstandar Tartil</h5>
                    <p class="text-secondary small mb-0">Materi disusun langsung oleh pengasuh & ustadz TPQ Mushalla Al-Muttaqin mengacu pada pedoman tartil dan tajwid mutqin.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-4 rounded-3 h-100" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <div class="stat-icon-wrapper icon-gold mx-auto mb-3" style="width:52px;height:52px;">
                        <i class='bx bxs-file-pdf fs-3'></i>
                    </div>
                    <h5 class="text-white fw-bold mb-2">PDF High Quality & Siap Cetak</h5>
                    <p class="text-secondary small mb-0">Tata letak rapi, font hijaiyah jernih dengan harakat jelas, nyaman dibaca di smartphone atau dicetak ukuran A4/A5.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-4 rounded-3 h-100" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <div class="stat-icon-wrapper icon-cyan mx-auto mb-3" style="width:52px;height:52px;">
                        <i class='bx bxs-donate-heart fs-3'></i>
                    </div>
                    <h5 class="text-white fw-bold mb-2">Infaq Bernilai Jariyah</h5>
                    <p class="text-secondary small mb-0">Hasil infaq penjualan modul digunakan sepenuhnya untuk operasional dakwah TPQ dan beasiswa belajar santri yatim dhuafa.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
