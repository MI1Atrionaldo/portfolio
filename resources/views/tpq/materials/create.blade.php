@extends('layouts.tpq')

@section('title', 'Tambah Materi & Media Pembelajaran')

@section('content')
<!-- Back Breadcrumb -->
<div class="mb-4 d-flex align-items-center justify-content-between">
    <a href="{{ route('tpq.materials.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Daftar Materi & Media
    </a>
</div>

<div class="row g-4">
    <!-- Left Column: Guidelines for Kids Content -->
    <div class="col-12 col-xl-4">
        <div class="tpq-card p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:rgba(168,85,247,0.15);color:#c084fc;font-size:1.5rem;">
                    🎨
                </div>
                <div>
                    <h6 class="text-white fw-bold mb-0">Panduan Konten Ramah Anak</h6>
                    <small class="text-secondary">Tips membuat materi yang menarik santri</small>
                </div>
            </div>

            <div class="space-y-3 text-secondary small lh-base">
                <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <strong class="text-emerald d-block mb-1"><i class='bx bx-check-circle me-1'></i>Gunakan Bahasa Ceria & Singkat</strong>
                    Gunakan kalimat yang mudah dipahami anak-anak, berikan sapaan hangat dan motivasi kebaikan.
                </div>

                <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <strong class="text-warning d-block mb-1"><i class='bx bxs-star me-1'></i>Sertakan Kuis Interaktif Berbintang</strong>
                    Anak-anak sangat senang mengumpulkan bintang prestasi! Aktifkan kuis agar santri termotivasi untuk membaca materi.
                </div>

                <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <strong class="text-info d-block mb-1"><i class='bx bx-video me-1'></i>Media Visual & Video</strong>
                    Anda dapat menyisipkan tautan video YouTube edukasi islami anak atau mengunggah lembar mewarnai / modul PDF.
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Form Input -->
    <div class="col-12 col-xl-8">
        <div class="tpq-card">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-plus-circle text-purple me-2' style="color:#c084fc;"></i>Formulir Materi Pembelajaran Baru</h6>
                <span class="text-danger small">* Wajib diisi</span>
            </div>

            <div class="tpq-card-body p-4">
                <form action="{{ route('tpq.materials.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf

                    <!-- Judul Materi -->
                    <div class="col-12">
                        <label class="tpq-form-label" for="matTitle">Judul Materi Pembelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="matTitle" class="form-control tpq-form-control @error('title') is-invalid @enderror" placeholder="Contoh: Mengenal Huruf Hijaiyah & Makhorijul Huruf Ceria" value="{{ old('title') }}" required autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori & Level (Row) -->
                    <div class="col-md-6">
                        <label class="tpq-form-label" for="matCategory">Kategori Pembelajaran <span class="text-danger">*</span></label>
                        <select name="category" id="matCategory" class="form-select tpq-form-select @error('category') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="tpq-form-label" for="matLevel">Sasaran Program Santri <span class="text-danger">*</span></label>
                        <select name="level" id="matLevel" class="form-select tpq-form-select @error('level') is-invalid @enderror" required>
                            <option value="Semua" {{ old('level', 'Semua') === 'Semua' ? 'selected' : '' }}>Semua Program (Iqro', Al-Qur'an, Tahsin, Tahfidz)</option>
                            <option value="TPA" {{ old('level') === 'TPA' ? 'selected' : '' }}>Khusus Iqro'</option>
                            <option value="Quran" {{ in_array(old('level'), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Khusus Al-Qur'an</option>
                            <option value="Tahsin" {{ old('level') === 'Tahsin' ? 'selected' : '' }}>Khusus Tahsin & Tartil</option>
                            <option value="Tahfidz" {{ old('level') === 'Tahfidz' ? 'selected' : '' }}>Khusus Tahfidz Qur'an</option>
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tipe Media & Warna Tema (Row) -->
                    <div class="col-md-6">
                        <label class="tpq-form-label" for="matMediaType">Tipe Media Pembelajaran <span class="text-danger">*</span></label>
                        <select name="media_type" id="matMediaType" class="form-select tpq-form-select @error('media_type') is-invalid @enderror" required>
                            <option value="article" {{ old('media_type', 'article') === 'article' ? 'selected' : '' }}>Artikel Bacaan Interaktif</option>
                            <option value="video_link" {{ old('media_type') === 'video_link' ? 'selected' : '' }}>Video Edukasi (YouTube / Link)</option>
                            <option value="document" {{ old('media_type') === 'document' ? 'selected' : '' }}>Dokumen / Modul PDF / Gambar</option>
                            <option value="audio" {{ old('media_type') === 'audio' ? 'selected' : '' }}>Audio / Murottal</option>
                        </select>
                        @error('media_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="tpq-form-label" for="matColorTheme">Warna Aksen Kartu <span class="text-danger">*</span></label>
                        <select name="color_theme" id="matColorTheme" class="form-select tpq-form-select @error('color_theme') is-invalid @enderror" required>
                            <option value="emerald" {{ old('color_theme', 'emerald') === 'emerald' ? 'selected' : '' }}>Hijau Zamrud (Emerald)</option>
                            <option value="gold" {{ old('color_theme') === 'gold' ? 'selected' : '' }}>Kuning Emas (Gold)</option>
                            <option value="sky" {{ old('color_theme') === 'sky' ? 'selected' : '' }}>Biru Langit (Sky)</option>
                            <option value="rose" {{ old('color_theme') === 'rose' ? 'selected' : '' }}>Merah Mawar Ceria (Rose)</option>
                            <option value="purple" {{ old('color_theme') === 'purple' ? 'selected' : '' }}>Ungu Prestasi (Purple)</option>
                        </select>
                        @error('color_theme')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Link Video / Eksternal -->
                    <div class="col-12">
                        <label class="tpq-form-label" for="matUrl">Tautan Video Edukasi / Link Eksternal <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                        <input type="url" name="external_url" id="matUrl" class="form-control tpq-form-control @error('external_url') is-invalid @enderror" placeholder="Contoh: https://www.youtube.com/watch?v=kYV3Vl6n0qI" value="{{ old('external_url') }}">
                        <small class="text-secondary" style="font-size:0.75rem;">Masukkan tautan video YouTube atau Google Drive materi bimbingan.</small>
                        @error('external_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload File / Modul / Gambar -->
                    <div class="col-12">
                        <label class="tpq-form-label" for="matFile">Upload Berkas / Modul PDF / Gambar / Audio <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                        <input type="file" name="media_file" id="matFile" class="form-control tpq-form-control @error('media_file') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.mp3,.wav">
                        <small class="text-secondary" style="font-size:0.75rem;">Format didukung: PDF, Word, JPG, PNG, MP3 (maksimal 25MB).</small>
                        @error('media_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pengaturan Penjualan Modul & Promo Digital -->
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:rgba(168,85,247,0.08);border:1px solid rgba(168,85,247,0.3);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_for_sale" id="isForSaleCheck" value="1" {{ old('is_for_sale') ? 'checked' : '' }} onchange="toggleSaleInputs(this)">
                                    <label class="form-check-label text-white fw-bold" for="isForSaleCheck">
                                        <i class='bx bxs-shopping-bag text-warning me-1'></i> Jual Sebagai Modul / Buku / Bank Soal PDF Promo untuk Umum
                                    </label>
                                </div>
                                <span class="badge" style="background:rgba(168,85,247,0.2);color:#c084fc;">Katalog Promo Digital</span>
                            </div>
                            <p class="text-secondary small mb-3">Jika diaktifkan, modul ini akan ditampilkan di katalog landing page publik dengan harga promo. Pengunjung umum wajib beli terlebih dahulu, sedangkan santri resmi bisa mengakses gratis.</p>

                            <div id="saleInputsGroup" class="row g-3 {{ old('is_for_sale') ? '' : 'd-none' }}">
                                <div class="col-md-4">
                                    <label class="tpq-form-label text-light">Harga Normal (Rp)</label>
                                    <input type="number" name="price" class="form-control tpq-form-control" placeholder="Contoh: 35000" value="{{ old('price', 0) }}" min="0">
                                    <small class="text-secondary" style="font-size:0.72rem;">Harga reguler tanpa diskon</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="tpq-form-label text-warning">Harga Promo Coret (Rp) <span class="badge bg-danger-subtle text-danger ms-1" style="font-size:0.68rem;">Diskon</span></label>
                                    <input type="number" name="promo_price" class="form-control tpq-form-control border-warning-subtle" placeholder="Contoh: 15000" value="{{ old('promo_price') }}" min="0">
                                    <small class="text-secondary" style="font-size:0.72rem;">Harga promo yang dibayar pembeli</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="tpq-form-label text-light">Jumlah Halaman PDF</label>
                                    <input type="number" name="total_pages" class="form-control tpq-form-control" placeholder="Contoh: 28" value="{{ old('total_pages') }}" min="1">
                                    <small class="text-secondary" style="font-size:0.72rem;">Tampil di katalog (misal: 28 hal)</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="tpq-form-label text-light">Foto Sampul / Cover Modul (JPG/PNG)</label>
                                    <input type="file" name="cover_image" class="form-control tpq-form-control" accept="image/*">
                                    <small class="text-secondary" style="font-size:0.72rem;">Thumbnail buku/modul untuk promo landing page (maks 3MB)</small>
                                </div>

                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-check form-switch mt-3">
                                        <input class="form-check-input" type="checkbox" name="is_free_for_santri" id="freeForSantriCheck" value="1" {{ old('is_free_for_santri', '1') ? 'checked' : '' }}>
                                        <label class="form-check-label text-white small" for="freeForSantriCheck">
                                            <strong class="text-emerald">✓ Gratis 100% untuk Santri Resmi TPQ</strong> (santri yang sudah bergabung bebas download)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Materi -->
                    <div class="col-12">
                        <label class="tpq-form-label" for="matSummary">Ringkasan Singkat Materi <span class="text-danger">*</span></label>
                        <textarea name="summary" id="matSummary" rows="2" class="form-control tpq-form-control @error('summary') is-invalid @enderror" placeholder="Jelaskan ringkasan materi dalam 1-3 kalimat yang menarik perhatian santri..." required>{{ old('summary') }}</textarea>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Isi Lengkap Materi -->
                    <div class="col-12">
                        <label class="tpq-form-label" for="matContent">Isi Materi Lengkap / Teks Pelajaran</label>
                        <textarea name="content" id="matContent" rows="7" class="form-control tpq-form-control @error('content') is-invalid @enderror" placeholder="Tuliskan materi pembelajaran lengkap, ayat-ayat Al-Qur'an, contoh lafadz huruf hijaiyah, kisah nabi, atau doa sehari-hari...">{{ old('content') }}</textarea>
                        <small class="text-secondary" style="font-size:0.75rem;">Mendukung teks Arab, daftar poin, dan penjelasan ayat.</small>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Auto Create Quiz Option -->
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.3);">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="create_quiz" id="createQuizCheck" value="1" {{ old('create_quiz', '1') ? 'checked' : '' }} onchange="toggleQuizTitleInput(this)">
                                <label class="form-check-label text-white fw-bold" for="createQuizCheck">
                                    ⭐ Buat Kuis & Latihan Soal Interaktif untuk Materi Ini
                                </label>
                            </div>
                            <p class="text-secondary small mb-2">Santri yang membaca materi ini dapat langsung mengerjakan soal latihan pilihan ganda dan mengumpulkan bintang prestasi!</p>

                            <div id="quizTitleGroup" class="mt-2">
                                <label class="tpq-form-label text-warning" for="quizTitleInput" style="font-size:0.8rem;">Judul Kuis Latihan</label>
                                <input type="text" name="quiz_title" id="quizTitleInput" class="form-control tpq-form-control" placeholder="Contoh: Kuis Ceria Hijaiyah (3 Bintang ⭐)" value="{{ old('quiz_title') }}">
                                <small class="text-secondary" style="font-size:0.75rem;">Setelah disimpan, Anda akan langsung diarahkan untuk menambahkan butir-butir soal pilihan ganda.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-tpq-primary">
                            <i class='bx bx-save'></i> Simpan & Lanjutkan
                        </button>
                        <a href="{{ route('tpq.materials.index') }}" class="btn btn-tpq-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleQuizTitleInput(checkbox) {
    const group = document.getElementById('quizTitleGroup');
    if (group) {
        group.style.display = checkbox.checked ? 'block' : 'none';
    }
}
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
