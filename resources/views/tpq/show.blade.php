@extends('layouts.tpq')

@section('title', 'Detail Santri • ' . $student->name)

@section('content')
<!-- Back Breadcrumb & Action Controls -->
<div class="mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <a href="{{ route('tpq.students') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Daftar Seluruh Santri
    </a>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-tpq-gold" data-bs-toggle="modal" data-bs-target="#editProgramModal">
            <i class='bx bx-transfer-alt'></i> Ubah Program Belajar
        </button>
        <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#editGradeModal">
            <i class='bx bx-edit'></i> Input / Ubah Nilai Santri
        </button>
        <button type="button" class="btn btn-sm btn-tpq-outline text-info" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">
            <i class='bx bx-calendar-edit'></i> Ubah Kehadiran
        </button>
        <button type="button" class="btn btn-sm btn-tpq-outline text-emerald" data-bs-toggle="modal" data-bs-target="#editPhotoModal">
            <i class='bx bx-camera'></i> Upload Foto
        </button>
        <a href="{{ route('tpq.students.edit', $student) }}" class="btn btn-sm btn-tpq-outline">
            <i class='bx bx-edit-alt'></i> Edit Biodata
        </a>
        <form action="{{ route('tpq.students.destroy', $student) }}" method="POST" class="d-inline delete-confirm" data-student-name="{{ $student->name }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-tpq-outline text-danger">
                <i class='bx bx-trash'></i> Hapus
            </button>
        </form>
    </div>
</div>

@php
    $initials = strtoupper(substr($student->name, 0, 2));
    $isTahfidz = $student->level === 'Tahfidz';
    $isTahsin = $student->level === 'Tahsin';
    $avatarGradient = $isTahfidz 
        ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
        : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' : 'linear-gradient(135deg, #10b981, #059669)');
@endphp

<!-- Hero Profile Banner Card -->
<div class="tpq-card mb-4 position-relative overflow-hidden">
    <div class="p-4 p-md-5" style="background: linear-gradient(135deg, rgba(6, 78, 59, 0.45), rgba(15, 28, 48, 0.95));">
        <div class="row align-items-center g-4">
            <div class="col-auto position-relative">
                @if($student->photo)
                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="student-avatar shadow-lg object-fit-cover" style="width:90px;height:90px;border-radius:24px;border:3px solid rgba(16, 185, 129, 0.45);">
                @else
                    <div class="student-avatar shadow-lg" style="width:90px;height:90px;border-radius:24px;font-size:2rem;background:{{ $avatarGradient }};border:3px solid rgba(255,255,255,0.2);">
                        {{ $initials }}
                    </div>
                @endif
                <button type="button" class="btn btn-sm btn-tpq-primary rounded-circle position-absolute bottom-0 end-0 p-0 shadow" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border:2px solid #0f1c30;" data-bs-toggle="modal" data-bs-target="#editPhotoModal" title="Upload / Ganti Foto">
                    <i class='bx bx-camera fs-6'></i>
                </button>
            </div>
            <div class="col">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    @if($student->level === 'Tahfidz')
                        <span class="badge-program-tahfidz"><i class='bx bxs-medal'></i> Tahfidz Santri</span>
                    @elseif($student->level === 'Tahsin')
                        <span class="badge-program-tahsin"><i class='bx bx-microphone'></i> Tahsin Tartil</span>
                    @else
                        <span class="badge-program-tpa"><i class='bx bx-book-open'></i> TPA / Iqro'</span>
                    @endif

                    @if($student->status === 'Aktif')
                        <span class="badge-status-active">Santri Aktif</span>
                    @else
                        <span class="badge-status-inactive">Tidak Aktif</span>
                    @endif
                </div>

                <h3 class="text-white fw-bold mb-1">{{ $student->name }}</h3>
                <p class="text-secondary small font-monospace mb-0">
                    NIS: <span class="text-white">{{ $student->nis }}</span> • Kelas: <span class="text-emerald">{{ $student->class ?? 'Belum Ditentukan' }}</span>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Row 1: Academic & Guardian Details -->
<div class="row g-4 mb-4">
    <!-- Academic Details -->
    <div class="col-12 col-md-6">
        <div class="tpq-card h-100">
            <div class="tpq-card-header d-flex justify-content-between align-items-center">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-book-bookmark text-emerald me-2'></i>Informasi Akademik & Program</h6>
                <button type="button" class="btn btn-sm btn-tpq-gold py-0 px-2" style="font-size:0.75rem;" data-bs-toggle="modal" data-bs-target="#editProgramModal">
                    <i class='bx bx-edit-alt'></i> Ubah Program
                </button>
            </div>
            <div class="tpq-card-body">
                <div class="space-y-4">
                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Program Bimbingan</span>
                        <strong class="text-emerald fs-6">{{ $student->level }}</strong>
                    </div>

                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Kelas / Halaqah</span>
                        <strong class="text-white">{{ $student->class ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Tanggal Terdaftar</span>
                        <strong class="text-white">{{ optional($student->join_date)->format('d F Y') ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Status Keaktifan</span>
                        <span class="{{ $student->status === 'Aktif' ? 'text-emerald fw-bold' : 'text-danger' }}">
                            {{ $student->status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal & Guardian Details -->
    <div class="col-12 col-md-6">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-user-pin text-warning me-2'></i>Biodata & Wali Santri</h6>
            </div>
            <div class="tpq-card-body">
                <div class="space-y-4">
                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Jenis Kelamin</span>
                        <strong class="text-white">{{ $student->gender }}</strong>
                    </div>

                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Tanggal Lahir</span>
                        <strong class="text-white">
                            {{ optional($student->birthdate)->format('d F Y') ?? '-' }}
                            @if($student->birthdate)
                                <small class="text-secondary">({{ \Carbon\Carbon::parse($student->birthdate)->age }} tahun)</small>
                            @endif
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between pb-3 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary">Orang Tua / Wali</span>
                        <strong class="text-white">{{ $student->guardian_name ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Nomor WhatsApp</span>
                        @if($student->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $student->phone) }}" target="_blank" class="btn btn-sm btn-tpq-primary p-1 px-3" style="font-size:0.8rem;">
                                <i class='bx bxl-whatsapp me-1'></i> {{ $student->phone }}
                            </a>
                        @else
                            <span class="text-secondary">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Data Nilai & Kehadiran (Admin can view & update) -->
<div class="row g-4 mb-4">
    <!-- Data Nilai (Rapor) -->
    <div class="col-12 col-lg-7">
        <div class="tpq-card h-100">
            <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class='bx bx-award text-warning fs-4'></i>
                    <h6 class="text-white fw-bold mb-0">Data Nilai Santri (Rapor Akademik)</h6>
                </div>
                <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#editGradeModal">
                    <i class='bx bx-edit-alt'></i> Update Nilai
                </button>
            </div>
            <div class="tpq-card-body">
                @if($grade)
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-3" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);">
                        <div>
                            <small class="text-secondary d-block">Semester Evaluasi:</small>
                            <strong class="text-white">{{ $grade->semester }}</strong>
                        </div>
                        <div class="text-end">
                            <small class="text-secondary d-block">Nilai Rata-Rata:</small>
                            <span class="h4 text-emerald fw-bold mb-0">{{ $grade->rata_rata }}</span>
                        </div>
                    </div>

                    <div class="row g-3 text-center mb-3">
                        <div class="col-4">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Makharijul Huruf</small>
                                <strong class="text-emerald fs-5">{{ $grade->makharijul_huruf }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Tajwid Tartil</small>
                                <strong class="text-info fs-5">{{ $grade->tajwid }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Kelancaran</small>
                                <strong class="text-warning fs-5">{{ $grade->kelancaran_tartil }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Hafalan Surat</small>
                                <strong class="text-emerald fs-5">{{ $grade->hafalan_surat }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Adab & Akhlak</small>
                                <strong class="text-purple fs-5">{{ $grade->adab_akhlak }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-2 small text-secondary" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <strong class="text-white d-block mb-1"><i class='bx bx-bookmark me-1 text-warning'></i>Capaian:</strong>
                        <p class="mb-2 text-white-50">{{ $grade->capaian_hafalan ?: '-' }}</p>

                        <strong class="text-white d-block mb-1"><i class='bx bx-message-square-detail me-1 text-emerald'></i>Catatan Ustadz:</strong>
                        <p class="mb-0 text-white-50 fst-italic">"{{ $grade->catatan_ustadz ?: '-' }}"</p>
                    </div>
                @else
                    <div class="text-center py-4 text-secondary">
                        <p class="mb-3">Nilai santri ini belum pernah diinput.</p>
                        <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#editGradeModal">
                            <i class='bx bx-plus'></i> Input Nilai Sekarang
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Data Kehadiran -->
    <div class="col-12 col-lg-5">
        <div class="tpq-card h-100">
            <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class='bx bx-calendar-check text-emerald fs-4'></i>
                    <h6 class="text-white fw-bold mb-0">Data Kehadiran Santri</h6>
                </div>
                <button type="button" class="btn btn-sm btn-tpq-outline text-info" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">
                    <i class='bx bx-edit-alt'></i> Update Absensi
                </button>
            </div>
            <div class="tpq-card-body">
                @if($attendance)
                    <div class="mb-3 text-center p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <span class="text-secondary small d-block">Periode Bulan:</span>
                        <h5 class="text-white fw-bold mb-2">{{ $attendance->bulan }}</h5>
                        <div class="h2 text-emerald fw-bold mb-0">{{ $attendance->persentase_hadir }}%</div>
                        <small class="text-secondary">Tingkat Kehadiran ({{ $attendance->hadir }}/{{ $attendance->total_pertemuan }} Pertemuan)</small>
                    </div>

                    <div class="row g-2 text-center">
                        <div class="col-6 col-sm-3">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Hadir</small>
                                <span class="text-emerald fw-bold fs-5">{{ $attendance->hadir }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Sakit</small>
                                <span class="text-info fw-bold fs-5">{{ $attendance->sakit }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Izin</small>
                                <span class="text-warning fw-bold fs-5">{{ $attendance->izin }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 rounded bg-dark border border-secondary-subtle">
                                <small class="text-secondary d-block" style="font-size:0.7rem;">Alpa</small>
                                <span class="text-danger fw-bold fs-5">{{ $attendance->alpa }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-secondary">
                        <p class="mb-3">Rekap kehadiran belum diisi.</p>
                        <button type="button" class="btn btn-sm btn-tpq-outline text-info" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">
                            <i class='bx bx-plus'></i> Input Absensi
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Ubah Program Bimbingan Santri -->
<div class="modal fade" id="editProgramModal" tabindex="-1" aria-labelledby="editProgramModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#0f1c30;border:1px solid var(--tpq-border-emerald);">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="editProgramModalLabel">
                    <i class='bx bx-transfer-alt text-warning me-2'></i>Ubah Program & Kelas Santri
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tpq.students.program', $student) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary small mb-3">Admin dapat mengubah jenjang program belajar santri sewaktu-waktu sesuai perkembangan hafalan dan tartilnya.</p>
                    
                    <div class="mb-3">
                        <label class="tpq-form-label" for="progLevel">Program Bimbingan <span class="text-danger">*</span></label>
                        <select name="level" id="progLevel" class="form-select tpq-form-control" required>
                            <option value="TPA" {{ $student->level === 'TPA' ? 'selected' : '' }}>TPA / Iqro' Dasar</option>
                            <option value="Tahsin" {{ $student->level === 'Tahsin' ? 'selected' : '' }}>Tahsin Tilawah Tartil</option>
                            <option value="Tahfidz" {{ $student->level === 'Tahfidz' ? 'selected' : '' }}>Tahfidz Juz 'Amma</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="progClass">Kelas / Kelompok Halaqah</label>
                        <input type="text" name="class" id="progClass" class="form-control tpq-form-control" value="{{ old('class', $student->class) }}" placeholder="Contoh: Kelas 2 - Sore">
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="progStatus">Status Keaktifan <span class="text-danger">*</span></label>
                        <select name="status" id="progStatus" class="form-select tpq-form-control" required>
                            <option value="Aktif" {{ $student->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ $student->status === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="Lulus" {{ $student->status === 'Lulus' ? 'selected' : '' }}>Lulus / Alumni</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-gold">
                        <i class='bx bx-check'></i> Simpan Perubahan Program
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Input / Update Nilai Santri (Rapor) -->
<div class="modal fade" id="editGradeModal" tabindex="-1" aria-labelledby="editGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:#0f1c30;border:1px solid var(--tpq-border-emerald);">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="editGradeModalLabel">
                    <i class='bx bx-award text-emerald me-2'></i>Input / Update Nilai Santri ({{ $student->name }})
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tpq.students.grade', $student) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="tpq-form-label" for="gradeSemester">Semester / Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="semester" id="gradeSemester" class="form-control tpq-form-control" value="{{ old('semester', $grade->semester ?? 'Semester Ganjil ' . date('Y') . '/' . (date('Y') + 1)) }}" required placeholder="Contoh: Semester Ganjil 2026/2027">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="tpq-form-label" for="valMakhraj">Makharijul Huruf (0-100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="0" max="100" name="makharijul_huruf" id="valMakhraj" class="form-control tpq-form-control" value="{{ old('makharijul_huruf', $grade->makharijul_huruf ?? 85) }}" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="tpq-form-label" for="valTajwid">Tajwid (0-100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="0" max="100" name="tajwid" id="valTajwid" class="form-control tpq-form-control" value="{{ old('tajwid', $grade->tajwid ?? 85) }}" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                            <label class="tpq-form-label" for="valTartil">Kelancaran Tartil (0-100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="0" max="100" name="kelancaran_tartil" id="valTartil" class="form-control tpq-form-control" value="{{ old('kelancaran_tartil', $grade->kelancaran_tartil ?? 85) }}" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-6">
                            <label class="tpq-form-label" for="valHafalan">Hafalan Surat Pendek (0-100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="0" max="100" name="hafalan_surat" id="valHafalan" class="form-control tpq-form-control" value="{{ old('hafalan_surat', $grade->hafalan_surat ?? 85) }}" required>
                        </div>

                        <div class="col-12 col-sm-6 col-md-6">
                            <label class="tpq-form-label" for="valAdab">Adab & Akhlak Santri (0-100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="0" max="100" name="adab_akhlak" id="valAdab" class="form-control tpq-form-control" value="{{ old('adab_akhlak', $grade->adab_akhlak ?? 90) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="gradeCapaian">Capaian Hafalan / Jilid Terakhir</label>
                        <input type="text" name="capaian_hafalan" id="gradeCapaian" class="form-control tpq-form-control" value="{{ old('capaian_hafalan', $grade->capaian_hafalan ?? '') }}" placeholder="Contoh: Juz 30 (An-Naba' s/d Al-Muthaffifin)">
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="gradeCatatan">Catatan / Evaluasi Ustadz</label>
                        <textarea name="catatan_ustadz" id="gradeCatatan" rows="3" class="form-control tpq-form-control" placeholder="Pesan dan catatan motivasi untuk santri dan wali santri...">{{ old('catatan_ustadz', $grade->catatan_ustadz ?? '') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-primary">
                        <i class='bx bx-save'></i> Simpan Nilai Santri
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Update Kehadiran Santri -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#0f1c30;border:1px solid var(--tpq-border-emerald);">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="editAttendanceModalLabel">
                    <i class='bx bx-calendar-edit text-info me-2'></i>Update Rekap Kehadiran
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tpq.students.attendance', $student) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="tpq-form-label" for="attBulan">Bulan & Tahun <span class="text-danger">*</span></label>
                        <input type="text" name="bulan" id="attBulan" class="form-control tpq-form-control" value="{{ old('bulan', $attendance->bulan ?? 'Oktober 2026') }}" required placeholder="Contoh: Oktober 2026">
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="tpq-form-label" for="attHadir">Jumlah Hadir <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="hadir" id="attHadir" class="form-control tpq-form-control" value="{{ old('hadir', $attendance->hadir ?? 20) }}" required>
                        </div>

                        <div class="col-6">
                            <label class="tpq-form-label" for="attSakit">Jumlah Sakit <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="sakit" id="attSakit" class="form-control tpq-form-control" value="{{ old('sakit', $attendance->sakit ?? 0) }}" required>
                        </div>

                        <div class="col-6">
                            <label class="tpq-form-label" for="attIzin">Jumlah Izin <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="izin" id="attIzin" class="form-control tpq-form-control" value="{{ old('izin', $attendance->izin ?? 0) }}" required>
                        </div>

                        <div class="col-6">
                            <label class="tpq-form-label" for="attAlpa">Jumlah Alpa <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="alpa" id="attAlpa" class="form-control tpq-form-control" value="{{ old('alpa', $attendance->alpa ?? 0) }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-outline text-info">
                        <i class='bx bx-check'></i> Simpan Rekap Kehadiran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 4: Upload / Ganti Foto Profil Santri -->
<div class="modal fade" id="editPhotoModal" tabindex="-1" aria-labelledby="editPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#0f1c30;border:1px solid var(--tpq-border-emerald);">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="editPhotoModalLabel">
                    <i class='bx bx-camera text-emerald me-2'></i>Upload / Ganti Foto Santri
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tpq.students.photo', $student) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" id="currentPhotoModalPreview" class="rounded-circle shadow object-fit-cover mb-2" style="width:100px;height:100px;border:3px solid var(--tpq-emerald);">
                            <p class="small text-secondary mb-0">Foto Profil Santri Saat Ini</p>
                        @else
                            <div class="student-avatar mx-auto mb-2 shadow" style="width:100px;height:100px;font-size:2.4rem;background:{{ $avatarGradient }};border-radius:50%;border:3px solid rgba(255,255,255,0.2);">
                                {{ $initials }}
                            </div>
                            <p class="small text-secondary mb-0">Belum ada foto profil santri</p>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="photoModalInput">Pilih Foto Baru <span class="text-danger">*</span></label>
                        <input type="file" name="photo" id="photoModalInput" class="form-control tpq-form-control @error('photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp" required onchange="previewShowPhoto(this)">
                        <div class="form-text text-secondary" style="font-size:0.78rem;">
                            <i class='bx bx-info-circle me-1'></i>Format: JPG, JPEG, PNG, WEBP. Maksimal ukuran 2MB.
                        </div>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- New Selected Photo Preview -->
                    <div id="newShowPhotoPreviewBox" class="d-none text-center p-3 rounded-3" style="background:rgba(255,255,255,0.03);border:1px dashed var(--tpq-border-emerald);">
                        <span class="small text-emerald fw-semibold d-block mb-2">Pratinjau Foto yang Dipilih:</span>
                        <img id="newShowPhotoImg" src="" alt="Pratinjau Foto" class="rounded-circle shadow object-fit-cover" style="width:90px;height:90px;border:2px solid var(--tpq-emerald);">
                    </div>
                </div>
                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-primary">
                        <i class='bx bx-cloud-upload'></i> Simpan & Upload Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewShowPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewBox = document.getElementById('newShowPhotoPreviewBox');
            const previewImg = document.getElementById('newShowPhotoImg');
            if (previewBox && previewImg) {
                previewImg.src = e.target.result;
                previewBox.classList.remove('d-none');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
