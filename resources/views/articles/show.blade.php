@extends('layouts.app')

@section('title', $article->title . ' • TPQ Mushalla Al-Muttaqin')
@section('description', $article->clean_excerpt)

@section('content')
<!-- Article Reading Container -->
<article class="py-5">
    <div class="container">
        <!-- Top Breadcrumb & Back Link -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}" class="text-secondary text-decoration-none">Cerita & Dokumentasi</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($article->title, 35) }}</li>
                </ol>
            </nav>
            <a href="{{ route('articles.index') }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                <i class='bx bx-arrow-back'></i> Kembali ke Semua Cerita
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">
                <!-- Article Header -->
                <header class="mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="{{ $article->category_badge_class }}">
                            {{ $article->category }}
                        </span>
                        <span class="text-secondary small">•</span>
                        <span class="text-secondary small"><i class='bx bx-calendar me-1'></i> {{ $article->formatted_date }}</span>
                        <span class="text-secondary small">•</span>
                        <span class="text-secondary small"><i class='bx bx-time me-1'></i> {{ $article->reading_time }}</span>
                        <span class="text-secondary small">•</span>
                        <span class="text-secondary small"><i class='bx bx-show me-1'></i> {{ number_format($article->views_count, 0, ',', '.') }} kali dibaca</span>
                    </div>

                    <h1 class="display-6 fw-bold text-white mb-3" style="line-height:1.3;letter-spacing:-0.01em;">
                        {{ $article->title }}
                    </h1>

                    @if($article->excerpt)
                        <p class="text-secondary lead mb-4 fst-italic" style="font-size:1.15rem;border-left:3px solid #10b981;padding-left:1rem;">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    <!-- Author Bar -->
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border" style="background:rgba(255,255,255,0.02);border-color:var(--tpq-border)!important;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="student-avatar" style="width:44px;height:44px;background:linear-gradient(135deg,#059669,#10b981);font-size:0.9rem;">
                                TPQ
                            </div>
                            <div>
                                <span class="d-block text-white fw-bold small">{{ $article->author_name }}</span>
                                <small class="text-secondary">Pengurus TPQ Mushalla Al-Muttaqin</small>
                            </div>
                        </div>

                        <!-- Top Quick Share Button -->
                        @php
                            $shareText = urlencode($article->title . "\n\nBaca cerita selengkapnya di TPQ Mushalla Al-Muttaqin:\n" . url()->current());
                        @endphp
                        <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" title="Bagikan ke WhatsApp">
                            <i class='bx bxl-whatsapp fs-5'></i> <span class="d-none d-sm-inline">Bagikan</span>
                        </a>
                    </div>
                </header>

                <!-- High-Res Cover Image -->
                <div class="rounded-4 overflow-hidden shadow-2xl border mb-5" style="border-color:rgba(16,185,129,0.3);box-shadow:0 25px 60px rgba(0,0,0,0.6);">
                    <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="img-fluid w-100" style="max-height:520px;object-fit:cover;">
                </div>

                <!-- Main Content Body -->
                <div class="article-content-body mb-5">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- Share Bar & Action Footer -->
                <div class="p-4 rounded-4 border mb-5" style="background:rgba(16,185,129,0.05);border-color:rgba(16,185,129,0.25)!important;">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h6 class="text-white fw-bold mb-1"><i class='bx bx-share-alt text-emerald me-1'></i> Sebarkan Kebaikan & Inspirasi</h6>
                            <small class="text-secondary">Bagikan artikel atau dokumentasi ini kepada sanak keluarga dan wali santri lainnya.</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" class="btn btn-success d-inline-flex align-items-center gap-2 px-3 py-2">
                                <i class='bx bxl-whatsapp fs-5'></i> Kirim ke WhatsApp
                            </a>
                            <button type="button" class="btn btn-tpq-outline d-inline-flex align-items-center gap-2 px-3 py-2" onclick="copyCurrentLink(this)">
                                <i class='bx bx-copy'></i> <span>Salin Tautan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Registration CTA Banner inside Article -->
                <div class="tpq-card p-4 p-md-5 text-center mb-5" style="background:linear-gradient(135deg,rgba(6,78,59,0.3) 0%,rgba(15,28,48,0.9) 100%);border-color:var(--tpq-border-emerald);">
                    <div class="stat-icon-wrapper icon-gold mx-auto mb-3" style="width:52px;height:52px;">
                        <i class='bx bx-book-reader fs-3'></i>
                    </div>
                    <h4 class="text-white fw-bold mb-2">Ingin Buah Hati Anda Belajar Al-Qur'an Bersama Kami?</h4>
                    <p class="text-secondary small max-w-xl mx-auto mb-4" style="max-width:540px;">
                        Pendaftaran santri baru TPQ Mushalla Al-Muttaqin terbuka sepanjang tahun untuk program TPA Iqro dasar, Tahsin Tartil Tajwid, dan Tahfidz Juz 'Amma.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('register') }}" class="btn btn-tpq-gold px-4 py-2">
                            <i class='bx bx-user-plus'></i> Daftar Jadi Santri
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-tpq-outline px-4 py-2">
                            <i class='bx bxl-whatsapp'></i> Hubungi Pengurus
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related / Latest Articles Section -->
        @if($relatedArticles->count() > 0)
            <div class="pt-5 border-top" style="border-color:var(--tpq-border)!important;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="brand-badge mb-1 d-inline-block">Rekomendasi Cerita</span>
                        <h3 class="text-white fw-bold mb-0">Cerita & Kabar Lainnya dari TPQ</h3>
                    </div>
                    <a href="{{ route('articles.index') }}" class="btn btn-sm btn-tpq-outline">
                        Lihat Semua <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach($relatedArticles as $related)
                        <div class="col-12 col-md-4">
                            <article class="article-card h-100">
                                <div class="article-cover-wrapper">
                                    <img src="{{ $related->cover_image_url }}" alt="{{ $related->title }}" class="article-cover-img" loading="lazy">
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <span class="{{ $related->category_badge_class }}">
                                            {{ $related->category }}
                                        </span>
                                    </div>
                                </div>
                                <div class="article-card-body">
                                    <small class="text-secondary mb-2 d-block">{{ $related->formatted_date }} • {{ $related->reading_time }}</small>
                                    <h6 class="fw-bold mb-2">
                                        <a href="{{ route('articles.show', $related->slug) }}" class="article-title-link">
                                            {{ $related->title }}
                                        </a>
                                    </h6>
                                    <p class="text-secondary small leading-relaxed flex-grow-1 mb-3">
                                        {{ $related->clean_excerpt }}
                                    </p>
                                    <a href="{{ route('articles.show', $related->slug) }}" class="btn btn-sm btn-tpq-outline mt-auto">
                                        Baca Cerita <i class='bx bx-right-arrow-alt'></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>

<!-- Copy Link Feedback Script -->
<script>
    function copyCurrentLink(btn) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = "<i class='bx bx-check text-emerald'></i> <span class='text-emerald'>Tersalin!</span>";
            setTimeout(() => {
                btn.innerHTML = originalHtml;
            }, 2500);
        }).catch(err => {
            alert('Tautan: ' + window.location.href);
        });
    }
</script>
@endsection
