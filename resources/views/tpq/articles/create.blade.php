@extends('layouts.tpq')

@section('title', 'Tulis Cerita / Artikel Baru')

@section('content')
<div class="container-fluid px-0">
    <!-- Breadcrumb & Title -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('tpq.dashboard') }}" class="text-secondary text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tpq.articles.index') }}" class="text-secondary text-decoration-none">Artikel & Cerita</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Tulis Baru</li>
                </ol>
            </nav>
            <h2 class="text-white fw-bold mb-1">Tulis Cerita & Dokumentasi Baru</h2>
            <p class="text-secondary small mb-0">Bagikan kisah inspiratif, sejarah berdirinya TPQ, atau rekam jejak kegiatan santri.</p>
        </div>
        <a href="{{ route('tpq.articles.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class='bx bx-arrow-back'></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Main Creation Form Card -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="tpq-card p-4 p-md-5">
                <form action="{{ route('tpq.articles.store') }}" method="POST" enctype="multipart/form-data" id="articleForm">
                    @csrf

                    <!-- Judul Artikel -->
                    <div class="mb-4">
                        <label for="articleTitle" class="tpq-form-label">
                            Judul Cerita / Artikel <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="articleTitle" name="title" class="form-control tpq-form-control @error('title') is-invalid @enderror" placeholder="Contoh: Kilas Balik Sejarah Berdirinya TPQ Mushalla Al-Muttaqin..." value="{{ old('title') }}" required autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori & Status Row -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="articleCategory" class="tpq-form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select id="articleCategory" name="category" class="form-select tpq-form-control @error('category') is-invalid @enderror" required>
                                <option value="" disabled selected>Pilih Kategori Cerita...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                                    <span class="fw-semibold">Langsung Tayang di Web</span>
                                    <small class="text-secondary d-block" style="font-size:0.75rem;">Bisa dibaca pengunjung landing page</small>
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="publishToggle" name="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }}>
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
                        <textarea id="articleExcerpt" name="excerpt" rows="2" class="form-control tpq-form-control @error('excerpt') is-invalid @enderror" placeholder="Tuliskan 1-2 kalimat ringkasan yang akan tampil pada kartu artikel di landing page (jika dikosongkan, sistem akan memotong paragraf pertama secara otomatis)...">{{ old('excerpt') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Isi Lengkap Cerita / Konten -->
                    <div class="mb-4">
                        <label for="articleContent" class="tpq-form-label">
                            Isi Cerita & Penjelasan Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea id="articleContent" name="content" rows="12" class="form-control tpq-form-control @error('content') is-invalid @enderror" style="line-height:1.75;font-size:1rem;" placeholder="Tuliskan cerita, sejarah, jalannya kegiatan, pesan ustadz, atau kesan santri secara lengkap di sini. Pisahkan antar paragraf dengan enter ganda..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-secondary d-block mt-2">
                            <i class='bx bx-info-circle'></i> Tips: Buat paragraf yang rapi dan terstruktur agar pembaca dan wali santri nyaman membaca di HP maupun laptop.
                        </small>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                        <a href="{{ route('tpq.articles.index') }}" class="btn btn-outline-secondary px-4 py-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-tpq-primary btn-lg px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class='bx bx-check-circle fs-5'></i> Simpan & Terbitkan Cerita
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Foto Sampul Upload Card -->
        <div class="col-12 col-lg-4">
            <div class="tpq-card p-4 sticky-top" style="top: 2rem;">
                <h5 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class='bx bx-image text-emerald fs-4'></i> Foto Sampul / Dokumentasi
                </h5>
                <p class="text-secondary small mb-3">Unggah foto kegiatan, foto mushalla, atau dokumentasi santri sebagai ilustrasi utama artikel.</p>

                <!-- Cover Preview Box -->
                <div class="rounded-3 overflow-hidden border mb-3 position-relative" style="background:#090f1a;aspect-ratio:16/9;border-color:var(--tpq-border)!important;">
                    <img id="coverPreview" src="{{ asset('assets/images/hero_tpq.jpg') }}" alt="Preview Foto Sampul" class="w-100 h-100 object-fit-cover">
                    <div id="noPhotoBadge" class="position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded bg-dark small text-secondary" style="font-size:0.75rem;background:rgba(0,0,0,0.7)!important;">
                        Default Foto TPQ
                    </div>
                </div>

                <div class="mb-3">
                    <label for="coverImageInput" class="btn btn-tpq-outline w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class='bx bx-upload'></i> Pilih File Foto
                    </label>
                    <input type="file" id="coverImageInput" name="cover_image" form="articleForm" class="d-none @error('cover_image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    @error('cover_image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <h6 class="text-white fw-bold small mb-2"><i class='bx bx-bulb text-warning me-1'></i> Ketentuan Foto:</h6>
                    <ul class="list-unstyled small text-secondary mb-0 space-y-1" style="font-size:0.8rem;">
                        <li>• Format: JPG, JPEG, PNG, atau WEBP</li>
                        <li>• Ukuran maksimal: 4 MB</li>
                        <li>• Rekomendasi rasio: 16:9 (Landscape)</li>
                        <li>• Foto tajam dan pencahayaan jelas</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const coverInput = document.getElementById('coverImageInput');
        const coverPreview = document.getElementById('coverPreview');
        const noPhotoBadge = document.getElementById('noPhotoBadge');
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
                        if (noPhotoBadge) {
                            noPhotoBadge.textContent = 'Foto Terpilih: ' + file.name;
                            noPhotoBadge.style.color = '#34d399';
                        }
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
