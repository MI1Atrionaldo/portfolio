@extends('layouts.tpq')

@section('title', 'Detail Santri • ' . $student->name)

@section('content')
<!-- Back Breadcrumb & Action Controls -->
<div class="mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <a href="{{ route('tpq.students') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Daftar Seluruh Santri
    </a>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('tpq.students.card', $student) }}" target="_blank" class="btn btn-sm btn-tpq-primary shadow-sm">
            <i class='bx bx-id-card'></i> Cetak Kartu QR Santri
        </a>
        <a href="{{ route('tpq.students.rapor', $student) }}" target="_blank" class="btn btn-sm btn-tpq-gold shadow-sm">
            <i class='bx bx-printer'></i> Buka Rapor Resmi (PDF/JPG)
        </a>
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
    $isQuran = in_array($student->level, ['Quran', "Al-Qur'an"]);
    $avatarGradient = $isTahfidz 
        ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
        : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' 
        : ($isQuran ? 'linear-gradient(135deg, #a855f7, #7c3aed)' : 'linear-gradient(135deg, #10b981, #059669)'));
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
                    @elseif(in_array($student->level, ['Quran', "Al-Qur'an"]))
                        <span class="badge-program-quran"><i class='bx bx-book-bookmark'></i> Al-Qur'an</span>
                    @else
                        <span class="badge-program-tpa"><i class='bx bx-book-open'></i> Iqro'</span>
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
                    <h6 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Data Nilai Santri (Rapor TPA/Iqro')</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('tpq.students.rapor', $student) }}" target="_blank" class="btn btn-sm btn-tpq-gold">
                        <i class='bx bx-printer'></i> Cetak Rapor (PDF/JPG)
                    </a>
                    <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#editGradeModal">
                        <i class='bx bx-edit-alt'></i> Update Nilai
                    </button>
                </div>
            </div>
            <div class="tpq-card-body">
                @if($grade)
                    <!-- Banner Publikasi Rapor ke Santri -->
                    <div class="p-3 rounded-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="{{ $grade->is_published ? 'background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);' : 'background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);' }}">
                        <div class="d-flex align-items-center gap-2">
                            <i class='bx {{ $grade->is_published ? "bxs-check-shield text-emerald fs-3" : "bx-lock-alt text-warning fs-3" }}'></i>
                            <div>
                                <span class="small fw-bold d-block" style="color:var(--tpq-text-primary);">
                                    Status Publikasi Rapor: 
                                    <span class="{{ $grade->is_published ? 'text-emerald' : 'text-warning' }}">
                                        {{ $grade->is_published ? 'DITERBITKAN RESMI (Santri Bisa Melihat & Download)' : 'DRAFT (Belum Diterbitkan - Santri Belum Bisa Melihat)' }}
                                    </span>
                                </span>
                                <small class="text-secondary" style="font-size:0.75rem;">
                                    {{ $grade->is_published ? 'Rapor aktif dan dapat dilihat oleh santri/wali di portal santri.' : 'Klik tombol di samping untuk meresmikan penerbitan rapor kepada santri.' }}
                                </small>
                            </div>
                        </div>
                        @if($grade->is_published)
                            <button type="button" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1 shadow-sm" onclick="openUnpublishModal()">
                                <i class='bx bx-undo'></i> Tarik Publikasi (Draft)
                            </button>
                        @else
                            <form action="{{ route('tpq.students.publish-rapor', $student) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-tpq-primary d-inline-flex align-items-center gap-1 shadow">
                                    <i class='bx bx-broadcast'></i> <strong>Terbitkan Rapor untuk Santri</strong>
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-3" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);">
                        <div>
                            <small class="text-secondary d-block">Semester Evaluasi:</small>
                            <strong style="color:var(--tpq-text-primary);font-size:0.95rem;">{{ $grade->semester }}</strong>
                        </div>
                        <div class="text-end">
                            <small class="text-secondary d-block">Nilai Rata-Rata & Predikat:</small>
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                @if($grade->rata_rata > 0)
                                    <span class="h4 text-emerald fw-bold mb-0">{{ $grade->rata_rata }}</span>
                                    <span class="badge bg-warning text-dark px-2 py-1 fw-bold" style="font-size:0.8rem;">
                                        {{ \App\Models\Grade::getCatatanRataRata($grade->rata_rata) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1 fw-bold" style="font-size:0.8rem;">
                                        <i class='bx bx-time me-1'></i> Belum Ada Nilai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 8 Mata Pelajaran Kurikulum TPA / Iqro' Grid (100% Responsif & Ramah Tema Terang/Gelap) -->
                    <div class="row row-cols-2 row-cols-sm-4 g-2 g-sm-3 mb-3 text-center">
                        <!-- 1. Tilawah / Membaca -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-emerald-subtle">
                                    <i class='bx bx-book-open'></i>
                                </span>
                                <span class="metric-label">1. Tilawah / Baca</span>
                                <span class="metric-value text-emerald">{{ $grade->tilawah_membaca ?? ($grade->makharijul_huruf ?? '-') }}</span>
                            </div>
                        </div>

                        <!-- 2. Menulis -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-cyan-subtle">
                                    <i class='bx bx-pencil'></i>
                                </span>
                                <span class="metric-label">2. Menulis</span>
                                <span class="metric-value text-cyan">{{ $grade->menulis ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- 3. Hafalan -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill" style="background:rgba(245,158,11,0.12);color:#fbbf24;">
                                    <i class='bx bx-brain'></i>
                                </span>
                                <span class="metric-label">3. Hafalan</span>
                                <span class="metric-value text-warning">{{ $grade->hafalan ?? ($grade->hafalan_surat ?? '-') }}</span>
                            </div>
                        </div>

                        <!-- 4. Aqidah Akhlak -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-purple-subtle">
                                    <i class='bx bx-heart'></i>
                                </span>
                                <span class="metric-label">4. Aqidah Akhlak</span>
                                <span class="metric-value text-purple">{{ $grade->aqidah_akhlak ?? ($grade->adab_akhlak ?? '-') }}</span>
                            </div>
                        </div>

                        <!-- 5. Fiqih -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-teal-subtle">
                                    <i class='bx bx-book-content'></i>
                                </span>
                                <span class="metric-label">5. Fiqih</span>
                                <span class="metric-value text-teal">{{ $grade->fiqih ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- 6. SKI -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-orange-subtle">
                                    <i class='bx bx-landmark'></i>
                                </span>
                                <span class="metric-label">6. SKI</span>
                                <span class="metric-value text-orange">{{ $grade->ski ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- 7. Praktek Ibadah -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill" style="background:rgba(59,130,246,0.12);color:#60a5fa;">
                                    <i class='bx bx-check-double'></i>
                                </span>
                                <span class="metric-label">7. Praktek Ibadah</span>
                                <span class="metric-value text-primary">{{ $grade->praktek_ibadah ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- 8. Didikan Subuh -->
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-rose-subtle">
                                    <i class='bx bx-sun'></i>
                                </span>
                                <span class="metric-label">8. Didikan Subuh</span>
                                <span class="metric-value text-rose">{{ $grade->didikan_subuh ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 small" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <strong class="d-block mb-1" style="color:var(--tpq-text-primary);"><i class='bx bx-bookmark me-1 text-warning'></i>Capaian Materi / Hafalan:</strong>
                        <p class="mb-2" style="color:var(--tpq-text-secondary);">{{ $grade->capaian_hafalan ?: '-' }}</p>

                        <strong class="d-block mb-1" style="color:var(--tpq-text-primary);"><i class='bx bx-message-square-detail me-1 text-emerald'></i>Catatan & Motivasi Ustadz:</strong>
                        <p class="mb-0 fst-italic" style="color:var(--tpq-text-secondary);">"{{ $grade->catatan_ustadz ?: '-' }}"</p>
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
                    <h6 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Data Kehadiran Santri</h6>
                </div>
                <button type="button" class="btn btn-sm btn-tpq-outline text-info" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">
                    <i class='bx bx-edit-alt'></i> Update Absensi
                </button>
            </div>
            <div class="tpq-card-body">
                @if($attendance)
                    <div class="mb-3 text-center p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <span class="text-secondary small d-block">Periode Bulan:</span>
                        <h5 class="fw-bold mb-2" style="color:var(--tpq-text-primary);">{{ $attendance->bulan }}</h5>
                        <div class="h2 text-emerald fw-bold mb-0">{{ $attendance->persentase_hadir }}%</div>
                        <small class="text-secondary">Tingkat Kehadiran ({{ $attendance->hadir }}/{{ $attendance->total_pertemuan }} Pertemuan)</small>
                    </div>

                    <!-- 4 Indikator Absensi Grid (100% Responsif & Tema Terang/Gelap Adaptif) -->
                    <div class="row row-cols-2 row-cols-sm-4 g-2 g-sm-3 text-center">
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-emerald-subtle">
                                    <i class='bx bx-check-circle'></i>
                                </span>
                                <span class="metric-label">Hadir</span>
                                <span class="metric-value text-emerald">{{ $attendance->hadir }}</span>
                                <span class="metric-sub">Pertemuan</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-cyan-subtle">
                                    <i class='bx bx-plus-medical'></i>
                                </span>
                                <span class="metric-label">Sakit</span>
                                <span class="metric-value text-cyan">{{ $attendance->sakit }}</span>
                                <span class="metric-sub">Hari</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill" style="background:rgba(245,158,11,0.12);color:#fbbf24;">
                                    <i class='bx bx-envelope'></i>
                                </span>
                                <span class="metric-label">Izin</span>
                                <span class="metric-value text-warning">{{ $attendance->izin }}</span>
                                <span class="metric-sub">Hari</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="metric-badge-box">
                                <span class="metric-icon-pill bg-rose-subtle">
                                    <i class='bx bx-x-circle'></i>
                                </span>
                                <span class="metric-label">Alpa</span>
                                <span class="metric-value text-danger">{{ $attendance->alpa }}</span>
                                <span class="metric-sub">Hari</span>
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

<!-- Row 2: Status & Riwayat SPP / Iuran Bulanan Santri (Rp 15.000 / Bulan) -->
<div class="tpq-card mb-4">
    <div class="tpq-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class='bx bx-wallet-alt text-emerald fs-4'></i>
            <div>
                <h6 class="fw-bold mb-0" style="color:var(--tpq-text-primary);">Status Iuran Syahriah / SPP Santri</h6>
                <small class="text-secondary">Tarif Resmi TPQ Mushalla Al-Muttaqin: Rp 15.000 / Santri / Bulan</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-1" style="background:rgba(16,185,129,0.18);color:#34d399;border:1px solid rgba(16,185,129,0.3);font-size:0.75rem;">
                Tahun {{ $currentYear }}
            </span>
            <a href="{{ route('tpq.spp.index') }}" class="btn btn-sm btn-tpq-outline">
                <i class='bx bx-link-external'></i> Kelola Kas SPP Seluruh Santri
            </a>
        </div>
    </div>
    <div class="tpq-card-body">
        <!-- Progress Bar Pelunasan -->
        <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-white small fw-bold">Pelunasan Iuran Tahun {{ $currentYear }}</span>
                <span class="text-emerald fw-bold">{{ $sppPaidCount }} dari 12 Bulan Lunas (Rp {{ number_format($sppPaidCount * 15000, 0, ',', '.') }})</span>
            </div>
            <div class="progress" style="height:10px;background:rgba(255,255,255,0.08);">
                <div class="progress-bar bg-emerald" style="width: {{ round(($sppPaidCount / 12) * 100) }}%"></div>
            </div>
        </div>

        <!-- Grid 12 Bulan Pembayaran -->
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-2 mb-3">
            @php
                $allMonthNames = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
            @endphp
            @foreach($allMonthNames as $mNum => $mLabel)
                @php
                    $pmt = $studentSppPayments->get($mNum);
                    $isPaid = $pmt && $pmt->isPaid();
                @endphp
                <div class="col">
                    <div class="p-2 rounded-3 text-center h-100 d-flex flex-column justify-content-between"
                         style="background:{{ $isPaid ? 'rgba(16,185,129,0.08)' : 'rgba(255,255,255,0.02)' }};border:1px solid {{ $isPaid ? 'rgba(16,185,129,0.35)' : 'var(--tpq-border)' }};">
                        <div>
                            <div class="fw-semibold text-white small">{{ $mLabel }}</div>
                            <div class="font-monospace text-secondary" style="font-size:0.7rem;">Rp 15.000</div>
                        </div>
                        <div class="mt-2">
                            @if($isPaid)
                                <a href="{{ route('tpq.spp.receipt', $pmt) }}" target="_blank" class="badge bg-success-subtle text-success w-100 py-1 text-decoration-none d-block" style="border:1px solid rgba(16,185,129,0.3);font-size:0.7rem;" title="Lihat / Cetak Kuitansi">
                                    <i class='bx bx-check'></i> Lunas
                                </a>
                            @else
                                <form action="{{ route('tpq.spp.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input type="hidden" name="month" value="{{ $mNum }}">
                                    <input type="hidden" name="year" value="{{ $currentYear }}">
                                    <input type="hidden" name="amount" value="15000">
                                    <input type="hidden" name="payment_date" value="{{ now('Asia/Jakarta')->toDateString() }}">
                                    <input type="hidden" name="payment_method" value="Tunai">
                                    <button type="submit" class="badge bg-danger-subtle text-danger w-100 py-1 border-0" style="border:1px dashed rgba(239,68,68,0.3)!important;cursor:pointer;font-size:0.7rem;" onclick="return confirm('Catat pelunasan SPP {{ $mLabel }} {{ $currentYear }} sebesar Rp 15.000 untuk {{ $student->name }}?')">
                                        <i class='bx bx-plus'></i> Bayar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Modal 1: Ubah Program Bimbingan Santri -->
<div class="modal fade" id="editProgramModal" tabindex="-1" aria-labelledby="editProgramModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title fw-bold" id="editProgramModalLabel" style="color:var(--tpq-text-primary);">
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
                            <option value="TPA" {{ $student->level === 'TPA' ? 'selected' : '' }}>Iqro' (Khusus Membaca Iqro')</option>
                            <option value="Quran" {{ in_array($student->level, ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Al-Qur'an (Khusus Membaca Al-Qur'an)</option>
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

<!-- Modal 2: Input / Update Nilai Santri (Rapor TPA/Iqro) -->
<div class="modal fade" id="editGradeModal" tabindex="-1" aria-labelledby="editGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title fw-bold" id="editGradeModalLabel" style="color:var(--tpq-text-primary);">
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

                    <!-- 8 Mata Pelajaran Kurikulum TPA / Iqro' -->
                    <div class="p-3 rounded-3 mb-3" style="background:rgba(16,185,129,0.05);border:1px solid rgba(16,185,129,0.2);">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-emerald-subtle text-emerald px-2 py-1"><i class='bx bx-book-open me-1'></i>Kurikulum TPA / Iqro'</span>
                            <span class="small fw-bold" style="color:var(--tpq-text-primary);">Nilai 8 Mata Pelajaran (Skala 0 - 100)</span>
                        </div>

                        <div class="row g-3">
                            <!-- 1. Tilawah / Membaca -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valTilawah">1. Tilawah / Baca</label>
                                <input type="number" step="0.5" min="0" max="100" name="tilawah_membaca" id="valTilawah" class="form-control tpq-form-control" value="{{ old('tilawah_membaca', $grade->tilawah_membaca ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 2. Menulis -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valMenulis">2. Menulis</label>
                                <input type="number" step="0.5" min="0" max="100" name="menulis" id="valMenulis" class="form-control tpq-form-control" value="{{ old('menulis', $grade->menulis ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 3. Hafalan -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valHafalanTpa">3. Hafalan</label>
                                <input type="number" step="0.5" min="0" max="100" name="hafalan" id="valHafalanTpa" class="form-control tpq-form-control" value="{{ old('hafalan', $grade->hafalan ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 4. Aqidah Akhlak -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valAqidah">4. Aqidah Akhlak</label>
                                <input type="number" step="0.5" min="0" max="100" name="aqidah_akhlak" id="valAqidah" class="form-control tpq-form-control" value="{{ old('aqidah_akhlak', $grade->aqidah_akhlak ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 5. Fiqih -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valFiqih">5. Fiqih</label>
                                <input type="number" step="0.5" min="0" max="100" name="fiqih" id="valFiqih" class="form-control tpq-form-control" value="{{ old('fiqih', $grade->fiqih ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 6. SKI -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valSki">6. SKI (Sejarah Islam)</label>
                                <input type="number" step="0.5" min="0" max="100" name="ski" id="valSki" class="form-control tpq-form-control" value="{{ old('ski', $grade->ski ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 7. Praktek Ibadah -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valPraktek">7. Praktek Ibadah</label>
                                <input type="number" step="0.5" min="0" max="100" name="praktek_ibadah" id="valPraktek" class="form-control tpq-form-control" value="{{ old('praktek_ibadah', $grade->praktek_ibadah ?? '') }}" placeholder="0 - 100">
                            </div>

                            <!-- 8. Didikan Subuh -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="tpq-form-label" for="valSubuh">8. Didikan Subuh</label>
                                <input type="number" step="0.5" min="0" max="100" name="didikan_subuh" id="valSubuh" class="form-control tpq-form-control" value="{{ old('didikan_subuh', $grade->didikan_subuh ?? '') }}" placeholder="0 - 100">
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Indikator Tambahan Tartil/Tahsin -->
                    <div class="accordion mb-3" id="accordionExtraGrades">
                        <div class="accordion-item" style="background:transparent;border:1px solid var(--tpq-border);border-radius:12px;overflow:hidden;">
                            <h2 class="accordion-header" id="headingExtra">
                                <button class="accordion-button collapsed py-2 px-3 small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExtra" aria-expanded="false" aria-controls="collapseExtra" style="background:rgba(255,255,255,0.02);color:var(--tpq-text-secondary);font-weight:600;">
                                    <i class='bx bx-slider-alt text-info me-2'></i> Indikator Lanjutan Tartil / Tahfidz (Opsional)
                                </button>
                            </h2>
                            <div id="collapseExtra" class="accordion-collapse collapse" aria-labelledby="headingExtra" data-bs-parent="#accordionExtraGrades">
                                <div class="accordion-body p-3">
                                    <div class="row g-3">
                                        <div class="col-12 col-sm-4">
                                            <label class="tpq-form-label" for="valMakhraj">Makharijul Huruf</label>
                                            <input type="number" step="0.5" min="0" max="100" name="makharijul_huruf" id="valMakhraj" class="form-control tpq-form-control" value="{{ old('makharijul_huruf', $grade->makharijul_huruf ?? '') }}">
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <label class="tpq-form-label" for="valTajwid">Tajwid Tartil</label>
                                            <input type="number" step="0.5" min="0" max="100" name="tajwid" id="valTajwid" class="form-control tpq-form-control" value="{{ old('tajwid', $grade->tajwid ?? '') }}">
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <label class="tpq-form-label" for="valTartil">Kelancaran Tartil</label>
                                            <input type="number" step="0.5" min="0" max="100" name="kelancaran_tartil" id="valTartil" class="form-control tpq-form-control" value="{{ old('kelancaran_tartil', $grade->kelancaran_tartil ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Penilaian Sikap & Wali Kelas untuk Rapor -->
                    <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class='bx bx-id-card text-warning fs-5'></i>
                            <span class="fw-bold small" style="color:var(--tpq-text-primary);">Pengaturan Rapor Resmi & Penilaian Sikap</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-4">
                                <label class="tpq-form-label" for="valKelakuan">Nilai Kelakuan</label>
                                <input type="text" name="kelakuan" id="valKelakuan" class="form-control tpq-form-control" value="{{ old('kelakuan', $grade->kelakuan ?? '') }}" placeholder="Contoh: Baik / A / B">
                            </div>
                            <div class="col-12 col-sm-4">
                                <label class="tpq-form-label" for="valKerajinan">Nilai Kerajinan</label>
                                <input type="text" name="kerajinan" id="valKerajinan" class="form-control tpq-form-control" value="{{ old('kerajinan', $grade->kerajinan ?? '') }}" placeholder="Contoh: Baik / A / B">
                            </div>
                            <div class="col-12 col-sm-4">
                                <label class="tpq-form-label" for="valKebersihan">Nilai Kebersihan</label>
                                <input type="text" name="kebersihan" id="valKebersihan" class="form-control tpq-form-control" value="{{ old('kebersihan', $grade->kebersihan ?? '') }}" placeholder="Contoh: Baik / A / B">
                            </div>
                            <div class="col-12">
                                <label class="tpq-form-label" for="valWaliKelas">Nama Wali Kelas / Penandatangan Rapor</label>
                                <input type="text" name="wali_kelas" id="valWaliKelas" class="form-control tpq-form-control" value="{{ old('wali_kelas', $grade->wali_kelas ?? 'TRIO NALDO, A.Md.Kom') }}" placeholder="Contoh: TRIO NALDO, A.Md.Kom">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="gradeCapaian">Capaian Hafalan / Jilid Terakhir</label>
                        <input type="text" name="capaian_hafalan" id="gradeCapaian" class="form-control tpq-form-control" value="{{ old('capaian_hafalan', $grade->capaian_hafalan ?? '') }}" placeholder="Contoh: Juz 30 / Iqro Jilid 4">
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
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title fw-bold" id="editAttendanceModalLabel" style="color:var(--tpq-text-primary);">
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
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title fw-bold" id="editPhotoModalLabel" style="color:var(--tpq-text-primary);">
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
                            <i class='bx bx-info-circle text-emerald me-1'></i>Format: JPG, JPEG, PNG, WEBP (maks. 2MB). Foto akan <strong>otomatis diproses berlatar Biru resmi</strong> dengan logo BKS TPQ & TPQ Mushalla Al-Muttaqin.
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

// Custom Modal Tarik Publikasi Rapor
function openUnpublishModal() {
    const modal = document.getElementById('unpublishConfirmModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeUnpublishModal() {
    const modal = document.getElementById('unpublishConfirmModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('unpublishConfirmModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeUnpublishModal();
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
            closeUnpublishModal();
        }
    });

    const form = document.getElementById('unpublishRaporForm');
    const submitBtn = document.getElementById('confirmUnpublishBtn');
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memproses...";
            submitBtn.disabled = true;
        });
    }
});
</script>

<!-- Custom Responsive Unpublish Confirmation Modal (Tarik Publikasi Rapor) -->
<div class="tpq-modal-backdrop" id="unpublishConfirmModal" role="dialog" aria-modal="true" aria-labelledby="unpublishModalTitle">
    <div class="tpq-modal-dialog tpq-modal-warning">
        <div class="tpq-modal-icon-warning">
            <i class='bx bx-undo'></i>
        </div>
        <h5 class="fw-bold mb-2 modal-heading" id="unpublishModalTitle" style="color:var(--tpq-text-primary);">Tarik Publikasi Rapor?</h5>
        
        <div class="p-3 rounded-3 my-3 text-start d-flex align-items-center gap-3" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;background:rgba(245,158,11,0.18);color:#f59e0b;font-size:1.35rem;">
                <i class='bx bx-lock-alt'></i>
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="fw-bold text-truncate" style="color:var(--tpq-text-primary);font-size:0.95rem;">{{ $student->name }}</div>
                <div class="text-secondary small font-monospace" style="font-size:0.78rem;">NIS: {{ $student->nis }} &bull; Program: {{ $student->level }}</div>
            </div>
            <span class="badge bg-warning text-dark px-2 py-1 fw-bold" style="font-size:0.75rem;">Ke Status Draft</span>
        </div>

        <p class="text-secondary small mb-4 text-start leading-relaxed" style="font-size:0.85rem;">
            Apakah Anda yakin ingin menarik kembali penerbitan rapor santri ini?
            <span class="d-block mt-2 p-2 rounded-2" style="background:rgba(239,68,68,0.08);border-left:3px solid #ef4444;color:var(--tpq-text-secondary);">
                <i class='bx bx-info-circle text-warning me-1'></i>
                Status rapor akan kembali menjadi <strong>Draft</strong>. Santri dan wali santri <strong>tidak akan dapat melihat atau mendownload rapor</strong> di portal santri sampai diterbitkan kembali oleh admin.
            </span>
        </p>

        <form id="unpublishRaporForm" action="{{ route('tpq.students.publish-rapor', $student) }}" method="POST">
            @csrf
            <div class="d-flex justify-content-center gap-2 tpq-modal-actions">
                <button type="button" class="btn btn-tpq-outline px-4" onclick="closeUnpublishModal()">
                    <i class='bx bx-x'></i> Batal
                </button>
                <button type="submit" class="btn btn-tpq-warning px-4" id="confirmUnpublishBtn">
                    <i class='bx bx-undo'></i> Ya, Tarik Publikasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
