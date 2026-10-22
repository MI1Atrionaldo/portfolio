@extends('layouts.tpq')

@section('title', 'Prestasi & Bintang Santri (Leaderboard)')

@section('content')
<!-- Back Breadcrumb & Controls -->
<div class="mb-4 d-flex align-items-center justify-content-between">
    <a href="{{ route('tpq.materials.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Media & Materi
    </a>
</div>

<!-- Header Hero -->
<div class="tpq-card mb-4 p-4" style="background:linear-gradient(135deg, rgba(245,158,11,0.2) 0%, rgba(15,28,48,0.95) 100%);border-color:rgba(245,158,11,0.35);">
    <div class="d-flex align-items-center gap-3">
        <div class="student-avatar shadow" style="width:68px;height:68px;background:linear-gradient(135deg,#f59e0b,#d97706);font-size:2rem;border-radius:20px;">
            🏆
        </div>
        <div>
            <h4 class="text-white fw-bold mb-1">Papan Prestasi Bintang Santri TPQ</h4>
            <p class="text-secondary small mb-0">Daftar santri teraktif yang gemar belajar dan menyelesaikan latihan soal kuis interaktif.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Students Column -->
    <div class="col-12 col-xl-5">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bxs-medal text-warning me-2'></i>Top 10 Santri Bintang Terbanyak</h6>
            </div>
            <div class="tpq-card-body p-0">
                <div class="table-responsive">
                    <table class="tpq-table">
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Santri</th>
                                <th>Bintang</th>
                                <th>Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topStudents as $rank => $ts)
                                <tr>
                                    <td>
                                        @if($rank === 0)
                                            <span class="badge rounded-circle p-2 bg-warning text-dark fw-bold" style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;">🥇</span>
                                        @elseif($rank === 1)
                                            <span class="badge rounded-circle p-2 bg-secondary text-white fw-bold" style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;">🥈</span>
                                        @elseif($rank === 2)
                                            <span class="badge rounded-circle p-2 bg-danger text-white fw-bold" style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;">🥉</span>
                                        @else
                                            <span class="text-secondary fw-bold ms-2">#{{ $rank + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ts->student)
                                            <a href="{{ route('tpq.students.show', $ts->student) }}" class="text-white fw-bold text-decoration-none hover-emerald d-block">
                                                {{ $ts->student->name }}
                                            </a>
                                        @else
                                            <span class="text-white fw-bold d-block">Santri #{{ $ts->student_id }}</span>
                                        @endif
                                        <small class="text-secondary">{{ $ts->total_attempts ?? 0 }} kali latihan</small>
                                    </td>
                                    <td>
                                        <strong class="text-warning fs-6">{{ $ts->total_stars }} ⭐</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-emerald-subtle text-emerald">{{ round($ts->avg_score) }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary small">
                                        Belum ada data pengerjaan kuis santri.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attempts Column -->
    <div class="col-12 col-xl-7">
        <div class="tpq-card h-100">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-time-five text-info me-2'></i>Sesi Latihan Kuis Terbaru</h6>
            </div>
            <div class="tpq-card-body p-0">
                <div class="table-responsive">
                    <table class="tpq-table">
                        <thead>
                            <tr>
                                <th>Santri</th>
                                <th>Judul Kuis</th>
                                <th>Nilai & Bintang</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attempts as $att)
                                <tr>
                                    <td>
                                        <strong class="text-white d-block">{{ $att->student->name ?? 'Santri' }}</strong>
                                        <small class="text-secondary font-monospace">{{ $att->student->nis ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <span class="text-white small d-block">{{ $att->quiz->title ?? 'Kuis' }}</span>
                                        <small class="text-emerald">{{ $att->quiz->material->category ?? 'Pembelajaran' }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge {{ $att->score >= 80 ? 'bg-success-subtle text-emerald' : 'bg-warning-subtle text-warning' }} fw-bold">
                                                {{ $att->score }}
                                            </span>
                                            <span class="text-warning small">
                                                {{ str_repeat('⭐', $att->stars_earned) }}
                                            </span>
                                        </div>
                                        <small class="text-secondary d-block" style="font-size:0.72rem;">{{ $att->correct_answers }}/{{ $att->total_questions }} Benar</small>
                                    </td>
                                    <td>
                                        <span class="text-secondary small">{{ optional($att->completed_at)->diffForHumans() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary small">
                                        Belum ada catatan pengerjaan kuis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tpq-card-footer p-3">
                {{ $attempts->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
