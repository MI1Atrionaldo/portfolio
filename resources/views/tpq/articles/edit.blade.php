@extends('layouts.tpq')

@section('title', 'Edit Cerita: ' . $article->title)

@section('content')
<div class="container-fluid px-0">
    <!-- Breadcrumb & Title -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('tpq.dashboard') }}" class="text-secondary text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tpq.articles.index') }}" class="text-secondary text-decoration-none">Artikel & Cerita</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Edit Cerita</li>
                </ol>
            </nav>
            <h2 class="text-white fw-bold mb-1">Perbarui Cerita & Dokumentasi</h2>
            <p class="text-secondary small mb-0">Ubah teks, ganti foto sampul, atau perbarui status tayang cerita ini.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="btn btn-tpq-outline d-inline-flex align-items-center gap-2">
                <i class='bx bx-show'></i> Lihat di Web
            </a>
            <a href="{{ route('tpq.articles.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class='bx bx-arrow-back'></i> Kembali
            </a>
        </div>
    </div>

    <!-- Main Edit Form Card -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="tpq-card p-4 p-md-5">
                <form action="{{ route('tpq.articles.update', $article) }}" method="POST" enctype="multipart/form-data" id="articleEditForm">
                    @csrf
                    @method('PUT')

                    <!-- Judul Artikel -->
                    <div class="mb-4">
                        <label for="articleTitle" class="tpq-form-label">
                            Judul Cerita / Artikel <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="articleTitle" name="title" class="form-control tpq-form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-secondary d-block mt-1 font-monospace" style="font-size:0.75rem;">
                            Tautan URL: /artikel/{{ $article->slug }}
                        </small>
                    </div>

                    <!-- Kategori & Status Row -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="articleCategory" class="tpq-form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select id="articleCategory" name="category" class="form-select tpq-form-control @error('category') is-invalid @enderror" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $article->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="tpq-form-label">Status Publikasi</label>
                            <div class="p-2 px-3 rounded-3 mt-1 d-flex align-items-center justify-content-between" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <label class="form-check-label text-white small" for="publishToggle">
                                    <span class="fw-semibold">Tayang di Web Publik</span>
                                    <small class="text-secondary d-block" style="font-size:0.75rem;">
                                        {{ $article->is_published ? 'Saat ini sedang tayang' : 'Saat ini tersimpan sebagai draf' }}
                                    </small>
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="publishToggle" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Singkat (Excerpt) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label for="articleExcerpt" class="tpq-form-label">
                                Ringkasan Singkat / Cuplikan (Opsional)
                            </label>
                            <small class="text-secondary" id="excerptCharCount">0 / 250</small>
                        </div>
                        <textarea id="articleExcerpt" name="excerpt" rows="2" class="form-control tpq-form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Isi Lengkap Cerita / Konten -->
                    <div class="mb-4">
                        <label for="articleContent" class="tpq-form-label">
                            Isi Cerita & Penjelasan Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea id="articleContent" name="content" rows="14" class="form-control tpq-form-control @error('content') is-invalid @enderror" style="line-height:1.75;font-size:1rem;" required>{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <a href="{{ route('tpq.articles.index') }}" class="btn btn-outline-secondary px-4 py-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-tpq-primary btn-lg px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class='bx bx-check-circle fs-5'></i> Simpan Perubahan Cerita
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Foto Sampul Upload Card -->
        <div class="col-12 col-lg-4">
            <div class="tpq-card p-4 sticky-top" style="top: 2rem;">
                <h5 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class='bx bx-image text-emerald fs-4'></i> Foto Sampul Saat Ini
                </h5>

                <!-- Cover Preview Box -->
                <div class="rounded-3 overflow-hidden border mb-3 position-relative" style="background:#090f1a;aspect-ratio:16/9;border-color:var(--tpq-border)!important;">
                    <img id="coverPreview" src="{{ $article->cover_image_url }}" alt="Preview Foto Sampul" class="w-100 h-100 object-fit-cover">
                    @if($article->cover_image)
                        <div class="position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded bg-dark small text-emerald" style="font-size:0.75rem;background:rgba(0,0,0,0.7)!important;">
                            <i class='bx bx-check'></i> Foto Khusus
                        </div>
                    @else
                        <div class="position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded bg-dark small text-secondary" style="font-size:0.75rem;background:rgba(0,0,0,0.7)!important;">
                            Default Foto TPQ
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="coverImageInput" class="btn btn-tpq-outline w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class='bx bx-refresh'></i> Ganti File Foto Baru
                    </label>
                    <input type="file" id="coverImageInput" name="cover_image" form="articleEditForm" class="d-none @error('cover_image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    @error('cover_image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                @if($article->cover_image)
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="removeCoverCheck" form="articleEditForm">
                        <label class="form-check-label text-danger small" for="removeCoverCheck">
                            Hapus foto ini (kembali ke foto default TPQ)
                        </label>
                    </div>
                @endif

                <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <div class="d-flex justify-content-between small text-secondary mb-1">
                        <span>Penulis:</span>
                        <strong class="text-white">{{ $article->author_name }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary mb-1">
                        <span>Dibuat:</span>
                        <span class="text-white">{{ $article->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary mb-1">
                        <span>Total Pembaca:</span>
                        <span class="text-info fw-bold">{{ number_format($article->views_count, 0, ',', '.') }} kali</span>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary">
                        <span>Estimasi Baca:</span>
                        <span class="text-warning">{{ $article->reading_time }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const coverInput = document.getElementById('coverImageInput');
        const coverPreview = document.getElementById('coverPreview');
        const excerptInput = document.getElementById('articleExcerpt');
        const excerptCharCount = document.getElementById('excerptCharCount');

        // Real-time photo preview
        if (coverInput && coverPreview) {
            coverInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        coverPreview.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Excerpt character counter
        if (excerptInput && excerptCharCount) {
            const updateCount = () => {
                const len = excerptInput.value.length;
                excerptCharCount.textContent = `${len} / 250`;
                excerptCharCount.style.color = len > 250 ? '#f87171' : 'var(--tpq-text-muted)';
            };
            excerptInput.addEventListener('input', updateCount);
            updateCount();
        }
    });
</script>
@endsection
