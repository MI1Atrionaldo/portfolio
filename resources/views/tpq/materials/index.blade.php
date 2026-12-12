@extends('layouts.tpq')

@section('title', 'Materi & Media Pembelajaran')

@section('content')
<!-- Header Page Title & Action -->
<div class="mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
    <div>
        <h4 class="text-white fw-bold mb-1 d-flex align-items-center gap-2">
            <i class='bx bxs-graduation text-purple' style="color:#c084fc;"></i> Media & Materi Pembelajaran Santri
        </h4>
        <p class="text-secondary small mb-0">Kelola materi belajar, modul edukasi, video bimbingan, serta kuis interaktif ramah anak.</p>
    </div>

    <div class="tpq-header-actions">
        <a href="{{ route('tpq.materials.orders') }}" class="btn btn-tpq-outline border-warning text-warning">
            <i class='bx bxs-shopping-bag fs-5'></i> <span>Pesanan Modul PDF</span>
        </a>
        <a href="{{ route('tpq.materials.leaderboard') }}" class="btn btn-tpq-gold">
            <i class='bx bxs-trophy fs-5'></i> <span>Prestasi & Bintang Santri</span>
        </a>
        <a href="{{ route('tpq.materials.create') }}" class="btn btn-tpq-primary">
            <i class='bx bx-plus-circle fs-5'></i> <span>Tambah Materi Baru</span>
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Total Materi</span>
                    <div class="stat-value text-emerald">{{ $stats['total_materials'] }}</div>
                    <small class="text-secondary">Modul & Media Aktif</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bx-book-open'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Kuis Interaktif</span>
                    <div class="stat-value text-info">{{ $stats['total_quizzes'] }}</div>
                    <small class="text-secondary">{{ $stats['total_questions'] }} Butir Soal Latihan</small>
                </div>
                <div class="stat-icon-wrapper icon-blue">
                    <i class='bx bx-help-circle'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Pengerjaan Kuis</span>
                    <div class="stat-value text-warning">{{ $stats['total_attempts'] }}</div>
                    <small class="text-secondary">Total Sesi Latihan Santri</small>
                </div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class='bx bx-task'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Bintang Diraih</span>
                    <div class="stat-value" style="color:#f43f5e;">{{ $stats['total_stars'] }} ⭐</div>
                    <small class="text-secondary">Poin Prestasi Santri</small>
                </div>
                <div class="stat-icon-wrapper icon-purple">
                    <i class='bx bxs-star'></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="tpq-card p-3 mb-4">
    <form action="{{ route('tpq.materials.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                    <i class='bx bx-search'></i>
                </span>
                <input type="text" name="search" class="form-control tpq-form-control" placeholder="Cari judul atau ringkasan materi..." value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-6 col-md-3">
            <select name="category" class="form-select tpq-form-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="level" class="form-select tpq-form-select" onchange="this.form.submit()">
                <option value="">Semua Level</option>
                <option value="Semua" {{ request('level') === 'Semua' ? 'selected' : '' }}>Semua Program</option>
                <option value="TPA" {{ request('level') === 'TPA' ? 'selected' : '' }}>Iqro'</option>
                <option value="Quran" {{ in_array(request('level'), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Khusus Al-Qur'an</option>
                <option value="Tahsin" {{ request('level') === 'Tahsin' ? 'selected' : '' }}>Tahsin</option>
                <option value="Tahfidz" {{ request('level') === 'Tahfidz' ? 'selected' : '' }}>Tahfidz</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-tpq-primary flex-grow-1">Filter</button>
            @if(request()->anyFilled(['search', 'category', 'level']))
                <a href="{{ route('tpq.materials.index') }}" class="btn btn-sm btn-tpq-outline text-secondary" title="Reset Filter">
                    <i class='bx bx-reset'></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Learning Materials Grid -->
<div class="row g-4 mb-4">
    @forelse($materials as $material)
        @php
            $themeColors = [
                'emerald' => ['border' => 'rgba(16, 185, 129, 0.4)', 'bg' => 'rgba(16, 185, 129, 0.12)', 'text' => '#34d399'],
                'gold' => ['border' => 'rgba(245, 158, 11, 0.4)', 'bg' => 'rgba(245, 158, 11, 0.12)', 'text' => '#fbbf24'],
                'sky' => ['border' => 'rgba(14, 165, 233, 0.4)', 'bg' => 'rgba(14, 165, 233, 0.12)', 'text' => '#38bdf8'],
                'rose' => ['border' => 'rgba(244, 63, 94, 0.4)', 'bg' => 'rgba(244, 63, 94, 0.12)', 'text' => '#fb7185'],
                'purple' => ['border' => 'rgba(168, 85, 247, 0.4)', 'bg' => 'rgba(168, 85, 247, 0.12)', 'text' => '#c084fc'],
            ];
            $curTheme = $themeColors[$material->color_theme] ?? $themeColors['emerald'];
        @endphp
        <div class="col-12 col-md-6 col-xl-6">
            <div class="tpq-card h-100 d-flex flex-column" style="border-top: 3px solid {{ $curTheme['text'] }};">
                <div class="tpq-card-body p-4 flex-grow-1">
                    <!-- Category & Level Badges -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background:{{ $curTheme['bg'] }};color:{{ $curTheme['text'] }};border:1px solid {{ $curTheme['border'] }};font-size:0.75rem;">
                            <i class='bx {{ $material->badge_icon }} me-1'></i>{{ $material->category }}
                        </span>

                        <div class="d-flex align-items-center gap-1">
                            <span class="badge bg-secondary-subtle text-light" style="font-size:0.7rem;">
                                Level: {{ $material->level }}
                            </span>
                            @if($material->media_type === 'video_link')
                                <span class="badge bg-danger-subtle text-danger" style="font-size:0.7rem;"><i class='bx bx-video'></i> Video</span>
                            @elseif($material->media_type === 'document')
                                <span class="badge bg-info-subtle text-info" style="font-size:0.7rem;"><i class='bx bx-file'></i> PDF/Doc</span>
                            @else
                                <span class="badge bg-success-subtle text-success" style="font-size:0.7rem;"><i class='bx bx-book-reader'></i> Bacaan</span>
                            @endif

                            @if($material->is_for_sale)
                                <span class="badge" style="background:rgba(245,158,11,0.2);color:#fbbf24;font-size:0.7rem;">
                                    <i class='bx bxs-tag me-1'></i>{{ $material->formatted_promo_price ?: $material->formatted_price }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Material Title -->
                    <h5 class="text-white fw-bold mb-2">
                        <a href="{{ route('santri.materi', $material) }}" target="_blank" class="text-white text-decoration-none hover-emerald">
                            {{ $material->title }}
                        </a>
                    </h5>

                    <!-- Summary -->
                    <p class="text-secondary small mb-4 lh-base" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                        {{ $material->summary }}
                    </p>

                    <!-- Quiz & Exercise Status Card -->
                    <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        @if($material->quiz)
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;background:rgba(245,158,11,0.15);color:#fbbf24;font-size:1.1rem;">
                                        ⭐
                                    </div>
                                    <div>
                                        <span class="d-block text-white fw-semibold small">{{ $material->quiz->title }}</span>
                                        <small class="text-secondary">{{ $material->quiz->questions->count() }} Pertanyaan • Hadiah 3 Bintang</small>
                                    </div>
                                </div>
                                <a href="{{ route('tpq.materials.quiz', $material) }}" class="btn btn-sm btn-tpq-gold py-1 px-2" style="font-size:0.75rem;">
                                    <i class='bx bx-cog'></i> Kelola Soal
                                </a>
                            </div>
                        @else
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-secondary small"><i class='bx bx-info-circle me-1'></i>Belum ada kuis latihan</span>
                                <a href="{{ route('tpq.materials.quiz', $material) }}" class="btn btn-sm btn-tpq-outline py-1 px-2" style="font-size:0.75rem;">
                                    <i class='bx bx-plus'></i> Buat Kuis
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer with Views, Link & Action Buttons -->
                <div class="tpq-card-footer d-flex flex-wrap align-items-center justify-content-between gap-2 p-3">
                    <div class="text-secondary small d-flex align-items-center gap-3" style="font-size:0.78rem;">
                        <span><i class='bx bx-show me-1'></i>{{ $material->views_count }} santri baca</span>
                        @if($material->quiz)
                            <span><i class='bx bx-check-double text-emerald me-1'></i>{{ $material->quiz->attempts->count() }} dikerjakan</span>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-1">
                        <a href="{{ route('santri.materi', $material) }}" target="_blank" class="btn btn-sm btn-tpq-outline" title="Lihat Tampilan Santri">
                            <i class='bx bx-show'></i> Pratinjau
                        </a>
                        <a href="{{ route('tpq.materials.edit', $material) }}" class="btn btn-sm btn-tpq-outline" title="Edit Materi">
                            <i class='bx bx-edit'></i>
                        </a>
                        <form action="{{ route('tpq.materials.destroy', $material) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini beserta seluruh soal kuisnya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-tpq-outline text-danger" title="Hapus Materi">
                                <i class='bx bx-trash'></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="student-avatar mx-auto mb-3" style="width:80px;height:80px;background:rgba(255,255,255,0.04);font-size:2.5rem;">
                📚
            </div>
            <h5 class="text-white fw-bold">Belum Ada Materi Pembelajaran</h5>
            <p class="text-secondary small mb-3">Mulai tambahkan materi pertama untuk pembelajaran santri TPQ Mushalla Al-Muttaqin.</p>
            <a href="{{ route('tpq.materials.create') }}" class="btn btn-tpq-primary">
                <i class='bx bx-plus-circle'></i> Tambah Materi Sekarang
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $materials->links('pagination::bootstrap-5') }}
</div>
@endsection
