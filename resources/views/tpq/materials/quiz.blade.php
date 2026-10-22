@extends('layouts.tpq')

@section('title', 'Kelola Soal Kuis • ' . $material->title)

@section('content')
<!-- Back Breadcrumb & Controls -->
<div class="mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <a href="{{ route('tpq.materials.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 hover-white">
        <i class='bx bx-arrow-back'></i> Kembali ke Daftar Materi
    </a>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('santri.kuis', $quiz) }}" target="_blank" class="btn btn-sm btn-tpq-gold">
            <i class='bx bx-play-circle'></i> Uji Coba Kuis Santri
        </a>
        <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
            <i class='bx bx-plus-circle'></i> Tambah Soal Baru
        </button>
    </div>
</div>

<!-- Header Quiz Info Card -->
<div class="tpq-card mb-4 p-4" style="background:linear-gradient(135deg, rgba(168,85,247,0.15) 0%, rgba(15,28,48,0.95) 100%);border-color:rgba(168,85,247,0.35);">
    <div class="row align-items-center g-3">
        <div class="col-auto">
            <div class="student-avatar shadow" style="width:64px;height:64px;background:linear-gradient(135deg,#c084fc,#9333ea);font-size:1.8rem;border-radius:18px;">
                ⭐
            </div>
        </div>
        <div class="col">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge bg-purple-subtle text-light" style="background:rgba(168,85,247,0.25);border:1px solid rgba(168,85,247,0.4);font-size:0.75rem;">
                    Kuis Interaktif Anak
                </span>
                <span class="badge bg-secondary-subtle text-light" style="font-size:0.75rem;">
                    Level: {{ $quiz->level }}
                </span>
                <span class="badge bg-warning-subtle text-warning" style="font-size:0.75rem;">
                    Hadiah Maksimal: {{ $quiz->reward_stars }} Bintang ⭐
                </span>
            </div>
            <h4 class="text-white fw-bold mb-1">{{ $quiz->title }}</h4>
            <p class="text-secondary small mb-0">Materi Terkait: <strong class="text-emerald">{{ $material->title }}</strong></p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Questions List (Left/Main Column) -->
    <div class="col-12 col-xl-8">
        <div class="tpq-card">
            <div class="tpq-card-header d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white fw-bold mb-0"><i class='bx bx-list-check text-warning me-2'></i>Daftar Soal Latihan ({{ $quiz->questions->count() }} Soal)</h6>
                    <small class="text-secondary">Soal pilihan ganda yang akan dikerjakan santri</small>
                </div>
                <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                    <i class='bx bx-plus'></i> Tambah Soal
                </button>
            </div>

            <div class="tpq-card-body p-4">
                @forelse($quiz->questions as $index => $q)
                    <div class="p-3 p-md-4 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-pill bg-emerald-subtle text-emerald px-2 py-1 fw-bold" style="font-size:0.75rem;">
                                    Soal #{{ $index + 1 }}
                                </span>
                                <span class="badge bg-secondary-subtle text-light" style="font-size:0.72rem;">
                                    {{ $q->points }} Poin
                                </span>
                            </div>

                            <form action="{{ route('tpq.materials.questions.destroy', $q) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pertanyaan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-tpq-outline text-danger py-0 px-2" style="font-size:0.75rem;" title="Hapus Soal">
                                    <i class='bx bx-trash'></i> Hapus
                                </button>
                            </form>
                        </div>

                        <!-- Pertanyaan -->
                        <h6 class="text-white fw-semibold mb-2 lh-base">{{ $q->question }}</h6>

                        <!-- Teks Arab jika ada -->
                        @if($q->arabic_text)
                            <div class="p-2 px-3 rounded-2 text-center my-2" style="background:rgba(16,185,129,0.08);border:1px dashed var(--tpq-border-emerald);">
                                <span class="font-amiri fs-4 text-warning fw-bold">{{ $q->arabic_text }}</span>
                            </div>
                        @endif

                        <!-- Opsi Jawaban Grid -->
                        <div class="row g-2 mt-2">
                            @php
                                $options = [
                                    'A' => $q->option_a,
                                    'B' => $q->option_b,
                                    'C' => $q->option_c,
                                    'D' => $q->option_d,
                                ];
                            @endphp
                            @foreach($options as $optKey => $optVal)
                                @if(!empty($optVal))
                                    @php
                                        $isCorrect = ($q->correct_answer === $optKey);
                                    @endphp
                                    <div class="col-12 col-sm-6">
                                        <div class="p-2 px-3 rounded-2 small d-flex align-items-center gap-2" style="background:{{ $isCorrect ? 'rgba(16,185,129,0.15)' : 'rgba(255,255,255,0.02)' }};border:1px solid {{ $isCorrect ? 'var(--tpq-emerald)' : 'var(--tpq-border)' }};color:{{ $isCorrect ? '#34d399' : '#cbd5e1' }};">
                                            <span class="badge {{ $isCorrect ? 'bg-success' : 'bg-dark' }}" style="font-size:0.7rem;">{{ $optKey }}</span>
                                            <span class="flex-grow-1">{{ $optVal }}</span>
                                            @if($isCorrect)
                                                <i class='bx bxs-check-circle text-emerald fs-5'></i>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Penjelasan Jawaban -->
                        @if($q->explanation)
                            <div class="mt-3 p-2 px-3 rounded-2 small" style="background:rgba(14,165,233,0.08);border-left:3px solid #38bdf8;color:#94a3b8;">
                                <strong class="text-info d-block mb-1"><i class='bx bx-info-circle me-1'></i>Penjelasan untuk Santri:</strong>
                                {{ $q->explanation }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-secondary">
                        <i class='bx bx-edit text-muted' style="font-size:3rem;"></i>
                        <p class="mt-2 mb-3">Belum ada soal latihan untuk kuis ini.</p>
                        <button type="button" class="btn btn-sm btn-tpq-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                            <i class='bx bx-plus-circle'></i> Tambah Soal Pertama
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Student Attempts Column (Right Column) -->
    <div class="col-12 col-xl-4">
        <div class="tpq-card">
            <div class="tpq-card-header">
                <h6 class="text-white fw-bold mb-0"><i class='bx bx-history text-info me-2'></i>Riwayat Pengerjaan Santri</h6>
                <small class="text-secondary">{{ $quiz->attempts->count() }} Santri</small>
            </div>

            <div class="tpq-card-body p-0">
                <div class="table-responsive">
                    <table class="tpq-table">
                        <thead>
                            <tr>
                                <th>Santri</th>
                                <th>Skor</th>
                                <th>Bintang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($quiz->attempts->take(10) as $attempt)
                                <tr>
                                    <td>
                                        <strong class="text-white d-block small">{{ $attempt->student->name ?? 'Santri' }}</strong>
                                        <small class="text-secondary font-monospace" style="font-size:0.72rem;">{{ optional($attempt->completed_at)->format('d M H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $attempt->score >= 80 ? 'bg-success-subtle text-emerald' : 'bg-warning-subtle text-warning' }} fw-bold">
                                            {{ $attempt->score }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-warning small fw-bold">
                                            {{ str_repeat('⭐', $attempt->stars_earned) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-secondary small">
                                        Belum ada santri yang menyelesaikan kuis ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Soal Baru -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:#0f1c30;border:1px solid var(--tpq-border-emerald);">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="addQuestionModalLabel">
                    <i class='bx bx-plus-circle text-purple me-2' style="color:#c084fc;"></i>Tambah Butir Soal Latihan Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tpq.materials.questions.store', $quiz) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Teks Pertanyaan -->
                    <div class="mb-3">
                        <label class="tpq-form-label" for="qText">Teks Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="question" id="qText" rows="2" class="form-control tpq-form-control" placeholder="Contoh: Manakah yang termasuk huruf halqi (tenggorokan)?" required></textarea>
                    </div>

                    <!-- Teks Arab Opsional -->
                    <div class="mb-3">
                        <label class="tpq-form-label" for="qArabic">Teks Arab / Potongan Ayat / Huruf Hijaiyah <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                        <input type="text" name="arabic_text" id="qArabic" class="form-control tpq-form-control font-amiri" dir="rtl" placeholder="Contoh: ع - ح - خ">
                        <small class="text-secondary" style="font-size:0.75rem;">Akan ditampilkan dalam ukuran besar di tengah soal.</small>
                    </div>

                    <!-- Pilihan Jawaban A, B, C, D -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="tpq-form-label">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="option_a" class="form-control tpq-form-control" placeholder="Teks pilihan A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="tpq-form-label">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="option_b" class="form-control tpq-form-control" placeholder="Teks pilihan B" required>
                        </div>
                        <div class="col-md-6">
                            <label class="tpq-form-label">Pilihan C <span class="text-danger">*</span></label>
                            <input type="text" name="option_c" class="form-control tpq-form-control" placeholder="Teks pilihan C" required>
                        </div>
                        <div class="col-md-6">
                            <label class="tpq-form-label">Pilihan D <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span></label>
                            <input type="text" name="option_d" class="form-control tpq-form-control" placeholder="Teks pilihan D (bisa dikosongkan)">
                        </div>
                    </div>

                    <!-- Kunci Jawaban & Bobot Poin -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="tpq-form-label">Kunci Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="correct_answer" class="form-select tpq-form-select" required>
                                <option value="A">Pilihan A</option>
                                <option value="B">Pilihan B</option>
                                <option value="C">Pilihan C</option>
                                <option value="D">Pilihan D</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="tpq-form-label">Bobot Poin Soal <span class="text-danger">*</span></label>
                            <input type="number" name="points" class="form-control tpq-form-control" value="25" min="5" max="100" required>
                        </div>
                    </div>

                    <!-- Penjelasan Ramah Anak -->
                    <div class="mb-3">
                        <label class="tpq-form-label" for="qExpl">Penjelasan / Ulasan Jawaban (Feedback Ramah Anak)</label>
                        <textarea name="explanation" id="qExpl" rows="2" class="form-control tpq-form-control" placeholder="Contoh: Masya Allah benar! Huruf 'Ain dan Ha keluar dari tengah tenggorokan..."></textarea>
                    </div>
                </div>

                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-primary">
                        <i class='bx bx-save'></i> Simpan Pertanyaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
