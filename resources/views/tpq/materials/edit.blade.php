@extends('layouts.tpq')

@section('title', 'Edit Materi Pembelajaran • ' . $material->title)

@section('content')
<!-- Back Breadcrumb -->
<div class="mb-4 d-flex align-items-center justify-content-between">
    <a href="{{ route('tpq.materials.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Daftar Materi
    </a>

    @if($material->quiz)
        <a href="{{ route('tpq.materials.quiz', $material) }}" class="btn btn-sm btn-tpq-gold">
            <i class='bx bx-cog'></i> Kelola Soal Kuis ({{ $material->quiz->questions->count() }} Soal)
        </a>
    @endif
</div>

<div class="tpq-card">
    <div class="tpq-card-header d-flex align-items-center justify-content-between">
        <h6 class="text-white fw-bold mb-0"><i class='bx bx-edit text-warning me-2'></i>Edit Materi & Media Pembelajaran</h6>
        <span class="badge bg-secondary-subtle text-light">ID: #{{ $material->id }}</span>
    </div>

    <div class="tpq-card-body p-4">
        <form action="{{ route('tpq.materials.update', $material) }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf
            @method('PUT')

            <!-- Judul Materi -->
            <div class="col-12">
                <label class="tpq-form-label" for="matTitle">Judul Materi Pembelajaran <span class="text-danger">*</span></label>
                <input type="text" name="title" id="matTitle" class="form-control tpq-form-control @error('title') is-invalid @enderror" value="{{ old('title', $material->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kategori & Level (Row) -->
            <div class="col-md-6">
                <label class="tpq-form-label" for="matCategory">Kategori Pembelajaran <span class="text-danger">*</span></label>
                <select name="category" id="matCategory" class="form-select tpq-form-select @error('category') is-invalid @enderror" required>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category', $material->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="tpq-form-label" for="matLevel">Sasaran Program Santri <span class="text-danger">*</span></label>
                <select name="level" id="matLevel" class="form-select tpq-form-select @error('level') is-invalid @enderror" required>
                    <option value="Semua" {{ old('level', $material->level) === 'Semua' ? 'selected' : '' }}>Semua Program (Iqro', Al-Qur'an, Tahsin, Tahfidz)</option>
                    <option value="TPA" {{ old('level', $material->level) === 'TPA' ? 'selected' : '' }}>Khusus Iqro'</option>
                    <option value="Quran" {{ in_array(old('level', $material->level), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Khusus Al-Qur'an</option>
                    <option value="Tahsin" {{ old('level', $material->level) === 'Tahsin' ? 'selected' : '' }}>Khusus Tahsin & Tartil</option>
                    <option value="Tahfidz" {{ old('level', $material->level) === 'Tahfidz' ? 'selected' : '' }}>Khusus Tahfidz Qur'an</option>
                </select>
                @error('level')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tipe Media & Warna Tema (Row) -->
            <div class="col-md-6">
                <label class="tpq-form-label" for="matMediaType">Tipe Media Pembelajaran <span class="text-danger">*</span></label>
                <select name="media_type" id="matMediaType" class="form-select tpq-form-select @error('media_type') is-invalid @enderror" required>
                    <option value="article" {{ old('media_type', $material->media_type) === 'article' ? 'selected' : '' }}>Artikel Bacaan Interaktif</option>
                    <option value="video_link" {{ old('media_type', $material->media_type) === 'video_link' ? 'selected' : '' }}>Video Edukasi (YouTube / Link)</option>
                    <option value="document" {{ old('media_type', $material->media_type) === 'document' ? 'selected' : '' }}>Dokumen / Modul PDF / Gambar</option>
                    <option value="audio" {{ old('media_type', $material->media_type) === 'audio' ? 'selected' : '' }}>Audio / Murottal</option>
                </select>
                @error('media_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="tpq-form-label" for="matColorTheme">Warna Aksen Kartu <span class="text-danger">*</span></label>
                <select name="color_theme" id="matColorTheme" class="form-select tpq-form-select @error('color_theme') is-invalid @enderror" required>
                    <option value="emerald" {{ old('color_theme', $material->color_theme) === 'emerald' ? 'selected' : '' }}>Hijau Zamrud (Emerald)</option>
                    <option value="gold" {{ old('color_theme', $material->color_theme) === 'gold' ? 'selected' : '' }}>Kuning Emas (Gold)</option>
                    <option value="sky" {{ old('color_theme', $material->color_theme) === 'sky' ? 'selected' : '' }}>Biru Langit (Sky)</option>
                    <option value="rose" {{ old('color_theme', $material->color_theme) === 'rose' ? 'selected' : '' }}>Merah Mawar Ceria (Rose)</option>
                    <option value="purple" {{ old('color_theme', $material->color_theme) === 'purple' ? 'selected' : '' }}>Ungu Prestasi (Purple)</option>
                </select>
                @error('color_theme')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Link Video / Eksternal -->
            <div class="col-12">
                <label class="tpq-form-label" for="matUrl">Tautan Video Edukasi / Link Eksternal</label>
                <input type="url" name="external_url" id="matUrl" class="form-control tpq-form-control @error('external_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('external_url', $material->external_url) }}">
                @error('external_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Upload File / Modul / Gambar -->
            <div class="col-12">
                <label class="tpq-form-label" for="matFile">Berkas / Modul Terlampir (PDF/Word/Media)</label>
                @if($material->file_path)
                    <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <i class='bx bxs-file-pdf text-emerald fs-4'></i>
                        <span class="small text-white text-truncate">{{ basename($material->file_path) }}</span>
                        <a href="{{ $material->file_url }}" target="_blank" class="btn btn-sm btn-tpq-outline py-0 px-2 ms-auto" style="font-size:0.75rem;">
                            <i class='bx bx-download'></i> Unduh File
                        </a>
                    </div>
                @endif
                <input type="file" name="media_file" id="matFile" class="form-control tpq-form-control @error('media_file') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.mp3,.wav">
                <small class="text-secondary" style="font-size:0.75rem;">Kosongkan jika tidak ingin mengubah file terlampir (maks 25MB).</small>
                @error('media_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Pengaturan Penjualan Modul & Promo Digital -->
            <div class="col-12">
                <div class="p-3 rounded-3" style="background:rgba(168,85,247,0.08);border:1px solid rgba(168,85,247,0.3);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_for_sale" id="isForSaleCheck" value="1" {{ old('is_for_sale', $material->is_for_sale) ? 'checked' : '' }} onchange="toggleSaleInputs(this)">
                            <label class="form-check-label text-white fw-bold" for="isForSaleCheck">
                                <i class='bx bxs-shopping-bag text-warning me-1'></i> Jual Sebagai Modul / Buku / Bank Soal PDF Promo untuk Umum
                            </label>
                        </div>
                        <span class="badge" style="background:rgba(168,85,247,0.2);color:#c084fc;">Katalog Promo Digital</span>
                    </div>
                    <p class="text-secondary small mb-3">Jika diaktifkan, modul ini akan ditampilkan di katalog landing page publik dengan harga promo. Pengunjung umum wajib beli terlebih dahulu, sedangkan santri resmi bisa mengakses gratis.</p>

                    <div id="saleInputsGroup" class="row g-3 {{ old('is_for_sale', $material->is_for_sale) ? '' : 'd-none' }}">
                        <div class="col-md-4">
                            <label class="tpq-form-label text-light">Harga Normal (Rp)</label>
                            <input type="number" name="price" class="form-control tpq-form-control" placeholder="Contoh: 35000" value="{{ old('price', $material->price) }}" min="0">
                            <small class="text-secondary" style="font-size:0.72rem;">Harga reguler tanpa diskon</small>
                        </div>
                        <div class="col-md-4">
                            <label class="tpq-form-label text-warning">Harga Promo Coret (Rp) <span class="badge bg-danger-subtle text-danger ms-1" style="font-size:0.68rem;">Diskon</span></label>
                            <input type="number" name="promo_price" class="form-control tpq-form-control border-warning-subtle" placeholder="Contoh: 15000" value="{{ old('promo_price', $material->promo_price) }}" min="0">
                            <small class="text-secondary" style="font-size:0.72rem;">Harga promo yang dibayar pembeli</small>
                        </div>
                        <div class="col-md-4">
                            <label class="tpq-form-label text-light">Jumlah Halaman PDF</label>
                            <input type="number" name="total_pages" class="form-control tpq-form-control" placeholder="Contoh: 28" value="{{ old('total_pages', $material->total_pages) }}" min="1">
                            <small class="text-secondary" style="font-size:0.72rem;">Tampil di katalog (misal: 28 hal)</small>
                        </div>

                        <div class="col-md-6">
                            <label class="tpq-form-label text-light">Foto Sampul / Cover Modul (JPG/PNG)</label>
                            @if($material->cover_image)
                                <div class="d-flex align-items-center gap-2 mb-2 p-1 rounded-2" style="background:rgba(255,255,255,0.03);">
                                    <img src="{{ $material->cover_url }}" alt="Cover" style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                                    <small class="text-white">{{ basename($material->cover_image) }}</small>
                                </div>
                            @endif
                            <input type="file" name="cover_image" class="form-control tpq-form-control" accept="image/*">
                            <small class="text-secondary" style="font-size:0.72rem;">Kosongkan jika tidak ingin mengganti cover sampul.</small>
                        </div>

                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" name="is_free_for_santri" id="freeForSantriCheck" value="1" {{ old('is_free_for_santri', $material->is_free_for_santri) ? 'checked' : '' }}>
                                <label class="form-check-label text-white small" for="freeForSantriCheck">
                                    <strong class="text-emerald">✓ Gratis 100% untuk Santri Resmi TPQ</strong> (santri bebas unduh)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Materi -->
            <div class="col-12">
                <label class="tpq-form-label" for="matSummary">Ringkasan Singkat Materi <span class="text-danger">*</span></label>
                <textarea name="summary" id="matSummary" rows="2" class="form-control tpq-form-control @error('summary') is-invalid @enderror" required>{{ old('summary', $material->summary) }}</textarea>
                @error('summary')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Isi Lengkap Materi -->
            <div class="col-12">
                <label class="tpq-form-label" for="matContent">Isi Materi Lengkap / Teks Pelajaran</label>
                <textarea name="content" id="matContent" rows="7" class="form-control tpq-form-control @error('content') is-invalid @enderror">{{ old('content', $material->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Status Aktif Checkbox -->
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActiveCheck" value="1" {{ old('is_active', $material->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label text-white fw-semibold" for="isActiveCheck">
                        Publikasikan Materi untuk Santri
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button type="submit" class="btn btn-tpq-primary">
                    <i class='bx bx-save'></i> Simpan Perubahan
                </button>
                <a href="{{ route('tpq.materials.index') }}" class="btn btn-tpq-outline">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleSaleInputs(checkbox) {
    const group = document.getElementById('saleInputsGroup');
    if (group) {
        if (checkbox.checked) {
            group.classList.remove('d-none');
        } else {
            group.classList.add('d-none');
        }
    }
}
</script>
@endsection
