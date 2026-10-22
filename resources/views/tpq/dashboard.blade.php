@extends('layouts.tpq')

@section('title', 'Dashboard TPQ')

@section('content')
<!-- Hero Welcome Banner -->
<div class="tpq-hero-panel p-4 p-md-5 mb-4 position-relative">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="brand-badge"><i class='bx bxs-star me-1'></i> TPQ Mushalla Al-Muttaqin</span>
                <span class="badge bg-white/10 text-white rounded-pill px-3 py-1" style="background:rgba(255,255,255,0.15);font-size:0.75rem;">
                    <i class='bx bx-check-shield text-emerald me-1'></i> Sistem Aktif & Sinkron
                </span>
            </div>
            
            <h2 class="text-white fw-bold display-6 mb-2">
                Kelola Santri & Bimbingan Al-Qur'an Lebih Rapi
            </h2>
            
            <p class="text-white-50 lead mb-4" style="font-size:1.05rem;max-width:620px;">
                Pantau perkembangan hafalan, tartil tajwid, serta data administrasi seluruh santri TPQ Mushalla Al-Muttaqin secara terpadu dan modern.
            </p>
            
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('tpq.students') }}" class="btn btn-tpq-gold">
                    <i class='bx bx-group'></i> Kelola Data Siswa
                </a>
                <a href="{{ route('tpq.students.create') }}" class="btn btn-tpq-outline text-white">
                    <i class='bx bx-user-plus'></i> Tambah Santri Baru
                </a>
            </div>
        </div>
        
        <div class="col-lg-4 text-center d-none d-lg-block">
            <div class="position-relative d-inline-block">
                <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ" class="rounded-circle shadow-lg" style="width:120px;height:120px;object-fit:cover;border:4px solid rgba(255,255,255,0.25);">
                <div class="mt-3 text-white fw-bold">TPQ Mushalla Al-Muttaqin</div>
                <small class="text-emerald d-block" style="font-weight:600;">TPA • TAHSIN • TAHFIDZ</small>
            </div>
        </div>
    </div>
</div>

<!-- Key Stat Widgets -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <!-- Total Santri -->
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Total Santri</span>
                    <div class="stat-value text-emerald">{{ $totalStudents }}</div>
                    <small class="text-secondary">Santri terdaftar</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bxs-user-pin'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Santri Aktif -->
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Santri Aktif</span>
                    <div class="stat-value text-white">{{ $activeStudents }}</div>
                    <small class="text-emerald"><i class='bx bx-check-circle me-1'></i>{{ $totalStudents > 0 ? round(($activeStudents/$totalStudents)*100) : 100 }}% Aktif Belajar</small>
                </div>
                <div class="stat-icon-wrapper icon-cyan">
                    <i class='bx bx-book-reader'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Tahfidz -->
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Tahfidz Qur'an</span>
                    <div class="stat-value text-warning">{{ $tahfidzStudents }}</div>
                    <small class="text-secondary">Target Juz 'Amma</small>
                </div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class='bx bxs-medal'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TPA & Tahsin -->
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">TPA & Tahsin</span>
                    <div class="stat-value text-info">{{ $tpaStudents + $tahsinStudents }}</div>
                    <small class="text-secondary">{{ $tpaStudents }} TPA • {{ $tahsinStudents }} Tahsin</small>
                </div>
                <div class="stat-icon-wrapper icon-purple">
                    <i class='bx bx-layer'></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Bar Chart Program -->
    <div class="col-12 col-xl-8">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <div>
                    <h6 class="mb-0 text-white fw-bold"><i class='bx bx-bar-chart-alt-2 text-emerald me-2'></i>Sebaran Santri Berdasarkan Program</h6>
                    <small class="text-secondary">Statistik santri di setiap jenjang pembelajaran</small>
                </div>
                <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-tpq-outline">
                    <span>Lihat Rincian</span> <i class='bx bx-chevron-right'></i>
                </a>
            </div>
            <div class="tpq-card-body">
                <div style="height: 290px; position: relative;">
                    <canvas id="programBarChart"></canvas>
                </div>
            </div>
            <div class="tpq-card-footer">
                <div class="row text-center g-2">
                    <div class="col-4 border-end" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary small d-block">TPA / Iqro'</span>
                        <strong class="text-emerald fs-5">{{ $tpaStudents }}</strong>
                    </div>
                    <div class="col-4 border-end" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary small d-block">Tahsin Tartil</span>
                        <strong class="text-info fs-5">{{ $tahsinStudents }}</strong>
                    </div>
                    <div class="col-4">
                        <span class="text-secondary small d-block">Tahfidz Santri</span>
                        <strong class="text-warning fs-5">{{ $tahfidzStudents }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doughnut Chart Distribution -->
    <div class="col-12 col-xl-4">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="mb-0 text-white fw-bold"><i class='bx bx-pie-chart-alt-2 text-warning me-2'></i>Proporsi Program</h6>
            </div>
            <div class="tpq-card-body d-flex flex-column align-items-center justify-content-center">
                <div style="height: 210px; width: 100%; position: relative;">
                    <canvas id="programPieChart"></canvas>
                </div>
                
                <div class="w-100 mt-4 space-y-2">
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 mb-2" style="background:rgba(255,255,255,0.03);">
                        <span class="d-flex align-items-center gap-2 small text-white">
                            <span style="width:10px;height:10px;border-radius:50%;background:#10b981;"></span>
                            TPA (Taman Pendidikan Al-Qur'an)
                        </span>
                        <span class="badge bg-emerald-subtle text-emerald">{{ $tpaStudents }}</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 mb-2" style="background:rgba(255,255,255,0.03);">
                        <span class="d-flex align-items-center gap-2 small text-white">
                            <span style="width:10px;height:10px;border-radius:50%;background:#0ea5e9;"></span>
                            Tahsin (Standar Tartil)
                        </span>
                        <span class="badge bg-info-subtle text-info">{{ $tahsinStudents }}</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:rgba(255,255,255,0.03);">
                        <span class="d-flex align-items-center gap-2 small text-white">
                            <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;"></span>
                            Tahfidz (Hafalan Santri)
                        </span>
                        <span class="badge bg-warning-subtle text-warning">{{ $tahfidzStudents }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Students Table -->
<div class="tpq-card">
    <div class="tpq-card-header">
        <div>
            <h6 class="mb-0 text-white fw-bold"><i class='bx bx-user-check text-emerald me-2'></i>Santri Terbaru Terdaftar</h6>
            <small class="text-secondary">Daftar registrasi santri terbaru di TPQ Mushalla Al-Muttaqin</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-tpq-primary">
                <i class='bx bx-list-ul'></i> Lihat Semua ({{ $totalStudents }})
            </a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="tpq-table">
            <thead>
                <tr>
                    <th>Santri</th>
                    <th>NIS</th>
                    <th>Program</th>
                    <th class="d-none d-md-table-cell">Kelas</th>
                    <th class="d-none d-lg-table-cell">Wali Santri</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($newStudents as $student)
                    @php
                        $initials = strtoupper(substr($student->name, 0, 2));
                        $isTahfidz = $student->level === 'Tahfidz';
                        $isTahsin = $student->level === 'Tahsin';
                        $avatarGradient = $isTahfidz 
                            ? 'linear-gradient(135deg, #f59e0b, #d97706)' 
                            : ($isTahsin ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' : 'linear-gradient(135deg, #10b981, #059669)');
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
                                    <span class="fw-bold text-white d-block">{{ $student->name }}</span>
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
                            @else
                                <span class="badge-program-tpa"><i class='bx bx-book-open'></i> TPA</span>
                            @endif
                        </td>
                        <td class="d-none d-md-table-cell text-secondary">
                            {{ $student->class ?? '-' }}
                        </td>
                        <td class="d-none d-lg-table-cell text-secondary">
                            {{ $student->guardian_name ?? '-' }}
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
                                <a href="{{ route('tpq.students.show', $student) }}" class="btn btn-sm btn-tpq-outline p-1 px-2" title="Detail">
                                    <i class='bx bx-show'></i>
                                </a>
                                <a href="{{ route('tpq.students.edit', $student) }}" class="btn btn-sm btn-tpq-outline p-1 px-2 text-warning" title="Edit">
                                    <i class='bx bx-edit'></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class='bx bx-folder-open fs-1 text-muted d-block mb-2'></i>
                            Belum ada santri terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labels = ['TPA', 'Tahsin', 'Tahfidz'];
        const dataValues = [{{ $tpaStudents }}, {{ $tahsinStudents }}, {{ $tahfidzStudents }}];
        const colors = ['#10b981', '#0ea5e9', '#f59e0b'];

        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        // Bar Chart
        const barCanvas = document.getElementById('programBarChart');
        if (barCanvas) {
            new Chart(barCanvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Santri',
                        data: dataValues,
                        backgroundColor: colors.map(c => c + 'aa'),
                        borderColor: colors,
                        borderWidth: 2,
                        borderRadius: 10,
                        borderSkipped: false,
                        barThickness: 45
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f1c30',
                            titleColor: '#fff',
                            bodyColor: '#34d399',
                            borderColor: 'rgba(16,185,129,0.3)',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 2 },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Doughnut Chart
        const pieCanvas = document.getElementById('programPieChart');
        if (pieCanvas) {
            new Chart(pieCanvas, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: dataValues,
                        backgroundColor: colors,
                        borderColor: '#0f1c30',
                        borderWidth: 4,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
