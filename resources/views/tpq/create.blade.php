@extends('layouts.tpq')

@section('title', 'Tambah Santri Baru')

@section('content')
<!-- Breadcrumb Header -->
<div class="mb-4">
    <a href="{{ route('tpq.students') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Data Siswa
    </a>
    <h4 class="text-white fw-bold mb-1 d-flex align-items-center gap-2">
        <i class='bx bxs-user-plus text-emerald'></i> Formulir Pendaftaran Santri Baru
    </h4>
    <p class="text-secondary small mb-0">Lengkapi informasi data diri santri, wali murid, dan kelas bimbingan secara akurat.</p>
</div>

<div class="row g-4">
    <!-- Info Guide Sidebar -->
    <div class="col-12 col-xl-4">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-info-circle text-emerald me-2'></i>Panduan Pengisian</h6>
            </div>
            <div class="tpq-card-body">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
                    <div class="stat-icon-wrapper icon-emerald" style="width:44px;height:44px;">
                        <i class='bx bx-book-open fs-4'></i>
                    </div>
                    <div>
                        <h6 class="text-white fw-bold mb-0">Arsip Santri Terpadu</h6>
                        <small class="text-secondary">Data tersimpan rapi untuk administrasi TPQ.</small>
                    </div>
                </div>

                <div class="space-y-3 small text-secondary">
                    <div class="d-flex gap-2">
                        <i class='bx bxs-check-circle text-emerald fs-5 flex-shrink-0'></i>
                        <span><strong>Nomor Induk Siswa (NIS)</strong> bersifat unik untuk setiap santri (contoh: <code>TPQ-2024-013</code>).</span>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <i class='bx bxs-check-circle text-emerald fs-5 flex-shrink-0'></i>
                        <span><strong>Pilihan Program:</strong> Iqro' (Khusus Membaca Iqro'), Al-Qur'an (Khusus Membaca Al-Qur'an), Tahsin (Standar Tartil Tajwid), atau Tahfidz (Hafalan Al-Qur'an).</span>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <i class='bx bxs-check-circle text-emerald fs-5 flex-shrink-0'></i>
                        <span><strong>Nomor Telepon:</strong> Masukkan nomor aktif orang tua/wali santri yang terhubung dengan WhatsApp.</span>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-3 border" style="border-color:var(--tpq-border)!important;background:rgba(255,255,255,0.02);">
                    <small class="text-warning d-block fw-bold mb-1"><i class='bx bx-shield-quarter me-1'></i>Privasi & Keamanan</small>
                    <small class="text-secondary d-block">Data santri hanya digunakan untuk kepentingan internal pendidikan TPQ Mushalla Al-Muttaqin.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Registration Form -->
    <div class="col-12 col-xl-8">
        <div class="tpq-card">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-edit text-warning me-2'></i>Data Diri & Akademik Santri</h6>
                <span class="text-danger small">* Wajib diisi</span>
            </div>
            <div class="tpq-card-body p-4">
                <form action="{{ route('tpq.students.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    
                    <!-- NIS -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control tpq-form-control @error('nis') is-invalid @enderror" required value="{{ old('nis', 'TPQ-' . date('Y') . '-' . str_pad(\App\Models\Student::count() + 1, 3, '0', STR_PAD_LEFT)) }}" placeholder="Contoh: TPQ-2024-013">
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Santri -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nama Lengkap Santri <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control tpq-form-control @error('name') is-invalid @enderror" required value="{{ old('name') }}" placeholder="Nama santri sesuai akta/KK">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select tpq-form-select @error('gender') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Program Pembelajaran -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Program Pembelajaran <span class="text-danger">*</span></label>
                        <select name="level" class="form-select tpq-form-select @error('level') is-invalid @enderror" required>
                            <option value="">-- Pilih Program --</option>
                            <option value="TPA" {{ old('level') === 'TPA' ? 'selected' : '' }}>Iqro' (Khusus Membaca Iqro')</option>
                            <option value="Quran" {{ in_array(old('level'), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Al-Qur'an (Khusus Membaca Al-Qur'an)</option>
                            <option value="Tahsin" {{ old('level') === 'Tahsin' ? 'selected' : '' }}>Tahsin (Tartil & Kaidah Tajwid)</option>
                            <option value="Tahfidz" {{ old('level') === 'Tahfidz' ? 'selected' : '' }}>Tahfidz (Hafalan Al-Qur'an Santri)</option>
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Kelas -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Kelas / Halaqah</label>
                        <input type="text" name="class" class="form-control tpq-form-control" value="{{ old('class') }}" placeholder="Contoh: Kelas Ali bin Abi Thalib / A1">
                    </div>

                    <!-- Status Keaktifan -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Status Santri <span class="text-danger">*</span></label>
                        <select name="status" class="form-select tpq-form-select" required>
                            <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Tanggal Lahir</label>
                        <input type="date" name="birthdate" class="form-control tpq-form-control" value="{{ old('birthdate') }}">
                    </div>

                    <!-- Tanggal Masuk -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Tanggal Masuk / Registrasi</label>
                        <input type="date" name="join_date" class="form-control tpq-form-control" value="{{ old('join_date', date('Y-m-d')) }}">
                    </div>

                    <div class="col-12 mt-4 pt-2 border-top" style="border-color:var(--tpq-border)!important;">
                        <h6 class="text-emerald fw-bold mb-2"><i class='bx bx-user-pin me-1'></i> Data Wali Santri & Kontak</h6>
                    </div>

                    <!-- Nama Wali -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nama Orang Tua / Wali</label>
                        <input type="text" name="guardian_name" class="form-control tpq-form-control" value="{{ old('guardian_name') }}" placeholder="Nama Bapak / Ibu wali">
                    </div>

                    <!-- Nomor HP / WA -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nomor HP / WhatsApp Wali</label>
                        <input type="text" name="phone" class="form-control tpq-form-control" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                    </div>

                    <!-- Upload Foto Profil Santri -->
                    <div class="col-12">
                        <label class="tpq-form-label">Foto Profil Santri <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                        <input type="file" name="photo" class="form-control tpq-form-control @error('photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">
                            <i class='bx bx-info-circle text-emerald me-1'></i>Format: JPG, JPEG, PNG, WEBP (maks. 2MB). Foto akan <strong>otomatis diproses berlatar Biru resmi pasfoto santri</strong> serta dilengkapi logo BKS TPQ & TPQ Mushalla Al-Muttaqin.
                        </small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="col-12">
                        <label class="tpq-form-label">Alamat Domisili</label>
                        <textarea name="address" rows="3" class="form-control tpq-form-control" placeholder="Alamat lengkap tempat tinggal santri...">{{ old('address') }}</textarea>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 d-flex flex-wrap gap-2 pt-3">
                        <button type="submit" class="btn btn-tpq-primary">
                            <i class='bx bx-save'></i> Simpan Data Santri
                        </button>
                        <a href="{{ route('tpq.students') }}" class="btn btn-tpq-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
