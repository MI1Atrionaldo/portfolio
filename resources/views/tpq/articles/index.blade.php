@extends('layouts.tpq')

@section('title', 'Artikel, Cerita & Dokumentasi TPQ')

@section('content')
<div class="container-fluid px-0">
    <!-- Top Header Breadcrumb & Actions -->
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('tpq.dashboard') }}" class="text-secondary text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Artikel & Cerita</li>
                </ol>
            </nav>
            <h2 class="text-white fw-bold mb-1">Artikel, Cerita Sejarah & Dokumentasi TPQ</h2>
            <p class="text-secondary small mb-0">Kelola publikasi cerita kilas balik, catatan sejarah, kegiatan santri, dan berita resmi TPQ Mushalla Al-Muttaqin.</p>
        </div>
        <div class="tpq-header-actions">
            <a href="{{ route('articles.index') }}" target="_blank" class="btn btn-tpq-outline">
                <i class='bx bx-globe'></i> <span>Lihat di Web Publik</span>
            </a>
            <a href="{{ route('tpq.articles.create') }}" class="btn btn-tpq-primary">
                <i class='bx bx-plus-circle'></i> <span>Tulis Cerita Baru</span>
            </a>
        </div>
    </div>

    <!-- Metric Stat Badges -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="metric-badge-box p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label small">Total Cerita</span>
                    <i class='bx bx-news fs-4 text-emerald'></i>
                </div>
                <h3 class="text-white fw-bold mb-0">{{ $stats['total'] }}</h3>
                <small class="metric-sub">Koleksi artikel dibuat</small>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="metric-badge-box p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label small">Diterbitkan</span>
                    <i class='bx bx-check-circle fs-4 text-emerald'></i>
                </div>
                <h3 class="text-emerald fw-bold mb-0">{{ $stats['published'] }}</h3>
                <small class="metric-sub">Tampil di landing page</small>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="metric-badge-box p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label small">Draf (Disimpan)</span>
                    <i class='bx bx-edit-alt fs-4 text-warning'></i>
                </div>
                <h3 class="text-warning fw-bold mb-0">{{ $stats['draft'] }}</h3>
                <small class="metric-sub">Belum dipublikasikan</small>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="metric-badge-box p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label small">Total Pembaca</span>
                    <i class='bx bx-show fs-4 text-info'></i>
                </div>
                <h3 class="text-info fw-bold mb-0">{{ number_format($stats['views'], 0, ',', '.') }}</h3>
                <small class="metric-sub">Kali artikel dibaca</small>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="tpq-card p-3 p-md-4 mb-4">
        <form action="{{ route('tpq.articles.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                        <i class='bx bx-search'></i>
                    </span>
                    <input type="text" name="search" class="form-control tpq-form-control" placeholder="Cari judul, kata kunci isi, atau penulis..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <select name="category" class="form-select tpq-form-control">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="status" class="form-select tpq-form-control">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Diterbitkan</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-tpq-primary flex-grow-1">
                    <i class='bx bx-filter-alt'></i> Filter
                </button>
                @if(request()->hasAny(['search', 'category', 'status']))
                    <a href="{{ route('tpq.articles.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class='bx bx-reset'></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Articles List Table / Cards -->
    <div class="tpq-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tpq-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 70px;">Sampul</th>
                        <th>Judul & Ringkasan Cerita</th>
                        <th>Kategori</th>
                        <th>Penulis & Rilis</th>
                        <th>Pembaca</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>
                                <div class="rounded-3 overflow-hidden border" style="width: 64px; height: 48px; border-color:var(--tpq-border)!important;">
                                    <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="w-100 h-100 object-fit-cover">
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 440px;">
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="text-white fw-bold text-decoration-none hover-emerald d-block mb-1">
                                        {{ $article->title }}
                                        <i class='bx bx-link-external small text-muted ms-1'></i>
                                    </a>
                                    <p class="text-secondary small mb-0 text-truncate" style="max-width: 420px;">
                                        {{ $article->clean_excerpt }}
                                    </p>
                                </div>
                            </td>
                            <td>
                                <span class="{{ $article->category_badge_class }}">
                                    {{ $article->category }}
                                </span>
                            </td>
                            <td>
                                <span class="d-block text-white small fw-medium">{{ $article->author_name }}</span>
                                <small class="text-secondary">{{ $article->formatted_date }}</small>
                            </td>
                            <td>
                                <span class="badge bg-dark border text-secondary px-2 py-1" style="border-color:var(--tpq-border)!important;">
                                    <i class='bx bx-show me-1'></i> {{ number_format($article->views_count, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('tpq.articles.toggle-publish', $article) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($article->is_published)
                                        <button type="submit" class="btn btn-sm p-1 px-2 rounded-pill d-inline-flex align-items-center gap-1 border-0" style="background:rgba(16,185,129,0.18);color:#34d399;" title="Klik untuk jadikan Draf">
                                            <i class='bx bxs-check-circle'></i> Tayang
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm p-1 px-2 rounded-pill d-inline-flex align-items-center gap-1 border-0" style="background:rgba(245,158,11,0.18);color:#fbbf24;" title="Klik untuk Terbitkan">
                                            <i class='bx bx-time-five'></i> Draf
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary p-1 px-2" title="Lihat Tampilan Publik">
                                        <i class='bx bx-show'></i>
                                    </a>
                                    <a href="{{ route('tpq.articles.edit', $article) }}" class="btn btn-sm btn-tpq-gold p-1 px-2" title="Edit Cerita">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger p-1 px-2" data-bs-toggle="modal" data-bs-target="#deleteArticleModal{{ $article->id }}" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </div>

                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade" id="deleteArticleModal{{ $article->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content tpq-modal-content">
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title text-danger d-flex align-items-center gap-2">
                                                    <i class='bx bx-trash'></i> Hapus Cerita / Artikel
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start py-4">
                                                <p class="text-secondary mb-2">Apakah Anda yakin ingin menghapus artikel berikut?</p>
                                                <div class="p-3 rounded-3 mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);">
                                                    <h6 class="text-white fw-bold mb-1">{{ $article->title }}</h6>
                                                    <small class="text-secondary">Kategori: {{ $article->category }} • Rilis: {{ $article->formatted_date }}</small>
                                                </div>
                                                <small class="text-warning d-block">
                                                    <i class='bx bx-error-circle'></i> File foto sampul juga akan dihapus dari penyimpanan server secara permanen.
                                                </small>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('tpq.articles.destroy', $article) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Ya, Hapus Artikel</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="stat-icon-wrapper icon-gold mx-auto mb-3" style="width: 56px; height: 56px;">
                                    <i class='bx bx-news fs-2'></i>
                                </div>
                                <h5 class="text-white fw-bold mb-1">Belum Ada Cerita atau Artikel</h5>
                                <p class="text-secondary small mb-3">Mulai tulis dokumentasi kegiatan, kisah sejarah berdirinya TPQ, atau prestasi santri.</p>
                                <a href="{{ route('tpq.articles.create') }}" class="btn btn-tpq-primary btn-sm">
                                    <i class='bx bx-plus-circle'></i> Tulis Cerita Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
