@extends('layouts.tpq')

@section('title', 'Data Siswa TPQ')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h4 class="text-white fw-bold mb-0 d-flex align-items-center gap-2">
                <i class='bx bxs-user-detail text-emerald'></i> Data Santri TPQ Mushalla Al-Muttaqin
            </h4>
            <span class="badge bg-emerald-subtle text-emerald px-2.5 py-1 rounded-pill d-inline-flex align-items-center gap-1" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);font-size:0.75rem;font-weight:600;">
                <i class='bx bx-check-double'></i> {{ $activeCount }} Santri Aktif
            </span>
        </div>
        <p class="text-secondary mb-0 small">
            Kelola arsip data santri, identitas wali, jenjang kurikulum, dan status keaktifan.
        </p>
    </div>
    
    <div class="tpq-header-actions">
        <a href="{{ route('tpq.students.all-cards') }}" target="_blank" class="btn btn-tpq-gold">
            <i class='bx bx-id-card fs-5'></i> <span>Cetak Semua Kartu QR</span>
        </a>
        <a href="{{ route('tpq.students.create') }}" class="btn btn-tpq-primary">
            <i class='bx bx-plus fs-5'></i> <span>Tambah Santri</span>
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="tpq-card mb-4">
    <div class="tpq-card-body p-3 p-md-4">
        <form action="{{ route('tpq.students') }}" method="GET" class="row g-2 align-items-center">
            <!-- Search Keyword -->
            <div class="col-12 col-md-4 col-xl-5">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                        <i class='bx bx-search'></i>
                    </span>
                    <input type="text" name="search" class="form-control tpq-form-control" placeholder="Cari nama, NIS, wali, atau kelas..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Filter Level / Program -->
            <div class="col-6 col-md-3 col-xl-2">
                <select name="level" class="form-select tpq-form-select" onchange="this.form.submit()">
                    <option value="">Semua Program</option>
                    @foreach($allLevels as $lvl)
                        <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>
                            {{ $lvl === 'Quran' ? 'Al-Qur\'an' : ($lvl === 'TPA' ? 'Iqro\'' : $lvl) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div class="col-6 col-md-2 col-xl-2">
                <select name="status" class="form-select tpq-form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ request('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <!-- Filter Gender -->
            <div class="col-6 col-md-2 col-xl-2">
                <select name="gender" class="form-select tpq-form-select" onchange="this.form.submit()">
                    <option value="">Semua Gender</option>
                    <option value="Laki-laki" {{ request('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="col-6 col-md-1 col-xl-1 d-flex gap-1">
                <button type="submit" class="btn btn-tpq-primary w-100 p-2" title="Cari">
                    <i class='bx bx-filter-alt'></i>
                </button>
                @if(request()->hasAny(['search', 'level', 'status', 'gender']))
                    <a href="{{ route('tpq.students') }}" class="btn btn-tpq-outline p-2 text-danger" title="Reset Filter">
                        <i class='bx bx-reset'></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Students Data Table Card -->
<div class="tpq-card">
    <div class="table-responsive">
        <table class="tpq-table">
            <thead>
                <tr>
                    <th style="width: 250px;">Santri</th>
                    <th>NIS</th>
                    <th>Program</th>
                    <th class="d-none d-md-table-cell">Kelas</th>
                    <th class="d-none d-lg-table-cell">Wali Santri</th>
                    <th class="d-none d-xl-table-cell">Kontak HP</th>
                    <th>Status</th>
                    <th class="text-end" style="min-width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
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
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="student-avatar object-fit-cover shadow-sm" style="width:40px;height:40px;border-radius:12px;">
                                @else
                                    <div class="student-avatar" style="background: {{ $avatarGradient }};">
                                        {{ $initials }}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('tpq.students.show', $student) }}" class="fw-bold text-white text-decoration-none d-block hover-emerald">
                                        {{ $student->name }}
                                    </a>
                                    <small class="text-secondary">{{ $student->gender }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary font-monospace" style="font-size:0.85rem;">{{ $student->nis }}</span>
                        </td>
                        <td>
                            @if($student->level === 'Tahfidz')
                                <span class="badge-program-tahfidz"><i class='bx bxs-medal'></i> Tahfidz</span>
                            @elseif($student->level === 'Tahsin')
                                <span class="badge-program-tahsin"><i class='bx bx-microphone'></i> Tahsin</span>
                            @elseif(in_array($student->level, ['Quran', "Al-Qur'an"]))
                                <span class="badge-program-quran"><i class='bx bx-book-bookmark'></i> Al-Qur'an</span>
                            @else
                                <span class="badge-program-tpa"><i class='bx bx-book-open'></i> Iqro'</span>
                            @endif
                        </td>
                        <td class="d-none d-md-table-cell text-secondary">
                            {{ $student->class ?? '-' }}
                        </td>
                        <td class="d-none d-lg-table-cell text-secondary">
                            {{ $student->guardian_name ?? '-' }}
                        </td>
                        <td class="d-none d-xl-table-cell text-secondary">
                            @if($student->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $student->phone) }}" target="_blank" class="text-emerald small text-decoration-none d-inline-flex align-items-center gap-1">
                                    <i class='bx bxl-whatsapp'></i> {{ $student->phone }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($student->status === 'Aktif')
                                <span class="badge-status-active">Aktif</span>
                            @else
                                <span class="badge-status-inactive">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('tpq.students.card', $student) }}" target="_blank" class="btn btn-sm btn-tpq-outline p-1 px-2 text-info d-inline-flex align-items-center justify-content-center" title="Cetak Kartu Santri & QR Kehadiran">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="1.05rem" height="1.05rem" fill="currentColor">
                                        <path fill-rule="evenodd" d="M2 2h7v7H2V2zm1 1v5h5V3H3zm1 1h3v3H4V4zM15 2h7v7h-7V2zm1 1v5h5V3h-5zm1 1h3v3h-3V4zM2 15h7v7H2v-7zm1 1v5h5v-5H3zm1 1h3v3H4v-3zm9-13h2v4h-2V2zm-1 5h4v2h-4V7zm1 4h2v2h-2v-2zM2 11h4v2H2v-2zm5 0h2v2H7v-2zm8 0h3v2h-3v-2zm4 0h3v2h-3v-2zm-9 4h2v4h-2v-4zm3 0h2v2h-2v-2zm2 2h3v2h-3v-2zm-2 2h2v2h-2v-2zm4 0h3v2h-3v-2zm-2 2h2v2h-2v-2zm-5 0h2v2h-2v-2zm-3-2h2v2h-2v-2z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('tpq.students.show', $student) }}" class="btn btn-sm btn-tpq-outline p-1 px-2" title="Lihat Profil">
                                    <i class='bx bx-show'></i>
                                </a>
                                <a href="{{ route('tpq.students.edit', $student) }}" class="btn btn-sm btn-tpq-outline p-1 px-2 text-warning" title="Edit Data">
                                    <i class='bx bx-edit'></i>
                                </a>
                                <form action="{{ route('tpq.students.destroy', $student) }}" method="POST" class="d-inline delete-confirm" data-student-name="{{ $student->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-tpq-outline p-1 px-2 text-danger" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="py-4">
                                <i class='bx bx-search-alt fs-1 text-muted d-block mb-3'></i>
                                <h6 class="text-white fw-bold">Data Santri Tidak Ditemukan</h6>
                                <p class="text-secondary small mb-3">Tidak ada data yang cocok dengan kriteria pencarian Anda.</p>
                                <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-tpq-outline me-2">Reset Pencarian</a>
                                <a href="{{ route('tpq.students.create') }}" class="btn btn-sm btn-tpq-primary">+ Tambah Santri Baru</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($students->hasPages())
        <div class="tpq-card-footer d-flex flex-wrap align-items-center justify-content-between gap-3">
            <small class="text-secondary">
                Menampilkan <strong>{{ $students->firstItem() }}</strong> – <strong>{{ $students->lastItem() }}</strong> dari <strong>{{ $students->total() }}</strong> santri
            </small>
            <div>
                {{ $students->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @else
        <div class="tpq-card-footer text-secondary small">
            Menampilkan {{ $students->count() }} dari total {{ $totalCount }} santri terdata.
        </div>
    @endif
</div>
@endsection
