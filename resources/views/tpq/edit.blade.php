@extends('layouts.tpq')

@section('title', 'Edit Santri • ' . $student->name)

@section('content')
<!-- Breadcrumb Header -->
<div class="mb-4">
    <a href="{{ route('tpq.students.show', $student) }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Detail Santri
    </a>
    <h4 class="text-white fw-bold mb-1 d-flex align-items-center gap-2">
        <i class='bx bxs-edit text-warning'></i> Perbarui Data Santri
    </h4>
    <p class="text-secondary small mb-0">Ubah identitas, program bimbingan, kelas, maupun kontak wali santri.</p>
</div>

<div class="row g-4">
    <!-- Info Santri Quick Summary -->
    <div class="col-12 col-xl-4">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-user-pin text-warning me-2'></i>Santri Terpilih</h6>
            </div>
            <div class="tpq-card-body text-center p-4">
                @php
                    $initials = strtoupper(substr($student->name, 0, 2));
                    $isTahfidz = $student->level === 'Tahfidz';
                    $isTahsin = $student->level === 'Tahsin';
                    $isQuran = in_array($student->level, ['Quran', "Al-Qur'an"]);
                    $avatarGradient = $isTahfidz 
                        ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
                        : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' 
                        : ($isQuran ? 'linear-gradient(135deg, #a855f7, #7c3aed)' : 'linear-gradient(135deg, #10b981, #059669)'));
                @endphp
                @if($student->photo)
                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="student-avatar mx-auto mb-3 shadow object-fit-cover" style="width:72px;height:72px;border-radius:20px;border:2px solid var(--tpq-emerald);">
                @else
                    <div class="student-avatar mx-auto mb-3 shadow" style="width:72px;height:72px;font-size:1.6rem;background:{{ $avatarGradient }};border-radius:20px;">
                        {{ $initials }}
                    </div>
                @endif
                <h5 class="text-white fw-bold mb-1">{{ $student->name }}</h5>
                <p class="text-secondary small font-monospace mb-3">NIS: {{ $student->nis }}</p>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    @if($student->level === 'Tahfidz')
                        <span class="badge-program-tahfidz"><i class='bx bxs-medal'></i> Tahfidz</span>
                    @elseif($student->level === 'Tahsin')
                        <span class="badge-program-tahsin"><i class='bx bx-microphone'></i> Tahsin</span>
                    @elseif(in_array($student->level, ['Quran', "Al-Qur'an"]))
                        <span class="badge-program-quran"><i class='bx bx-book-bookmark'></i> Al-Qur'an</span>
                    @else
                        <span class="badge-program-tpa"><i class='bx bx-book-open'></i> Iqro'</span>
                    @endif

                    @if($student->status === 'Aktif')
                        <span class="badge-status-active">Aktif</span>
                    @else
                        <span class="badge-status-inactive">Tidak Aktif</span>
                    @endif
                </div>

                <div class="text-start p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-secondary">Kelas:</span>
                        <strong class="text-white">{{ $student->class ?? '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-secondary">Wali Santri:</span>
                        <strong class="text-white">{{ $student->guardian_name ?? '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Terdaftar Sejak:</span>
                        <strong class="text-white">{{ optional($student->join_date)->format('d M Y') ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="col-12 col-xl-8">
        <div class="tpq-card">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-edit-alt text-warning me-2'></i>Formulir Perubahan Data</h6>
                <span class="text-secondary small">ID: #{{ $student->id }}</span>
            </div>
            <div class="tpq-card-body p-4">
                <form action="{{ route('tpq.students.update', $student) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')
                    
                    <!-- NIS -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control tpq-form-control @error('nis') is-invalid @enderror" required value="{{ old('nis', $student->nis) }}">
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Santri -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nama Lengkap Santri <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control tpq-form-control @error('name') is-invalid @enderror" required value="{{ old('name', $student->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select tpq-form-select @error('gender') is-invalid @enderror" required>
                            <option value="Laki-laki" {{ old('gender', $student->gender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender', $student->gender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Program Pembelajaran -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Program Pembelajaran <span class="text-danger">*</span></label>
                        <select name="level" class="form-select tpq-form-select @error('level') is-invalid @enderror" required>
                            <option value="TPA" {{ old('level', $student->level) === 'TPA' ? 'selected' : '' }}>Iqro' (Khusus Membaca Iqro')</option>
                            <option value="Quran" {{ in_array(old('level', $student->level), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Al-Qur'an (Khusus Membaca Al-Qur'an)</option>
                            <option value="Tahsin" {{ old('level', $student->level) === 'Tahsin' ? 'selected' : '' }}>Tahsin (Tartil & Kaidah Tajwid)</option>
                            <option value="Tahfidz" {{ old('level', $student->level) === 'Tahfidz' ? 'selected' : '' }}>Tahfidz (Hafalan Al-Qur'an Santri)</option>
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Kelas -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Kelas / Halaqah</label>
                        <input type="text" name="class" class="form-control tpq-form-control" value="{{ old('class', $student->class) }}">
                    </div>

                    <!-- Status Keaktifan -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Status Santri <span class="text-danger">*</span></label>
                        <select name="status" class="form-select tpq-form-select" required>
                            <option value="Aktif" {{ old('status', $student->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status', $student->status) === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Tanggal Lahir</label>
                        <input type="date" name="birthdate" class="form-control tpq-form-control" value="{{ old('birthdate', optional($student->birthdate)->format('Y-m-d')) }}">
                    </div>

                    <!-- Tanggal Masuk -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Tanggal Masuk / Registrasi</label>
                        <input type="date" name="join_date" class="form-control tpq-form-control" value="{{ old('join_date', optional($student->join_date)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12 mt-4 pt-2 border-top" style="border-color:var(--tpq-border)!important;">
                        <h6 class="text-emerald fw-bold mb-2"><i class='bx bx-user-pin me-1'></i> Data Wali Santri & Kontak</h6>
                    </div>

                    <!-- Nama Wali -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nama Orang Tua / Wali</label>
                        <input type="text" name="guardian_name" class="form-control tpq-form-control" value="{{ old('guardian_name', $student->guardian_name) }}">
                    </div>

                    <!-- Nomor HP / WA -->
                    <div class="col-md-6">
                        <label class="tpq-form-label">Nomor HP / WhatsApp Wali</label>
                        <input type="text" name="phone" class="form-control tpq-form-control" value="{{ old('phone', $student->phone) }}">
                    </div>

                    <!-- Upload / Ganti Foto Profil Santri -->
                    <div class="col-12">
                        <label class="tpq-form-label">Ganti Foto Profil Santri <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                        @if($student->photo)
                            <div class="d-flex align-items-center gap-3 mb-2 p-2 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="rounded-circle object-fit-cover" style="width:45px;height:45px;border:2px solid var(--tpq-emerald);">
                                <small class="text-secondary">Foto profil saat ini sudah tersimpan. Unggah file baru di bawah ini jika ingin menggantinya.</small>
                            </div>
                        @endif
                        <input type="file" name="photo" class="form-control tpq-form-control @error('photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">
                            <i class='bx bx-info-circle text-emerald me-1'></i>Format: JPG, JPEG, PNG, WEBP (maks. 2MB). Foto akan <strong>otomatis diproses berlatar Biru resmi pasfoto santri</strong> serta dilengkapi logo BKS TPQ & TPQ Mushalla Al-Muttaqin. Kosongkan jika tidak ingin mengubah foto.
                        </small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="col-12">
                        <label class="tpq-form-label">Alamat Domisili</label>
                        <textarea name="address" rows="3" class="form-control tpq-form-control">{{ old('address', $student->address) }}</textarea>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12 d-flex flex-wrap gap-2 pt-3">
                        <button type="submit" class="btn btn-tpq-primary">
                            <i class='bx bx-save'></i> Simpan Perubahan Data
                        </button>
                        <a href="{{ route('tpq.students.show', $student) }}" class="btn btn-tpq-outline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
