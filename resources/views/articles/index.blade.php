@extends('layouts.app')

@section('title', 'Kabar, Cerita & Dokumentasi TPQ • TPQ Mushalla Al-Muttaqin')
@section('description', 'Kumpulan kisah sejarah, dokumentasi kegiatan santri, prestasi hafalan, dan kabar terkini dari TPQ Mushalla Al-Muttaqin.')

@section('content')
<!-- Hero Section -->
<section class="py-5 position-relative overflow-hidden" style="background:linear-gradient(180deg, rgba(6,11,20,0.8) 0%, rgba(12,20,36,0.5) 100%);">
    <div class="container py-lg-4 text-center">
        <span class="brand-badge mb-3 d-inline-block">Kilas Balik & Dokumentasi</span>
        <h1 class="display-5 fw-bold text-white mb-3" style="letter-spacing:-0.02em;">
            Kabar, Cerita & Sejarah <span class="text-emerald">TPQ Mushalla Al-Muttaqin</span>
        </h1>
        <p class="text-secondary lead max-w-2xl mx-auto mb-4" style="font-size:1.08rem;max-width:680px;">
            Menelusuri jejak langkah pembinaan Al-Qur'an, rekaman momen kegiatan santri, dan kisah-kisah penuh hikmah dari lingkungan mushalla kami.
        </p>

        <!-- Search Bar -->
        <div class="max-w-xl mx-auto" style="max-width:540px;">
            <form action="{{ route('articles.index') }}" method="GET" class="d-flex gap-2">
                @if($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                        <i class='bx bx-search fs-5'></i>
                    </span>
                    <input type="text" name="q" class="form-control tpq-form-control py-2" placeholder="Cari judul cerita atau topik kegiatan..." value="{{ $search }}">
                </div>
                <button type="submit" class="btn btn-tpq-primary px-4">
                    Cari
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Category Pills Navigation -->
<section class="py-3 border-bottom border-top" style="border-color:var(--tpq-border)!important;background:rgba(0,0,0,0.15);">
    <div class="container">
        <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 pb-md-0 scrollbar-none" style="white-space:nowrap;">
            <a href="{{ route('articles.index') }}" class="btn btn-sm {{ empty($activeCategory) ? 'btn-tpq-primary' : 'btn-tpq-outline' }} rounded-pill px-3 py-1">
                Semua Cerita <span class="badge rounded-pill bg-dark ms-1">{{ $totalPublished }}</span>
            </a>
            @foreach($categoriesWithCounts as $cat => $count)
                @php
                    $isActive = $activeCategory === $cat;
                @endphp
                <a href="{{ route('articles.index', ['kategori' => $cat]) }}" class="btn btn-sm {{ $isActive ? 'btn-tpq-primary' : 'btn-tpq-outline' }} rounded-pill px-3 py-1">
                    {{ $cat }} <span class="badge rounded-pill bg-dark ms-1">{{ $count }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Main Articles Content Section -->
<section class="py-5">
    <div class="container">
        @if(!empty($search) || !empty($activeCategory))
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="text-white fw-bold mb-0">
                        @if($activeCategory)
                            Kategori: <span class="text-emerald">{{ $activeCategory }}</span>
                        @endif
                        @if($search)
                            @if($activeCategory) • @endif Hasil pencarian: <span class="text-warning">"{{ $search }}"</span>
                        @endif
                    </h5>
                    <span class="badge bg-dark text-secondary border px-2 py-1" style="border-color:var(--tpq-border)!important;">
                        {{ $articles->total() }} cerita ditemukan
                    </span>
                </div>
                <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class='bx bx-reset'></i> Reset Filter
                </a>
            </div>
        @endif

        <!-- Featured Article Banner (Only on page 1 without filters) -->
        @if($featuredArticle)
            <div class="featured-article-card mb-5">
                <div class="row g-0 align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="position-relative h-100 overflow-hidden">
                            <img src="{{ $featuredArticle->cover_image_url }}" alt="{{ $featuredArticle->title }}" class="featured-cover-img">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-emerald-subtle text-emerald px-3 py-2 rounded-pill fw-bold" style="background:rgba(16,185,129,0.9)!important;color:#ffffff!important;box-shadow:0 4px 15px rgba(0,0,0,0.4);">
                                    ⭐ Cerita Pilihan
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 p-4 p-md-5">
                        <div class="mb-3">
                            <span class="{{ $featuredArticle->category_badge_class }}">
                                {{ $featuredArticle->category }}
                            </span>
                            <span class="text-secondary small ms-2">• {{ $featuredArticle->formatted_date }}</span>
                        </div>
                        <h2 class="text-white fw-bold display-6 mb-3" style="font-size:1.75rem;">
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="article-title-link">
                                {{ $featuredArticle->title }}
                            </a>
                        </h2>
                        <p class="text-secondary lead mb-4" style="font-size:1rem;line-height:1.75;">
                            {{ $featuredArticle->clean_excerpt }}
                        </p>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="student-avatar" style="width:36px;height:36px;background:linear-gradient(135deg,#059669,#10b981);font-size:0.8rem;">
                                    TPQ
                                </div>
                                <div>
                                    <span class="d-block text-white fw-medium small">{{ $featuredArticle->author_name }}</span>
                                    <small class="text-secondary">{{ $featuredArticle->reading_time }} • {{ number_format($featuredArticle->views_count, 0, ',', '.') }} pembaca</small>
                                </div>
                            </div>
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="btn btn-tpq-primary d-inline-flex align-items-center gap-2">
                                <span>Baca Selengkapnya</span> <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Grid of Articles -->
        <div class="row g-4 mb-5">
            @forelse($articles as $article)
                <!-- Skip featured article in the first position of page 1 to prevent duplication -->
                @if($featuredArticle && $article->id === $featuredArticle->id && empty($search) && empty($activeCategory))
                    @continue
                @endif
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="article-card">
                        <!-- Cover Image Frame -->
                        <div class="article-cover-wrapper">
                            <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="article-cover-img" loading="lazy">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="{{ $article->category_badge_class }}">
                                    {{ $article->category }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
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

                            <!-- Author & Action Footer -->
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto" style="border-color:var(--tpq-border)!important;">
                                <small class="text-secondary d-flex align-items-center gap-1">
                                    <i class='bx bx-show'></i> {{ number_format($article->views_count, 0, ',', '.') }} dibaca
                                </small>
                                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                                    Baca <i class='bx bx-right-arrow-alt'></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="stat-icon-wrapper icon-gold mx-auto mb-3" style="width:64px;height:64px;">
                        <i class='bx bx-search-alt fs-2'></i>
                    </div>
                    <h4 class="text-white fw-bold mb-2">Tidak Ada Cerita yang Cocok</h4>
                    <p class="text-secondary small mb-4">Coba cari dengan kata kunci lain atau pilih kategori berbeda.</p>
                    <a href="{{ route('articles.index') }}" class="btn btn-tpq-primary btn-sm">
                        <i class='bx bx-reset'></i> Lihat Semua Cerita
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($articles->hasPages())
            <div class="d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
