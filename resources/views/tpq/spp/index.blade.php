@extends('layouts.tpq')

@section('title', 'Kas & SPP Iuran Santri')

@push('styles')
<style>
    /* ==========================================================================
       SPP MANAGEMENT PREMIUM RESPONSIVE STYLING
       ========================================================================== */

    /* Segmented Control Tabs Navigation */
    .spp-segmented-tabs {
        display: inline-flex;
        align-items: center;
        background: rgba(15, 28, 48, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 5px;
        gap: 4px;
        overflow-x: auto;
        max-width: 100%;
        -webkit-overflow-scrolling: touch;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    
    [data-bs-theme="light"] .spp-segmented-tabs {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
    }

    .spp-tab-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 0.86rem;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .spp-tab-item:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.06);
    }

    [data-bs-theme="light"] .spp-tab-item {
        color: #475569;
    }
    [data-bs-theme="light"] .spp-tab-item:hover {
        color: #0f172a;
        background: rgba(0, 0, 0, 0.05);
    }

    .spp-tab-item.active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
    }

    .spp-pill-badge {
        font-size: 0.72rem;
        padding: 2px 8px;
        border-radius: 20px;
        background: rgba(0, 0, 0, 0.25);
        color: inherit;
        font-weight: 700;
    }

    .spp-rate-indicator {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.25);
        white-space: nowrap;
    }

    [data-bs-theme="light"] .spp-rate-indicator {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    /* Filter Card */
    .spp-filter-card {
        background: var(--tpq-surface-card);
        border: 1px solid var(--tpq-border);
        border-radius: var(--tpq-radius-lg);
    }

    .spp-filter-card .form-select-sm,
    .spp-filter-card .form-control-sm {
        border-radius: 8px;
        font-size: 0.85rem;
        padding-top: 0.4rem;
        padding-bottom: 0.4rem;
    }

    /* Table Actions Always Inline & Never Wrap */
    .table-actions-cell {
        white-space: nowrap !important;
        min-width: 140px;
        text-align: right;
    }

    .table-actions-cell-wide {
        white-space: nowrap !important;
        min-width: 210px;
        text-align: right;
    }

    /* Sticky column for 12-month matrix on horizontal scroll */
    .matrix-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    .matrix-table th.sticky-col,
    .matrix-table td.sticky-col {
        position: sticky;
        left: 0;
        z-index: 2;
        background: #0f1c30;
    }
    [data-bs-theme="light"] .matrix-table th.sticky-col,
    [data-bs-theme="light"] .matrix-table td.sticky-col {
        background: #ffffff;
    }

    /* Smooth responsive scrollbars */
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    .table-responsive::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.35);
        border-radius: 10px;
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.6);
    }

    /* Backdrop solid dimming */
    .modal-backdrop {
        background-color: #030712 !important;
    }
    .modal-backdrop.show {
        opacity: 0.85 !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
    }
    #quickPayModal .modal-content {
        background-color: #0f1c30 !important;
        opacity: 1 !important;
    }
    #quickPayModal .form-control:focus,
    #quickPayModal .form-select:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25) !important;
        outline: none;
    }
    .modal-delete-danger {
        border: 1px solid rgba(239, 68, 68, 0.4) !important;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95), 0 0 35px rgba(239, 68, 68, 0.2) !important;
    }
    .delete-icon-pulse {
        animation: pulseDanger 2s infinite ease-in-out;
    }
    @keyframes pulseDanger {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
</style>
@endpush

@section('content')
<!-- Hero Header Panel -->
<div class="tpq-hero-panel p-4 p-md-5 mb-4 position-relative">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="brand-badge"><i class='bx bx-wallet-alt me-1'></i> Kas & Administrasi TPQ</span>
                <span class="badge rounded-pill px-3 py-1" style="background:rgba(16,185,129,0.2);color:#34d399;border:1px solid rgba(16,185,129,0.3);font-size:0.75rem;">
                    <i class='bx bx-check-circle me-1'></i> Tarif Iuran: Rp 15.000 / Santri / Bulan
                </span>
            </div>

            <h2 class="text-white fw-bold display-6 mb-2">
                Iuran Syahriah & SPP Bulanan
            </h2>

            <p class="text-white-50 lead mb-4" style="font-size:1.02rem;max-width:640px;">
                Kelola pencatatan uang bulanan Rp 15.000 per anak, pantau status pelunasan, cetak kuitansi resmi, dan kirimkan pengingat ke orang tua secara mudah.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-tpq-gold d-inline-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#quickPayModal">
                    <i class='bx bx-plus-circle fs-5'></i> <span>Catat Pembayaran Baru</span>
                </button>
                <a href="{{ route('tpq.spp.report', ['year' => $selectedYear, 'month' => $selectedMonth, 'level' => $selectedLevel]) }}" target="_blank" class="btn btn-tpq-outline text-white d-inline-flex align-items-center gap-2">
                    <i class='bx bx-printer fs-5'></i> <span>Cetak Laporan Kas (Bulan Ini)</span>
                </a>
            </div>
        </div>

        <div class="col-lg-4 text-center d-none d-lg-block">
            <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);backdrop-filter:blur(10px);">
                <div class="stat-label text-white-50 mb-1">Total Kas SPP Tahun {{ $selectedYear }}</div>
                <h3 class="text-emerald fw-bold mb-1">Rp {{ number_format($totalCollectedYear, 0, ',', '.') }}</h3>
                <small class="text-secondary d-block">Penerimaan resmi kas iuran santri</small>
            </div>
        </div>
    </div>
</div>

<!-- Alert Notifikasi Sukses -->
@if(session('success'))
    <div class="alert alert-success d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;">
        <div class="d-flex align-items-center gap-2">
            <i class='bx bx-check-circle fs-4 flex-shrink-0'></i>
            <span>{{ session('success') }}</span>
        </div>
        @if(session('last_payment_id'))
            <a href="{{ route('tpq.spp.receipt', session('last_payment_id')) }}" target="_blank" class="btn btn-sm btn-tpq-primary ms-3 d-inline-flex align-items-center gap-1 shadow-sm text-nowrap">
                <i class='bx bx-printer'></i> <span>Cetak Kuitansi</span>
            </a>
        @endif
    </div>
@endif

<!-- Summary Metric Cards -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <!-- Total Santri Aktif -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Santri Aktif Wajib SPP</span>
                    <div class="stat-value text-white">{{ $totalActiveStudents }}</div>
                    <small class="text-secondary">Rp 15.000 / anak</small>
                </div>
                <div class="stat-icon-wrapper icon-cyan">
                    <i class='bx bxs-user-detail'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Lunas Bulan Ini -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Lunas ({{ $monthNames[$selectedMonth] ?? 'Bulan Ini' }})</span>
                    <div class="stat-value text-emerald">{{ $paidCount }} <small style="font-size:1rem;" class="text-secondary">/ {{ $totalActiveStudents }}</small></div>
                    <small class="text-emerald fw-semibold"><i class='bx bx-check me-1'></i>{{ $paidPercentage }}% Terkumpul</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bx-check-double'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Menunggak Bulan Ini -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Belum Lunas ({{ $monthNames[$selectedMonth] ?? 'Bulan Ini' }})</span>
                    <div class="stat-value text-warning">{{ $unpaidCount }} <small style="font-size:0.9rem;" class="text-secondary">santri</small></div>
                    <small class="text-warning">Potensi Rp {{ number_format($unpaidCount * 15000, 0, ',', '.') }}</small>
                </div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class='bx bx-time-five'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Dana Terkumpul Bulan Ini -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Kas Masuk {{ $monthNames[$selectedMonth] ?? '' }}</span>
                    <div class="stat-value text-emerald">Rp {{ number_format($totalCollectedMonth, 0, ',', '.') }}</div>
                    <small class="text-secondary">Target: Rp {{ number_format($targetMonth, 0, ',', '.') }}</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bx-money'></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="tpq-card p-3 p-md-4 mb-4 spp-filter-card">
    <form method="GET" action="{{ route('tpq.spp.index') }}" class="row g-2 g-md-3 align-items-end">
        <input type="hidden" name="tab" value="{{ $activeTab }}">

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-calendar me-1 text-emerald'></i>Tahun
            </label>
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-time-five me-1 text-emerald'></i>Bulan
            </label>
            <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($monthNames as $mNum => $mLabel)
                    <option value="{{ $mNum }}" {{ $selectedMonth == $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-book-bookmark me-1 text-emerald'></i>Program
            </label>
            <select name="level" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Program</option>
                <option value="TPA" {{ $selectedLevel == 'TPA' ? 'selected' : '' }}>Iqro'</option>
                <option value="Quran" {{ in_array($selectedLevel, ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Al-Qur'an</option>
                <option value="Tahsin" {{ $selectedLevel == 'Tahsin' ? 'selected' : '' }}>Tahsin</option>
                <option value="Tahfidz" {{ $selectedLevel == 'Tahfidz' ? 'selected' : '' }}>Tahfidz</option>
            </select>
        </div>

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-check-circle me-1 text-emerald'></i>Status Bayar
            </label>
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $selectedStatus == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="paid" {{ $selectedStatus == 'paid' ? 'selected' : '' }}>Lunas Saja</option>
                <option value="unpaid" {{ $selectedStatus == 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
            </select>
        </div>

        <div class="col-12 col-sm-8 col-lg-4">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-search me-1 text-emerald'></i>Cari Santri / NIS
            </label>
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Ketik nama atau NIS..." value="{{ $search }}">
                <button type="submit" class="btn btn-tpq-primary px-3 fw-semibold">
                    <i class='bx bx-search'></i> Filter
                </button>
                @if($search || $selectedLevel || $selectedStatus !== 'all' || $selectedMonth != now('Asia/Jakarta')->month)
                    <a href="{{ route('tpq.spp.index', ['tab' => $activeTab]) }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class='bx bx-reset'></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Nav Tabs Segmented Control -->
<div class="spp-nav-wrapper mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div class="spp-segmented-tabs">
            <a href="{{ route('tpq.spp.index', array_merge(request()->query(), ['tab' => 'monthly'])) }}" 
               class="spp-tab-item {{ $activeTab === 'monthly' ? 'active' : '' }}">
                <i class='bx bx-calendar-check fs-5'></i>
                <span>Rekap Bulan {{ $monthNames[$selectedMonth] }}</span>
                <span class="spp-pill-badge">{{ $studentsList->count() }}</span>
            </a>

            <a href="{{ route('tpq.spp.index', array_merge(request()->query(), ['tab' => 'matrix'])) }}" 
               class="spp-tab-item {{ $activeTab === 'matrix' ? 'active' : '' }}">
                <i class='bx bx-grid-alt fs-5'></i>
                <span>Matriks 12 Bulan</span>
                <span class="spp-pill-badge">{{ $selectedYear }}</span>
            </a>

            <a href="{{ route('tpq.spp.index', array_merge(request()->query(), ['tab' => 'history'])) }}" 
               class="spp-tab-item {{ $activeTab === 'history' ? 'active' : '' }}">
                <i class='bx bx-history fs-5'></i>
                <span>Riwayat Transaksi Kas</span>
                <span class="spp-pill-badge">{{ $paymentHistory->total() ?? count($paymentHistory) }}</span>
            </a>
        </div>

        <div class="spp-rate-indicator d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill">
            <i class='bx bxs-check-shield text-emerald fs-5'></i>
            <span class="small text-secondary">Tarif Iuran: <strong class="text-white">Rp 15.000</strong> / anak / bln</span>
        </div>
    </div>
</div>

<!-- TAB 1: REKAP BULANAN -->
@if($activeTab === 'monthly')
<div class="tpq-card overflow-hidden mb-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="color:var(--tpq-text);">
            <thead style="background:rgba(0,0,0,0.25);border-bottom:1px solid var(--tpq-border);">
                <tr>
                    <th class="ps-4" style="width:50px;">No</th>
                    <th>Santri</th>
                    <th>Program & Kelas</th>
                    <th>Wali & No. HP</th>
                    <th>Nominal</th>
                    <th>Status ({{ $monthNames[$selectedMonth] }} {{ $selectedYear }})</th>
                    <th>Metode & Tgl</th>
                    <th class="table-actions-cell-wide pe-4">Aksi Pengurus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studentsList as $index => $std)
                    @php
                        $payment = $paymentsThisMonth->get($std->id);
                        $isPaid = $payment && $payment->isPaid();
                        $waPhone = preg_replace('/[^0-9]/', '', $std->phone ?? '');
                        if (str_starts_with($waPhone, '0')) {
                            $waPhone = '62' . substr($waPhone, 1);
                        }
                        $waReminderText = rawurlencode(
                            "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n" .
                            "Yth. Bapak/Ibu Wali dari ananda *{$std->name}* (NIS: {$std->nis}).\n" .
                            "Kami dari Pengurus TPQ Mushalla Al-Muttaqin menginformasikan bahwa iuran syahriah/SPP TPQ untuk *Bulan {$monthNames[$selectedMonth]} {$selectedYear}* sebesar *Rp 15.000,-* saat ini belum tercatat lunas.\n\n" .
                            "Pembayaran dapat disalurkan secara tunai saat jam bimbingan TPQ.\n" .
                            "Jazakumullah Khairan Katsiran atas perhatian dan dukungannya."
                        );
                        $paymentDateFormatted = ($isPaid && $payment && $payment->payment_date) 
                            ? $payment->payment_date->translatedFormat('d F Y') 
                            : ($payment ? now('Asia/Jakarta')->translatedFormat('d F Y') : '-');
                        $invoiceNum = ($isPaid && $payment) ? $payment->invoice_number : '-';

                        $waReceiptText = $isPaid ? rawurlencode(
                            "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n" .
                            "Yth. Bapak/Ibu Wali dari ananda *{$std->name}*.\n" .
                            "Alhamdulillah, pembayaran iuran syahriah/SPP TPQ Mushalla Al-Muttaqin untuk *Bulan {$monthNames[$selectedMonth]} {$selectedYear}* sebesar *Rp 15.000,-* telah kami terima pada tanggal {$paymentDateFormatted}.\n" .
                            "No. Kuitansi: *{$invoiceNum}*\n\n" .
                            "Terima kasih banyak atas kerjasamanya. Semoga ananda senantiasa bersemangat belajar Al-Qur'an."
                        ) : '';
                    @endphp
                    <tr>
                        <td class="ps-4 text-secondary small">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($std->photo)
                                    <img src="{{ asset('storage/' . $std->photo) }}" alt="{{ $std->name }}" style="width:36px;height:36px;border-radius:10px;object-fit:cover;border:1px solid rgba(16,185,129,0.3);">
                                @else
                                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#059669,#10b981);display:flex;align-items:center;justify-content:center;font-weight:bold;color:#fff;font-size:0.75rem;">
                                        {{ strtoupper(substr($std->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('tpq.students.show', $std) }}" class="fw-semibold text-white text-decoration-none hover-emerald d-block" style="font-size:0.92rem;">
                                        {{ $std->name }}
                                    </a>
                                    <span class="text-secondary small font-monospace">NIS: {{ $std->nis }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($std->level === 'Tahfidz')
                                <span class="badge" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);font-size:0.72rem;">Tahfidz</span>
                            @elseif($std->level === 'Tahsin')
                                <span class="badge" style="background:rgba(14,165,233,0.15);color:#38bdf8;border:1px solid rgba(14,165,233,0.3);font-size:0.72rem;">Tahsin</span>
                            @elseif(in_array($std->level, ['Quran', "Al-Qur'an"]))
                                <span class="badge" style="background:rgba(168,85,247,0.15);color:#c084fc;border:1px solid rgba(168,85,247,0.3);font-size:0.72rem;">Al-Qur'an</span>
                            @else
                                <span class="badge" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);font-size:0.72rem;">Iqro'</span>
                            @endif
                            <small class="text-secondary d-block">{{ $std->class ?? 'Kelas 1' }}</small>
                        </td>
                        <td>
                            <div class="text-white small">{{ $std->guardian_name ?? '-' }}</div>
                            <small class="text-secondary font-monospace">{{ $std->phone ?? '-' }}</small>
                        </td>
                        <td style="white-space:nowrap;">
                            <strong class="text-white" style="font-size:0.92rem;">Rp 15.000</strong>
                        </td>
                        <td style="white-space:nowrap;">
                            @if($isPaid)
                                <span class="badge px-3 py-1 rounded-pill" style="background:rgba(16,185,129,0.18);color:#34d399;border:1px solid rgba(16,185,129,0.35);font-size:0.75rem;">
                                    <i class='bx bx-check-circle me-1'></i> Lunas
                                </span>
                            @else
                                <span class="badge px-3 py-1 rounded-pill" style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);font-size:0.75rem;">
                                    <i class='bx bx-time-five me-1'></i> Belum Lunas
                                </span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            @if($isPaid)
                                <div class="text-white small fw-semibold">{{ $payment->payment_method }}</div>
                                <small class="text-secondary d-block">{{ $payment->payment_date ? $payment->payment_date->translatedFormat('d M Y') : '-' }}</small>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td class="table-actions-cell-wide pe-4">
                            <div class="d-inline-flex align-items-center justify-content-end gap-2 flex-nowrap" style="white-space: nowrap;">
                                @if($isPaid)
                                    <!-- Cetak Kuitansi -->
                                    <a href="{{ route('tpq.spp.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-tpq-primary d-inline-flex align-items-center gap-1 shadow-sm px-2 py-1 text-nowrap" title="Cetak Kuitansi Resmi">
                                        <i class='bx bx-printer'></i> <span>Kuitansi</span>
                                    </a>

                                    <!-- Kirim Bukti WA -->
                                    @if($waPhone)
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ $waReceiptText }}" target="_blank" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 px-2 py-1 text-nowrap" style="border-color:rgba(16,185,129,0.4);" title="Kirim Bukti Pembayaran ke WhatsApp">
                                            <i class='bx bxl-whatsapp'></i> <span>WA</span>
                                        </a>
                                    @endif

                                    <!-- Batalkan Pembayaran (Modal Konfirmasi Modern) -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center p-0 open-delete-spp-modal" 
                                            style="width:31px;height:31px;border-radius:8px;" 
                                            title="Batalkan Pembayaran"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteSppModal"
                                            onclick="openDeleteSppModal(this)"
                                            data-id="{{ $payment->id }}"
                                            data-action="{{ route('tpq.spp.destroy', $payment) }}"
                                            data-title="Batalkan Pembayaran SPP?"
                                            data-student="{{ $std->name }}"
                                            data-info="SPP Bulan {{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->translatedFormat('F Y') }}"
                                            data-amount="Rp {{ number_format($payment->amount, 0, ',', '.') }}">
                                        <i class='bx bx-trash fs-6' style="pointer-events: none;"></i>
                                    </button>
                                @else
                                    <!-- Tombol Bayar Cepat Rp 15.000 -->
                                    <button type="button" 
                                            class="btn btn-sm btn-tpq-gold d-inline-flex align-items-center gap-1 shadow-sm open-pay-modal px-2 py-1 text-nowrap" 
                                            data-student-id="{{ $std->id }}"
                                            data-student-name="{{ $std->name }}"
                                            data-student-nis="{{ $std->nis }}"
                                            data-month="{{ $selectedMonth }}"
                                            data-year="{{ $selectedYear }}"
                                            data-amount="15000">
                                        <i class='bx bx-check-circle'></i> <span>Bayar Rp 15 Rb</span>
                                    </button>

                                    <!-- Kirim Pengingat WA -->
                                    @if($waPhone)
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ $waReminderText }}" target="_blank" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1 px-2 py-1 text-nowrap" title="Kirim Pengingat Iuran via WhatsApp">
                                            <i class='bx bxl-whatsapp'></i> <span>Ingatkan</span>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-secondary">
                            <i class='bx bx-info-circle fs-1 text-muted d-block mb-2'></i>
                            Tidak ada data santri yang cocok dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- TAB 2: MATRIKS 12 BULAN (TAHUNAN) -->
@if($activeTab === 'matrix')
<div class="tpq-card overflow-hidden mb-4 shadow-sm">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--tpq-border)!important;">
        <h6 class="mb-0 text-white fw-semibold d-flex align-items-center gap-2">
            <i class='bx bx-grid-alt text-emerald fs-5'></i> 
            <span>Matriks Rekap Pembayaran SPP Tahun {{ $selectedYear }} (Rp 15.000 / Bulan)</span>
        </h6>
        <div class="d-flex align-items-center gap-3 small">
            <span class="d-inline-flex align-items-center gap-1"><span class="badge rounded-circle p-1 bg-success d-inline-block" style="width:10px;height:10px;"></span> Lunas (Rp 15.000)</span>
            <span class="d-inline-flex align-items-center gap-1"><span class="badge rounded-circle p-1 bg-danger d-inline-block" style="width:10px;height:10px;"></span> Belum Lunas</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center mb-0 matrix-table" style="color:var(--tpq-text);font-size:0.83rem;border-color:var(--tpq-border);">
            <thead style="background:rgba(0,0,0,0.3);">
                <tr>
                    <th class="text-start ps-3 sticky-col" style="min-width:190px;">Nama Santri</th>
                    <th style="min-width:58px;">Jan</th>
                    <th style="min-width:58px;">Feb</th>
                    <th style="min-width:58px;">Mar</th>
                    <th style="min-width:58px;">Apr</th>
                    <th style="min-width:58px;">Mei</th>
                    <th style="min-width:58px;">Jun</th>
                    <th style="min-width:58px;">Jul</th>
                    <th style="min-width:58px;">Agu</th>
                    <th style="min-width:58px;">Sep</th>
                    <th style="min-width:58px;">Okt</th>
                    <th style="min-width:58px;">Nov</th>
                    <th style="min-width:58px;">Des</th>
                    <th style="min-width:100px;" class="text-emerald">Total Lunas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allActiveStudents as $std)
                    @php
                        $paidMonthsCount = 0;
                    @endphp
                    <tr>
                        <td class="text-start ps-3 fw-semibold sticky-col">
                            <a href="{{ route('tpq.students.show', $std) }}" class="text-white text-decoration-none hover-emerald d-block">
                                {{ $std->name }}
                            </a>
                            <span class="text-secondary small d-block font-monospace" style="font-size:0.75rem;">NIS: {{ $std->nis }}</span>
                        </td>
                        @for($m = 1; $m <= 12; $m++)
                            @php
                                $pmt = $matrixPayments[$std->id][$m] ?? null;
                                $isLunas = $pmt && $pmt->isPaid();
                                if ($isLunas) $paidMonthsCount++;
                            @endphp
                            <td class="p-1">
                                @if($isLunas)
                                    <a href="{{ route('tpq.spp.receipt', $pmt) }}" target="_blank" class="badge bg-success-subtle text-success p-2 rounded-2 text-decoration-none d-inline-block w-100 shadow-sm" style="border:1px solid rgba(16,185,129,0.4);" title="Lunas pada {{ $pmt->payment_date ? $pmt->payment_date->format('d/m/Y') : '' }} (Klik cetak kuitansi)">
                                        <i class='bx bx-check fs-6'></i>
                                    </a>
                                @else
                                    <button type="button" 
                                            class="badge bg-danger-subtle text-danger p-2 rounded-2 border-0 w-100 open-pay-modal" 
                                            style="border:1px dashed rgba(239,68,68,0.4)!important;cursor:pointer;"
                                            title="Belum lunas (Klik bayar Rp 15 Rb)"
                                            data-student-id="{{ $std->id }}"
                                            data-student-name="{{ $std->name }}"
                                            data-student-nis="{{ $std->nis }}"
                                            data-month="{{ $m }}"
                                            data-year="{{ $selectedYear }}"
                                            data-amount="15000">
                                        <i class='bx bx-plus fs-6'></i>
                                    </button>
                                @endif
                            </td>
                        @endfor
                        <td class="fw-bold text-emerald" style="white-space:nowrap;">
                            Rp {{ number_format($paidMonthsCount * 15000, 0, ',', '.') }}
                            <small class="text-secondary d-block font-monospace" style="font-size:0.7rem;">({{ $paidMonthsCount }}/12 Bln)</small>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- TAB 3: RIWAYAT TRANSAKSI KAS -->
@if($activeTab === 'history')
<div class="tpq-card overflow-hidden mb-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="color:var(--tpq-text);">
            <thead style="background:rgba(0,0,0,0.25);border-bottom:1px solid var(--tpq-border);">
                <tr>
                    <th class="ps-4">No. Kuitansi</th>
                    <th style="white-space:nowrap;">Tgl Bayar</th>
                    <th>Santri</th>
                    <th>Periode SPP</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Penerima</th>
                    <th>Catatan</th>
                    <th class="table-actions-cell pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paymentHistory as $pay)
                    <tr>
                        <td class="ps-4" style="white-space:nowrap;">
                            <span class="badge font-monospace text-emerald px-2 py-1" style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.25);font-size:0.8rem;">
                                {{ $pay->invoice_number }}
                            </span>
                        </td>
                        <td class="text-white small" style="white-space:nowrap;">
                            {{ $pay->payment_date ? $pay->payment_date->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td>
                            <div style="min-width:160px;">
                                <a href="{{ route('tpq.students.show', $pay->student) }}" class="fw-semibold text-white text-decoration-none hover-emerald d-block" style="font-size:0.92rem;">
                                    {{ $pay->student->name ?? 'Santri Dihapus' }}
                                </a>
                                <span class="text-secondary small font-monospace" style="font-size:0.75rem;">NIS: {{ $pay->student->nis ?? '-' }}</span>
                            </div>
                        </td>
                        <td style="white-space:nowrap;">
                            <span class="badge bg-emerald-subtle text-emerald rounded-pill px-3 py-1" style="font-size:0.75rem;">
                                {{ $pay->period_label }}
                            </span>
                        </td>
                        <td style="white-space:nowrap;">
                            <strong class="text-white" style="font-size:0.92rem;">{{ $pay->formatted_amount }}</strong>
                        </td>
                        <td style="white-space:nowrap;">
                            <span class="badge rounded-pill px-2 py-1" style="background:rgba(255,255,255,0.08);color:#fff;font-size:0.72rem;">
                                {{ $pay->payment_method }}
                            </span>
                        </td>
                        <td class="text-secondary small" style="white-space:nowrap;">
                            {{ $pay->receiver_name ?? 'Admin TPQ' }}
                        </td>
                        <td class="text-secondary small" style="max-width:180px;">
                            <span class="d-inline-block text-truncate" style="max-width:170px;" title="{{ $pay->notes }}">
                                {{ $pay->notes ?: '-' }}
                            </span>
                        </td>
                        <td class="table-actions-cell pe-4">
                            <div class="d-inline-flex align-items-center justify-content-end gap-2 flex-nowrap" style="white-space: nowrap;">
                                <a href="{{ route('tpq.spp.receipt', $pay) }}" target="_blank" class="btn btn-sm btn-tpq-primary d-inline-flex align-items-center gap-1 shadow-sm px-2 py-1 text-nowrap" title="Cetak Kuitansi Resmi">
                                    <i class='bx bx-printer'></i> <span>Kuitansi</span>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center p-0 open-delete-spp-modal" 
                                        style="width:31px;height:31px;border-radius:8px;" 
                                        title="Batalkan / Hapus Transaksi"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteSppModal"
                                        onclick="openDeleteSppModal(this)"
                                        data-action="{{ route('tpq.spp.destroy', $pay) }}"
                                        data-title="Batalkan Kuitansi SPP?"
                                        data-student="{{ $pay->student->name ?? 'Santri' }}"
                                        data-info="No. Kuitansi: {{ $pay->invoice_number }} (Periode {{ $pay->month_name }} {{ $pay->year }})"
                                        data-amount="Rp {{ number_format($pay->amount, 0, ',', '.') }}">
                                    <i class='bx bx-trash fs-6' style="pointer-events: none;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-secondary">
                            <i class='bx bx-receipt fs-1 text-muted d-block mb-2'></i>
                            Belum ada riwayat transaksi pembayaran SPP pada tahun {{ $selectedYear }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($paymentHistory->hasPages())
        <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;">
            {{ $paymentHistory->links() }}
        </div>
    @endif
</div>
@endif

<!-- MODAL INPUT PEMBAYARAN SPP -->
<div class="modal fade" id="quickPayModal" tabindex="-1" aria-labelledby="quickPayModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tpq-modal-content" style="background:#0f1c30 !important; background-color:#0f1c30 !important; border:1px solid rgba(16,185,129,0.4) !important; box-shadow:0 25px 60px rgba(0,0,0,0.95), 0 0 35px rgba(16,185,129,0.18) !important; border-radius:20px; overflow:hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-bottom p-4" style="background:linear-gradient(135deg, rgba(6,78,59,0.7) 0%, #0f1c30 100%); border-color:rgba(16,185,129,0.25)!important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;border-radius:12px;background:rgba(16,185,129,0.2);display:flex;align-items:center;justify-content:center;color:#34d399;font-size:1.4rem;border:1px solid rgba(16,185,129,0.35);">
                        <i class='bx bx-wallet'></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="quickPayModalLabel">
                            Form Pembayaran SPP Santri
                        </h5>
                        <small class="text-emerald d-block" style="font-size:0.75rem;font-weight:600;">TARIF RESMI: RP 15.000 / SANTRI / BULAN</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="{{ route('tpq.spp.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4" style="background-color:#0f1c30 !important;">
                    
                    <!-- Preview Banner Santri Terpilih -->
                    <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);">
                        <div class="d-flex align-items-center gap-2">
                            <i class='bx bx-user-check text-emerald fs-4'></i>
                            <div>
                                <span class="text-white fw-bold d-block small" id="modalStudentPreviewName">Pilih Santri di Bawah</span>
                                <small class="text-secondary font-monospace" id="modalStudentPreviewNis" style="font-size:0.75rem;">NIS: -</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-1" style="background:#10b981;color:#fff;font-weight:700;font-size:0.78rem;">
                            Rp 15.000 / Bulan
                        </span>
                    </div>

                    <!-- Pilih Santri -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Pilih Santri <span class="text-danger">*</span></label>
                        <select name="student_id" id="modalStudentSelect" class="form-select" style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px; padding:0.6rem 0.85rem;" required>
                            <option value="">-- Pilih Santri --</option>
                            @foreach($allActiveStudents as $std)
                                <option value="{{ $std->id }}" data-name="{{ $std->name }}" data-nis="{{ $std->nis }}">{{ $std->name }} (NIS: {{ $std->nis }} - {{ $std->level }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Bulan <span class="text-danger">*</span></label>
                            <select name="month" id="modalMonthSelect" class="form-select" style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px; padding:0.6rem 0.85rem;" required>
                                @foreach($monthNames as $mNum => $mLabel)
                                    <option value="{{ $mNum }}" {{ $selectedMonth == $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Tahun <span class="text-danger">*</span></label>
                            <select name="year" id="modalYearSelect" class="form-select" style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px; padding:0.6rem 0.85rem;" required>
                                @foreach($availableYears as $yr)
                                    <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Nominal (Default Rp 15.000) -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Nominal Iuran (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;font-weight:bold;font-size:1.05rem;">Rp</span>
                            <input type="text" 
                                   inputmode="numeric" 
                                   id="sppModalAmountDisplay" 
                                   class="form-control" 
                                   value="15.000" 
                                   placeholder="Contoh: 15.000" 
                                   autocomplete="off" 
                                   required 
                                   style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; font-weight:700; font-size:1.1rem; letter-spacing:0.5px;">
                            <input type="hidden" name="amount" id="modalAmountInput" value="15000" required>
                        </div>
                        <div id="sppModalAmountHelper" class="mt-1 text-emerald small fw-semibold" style="font-size:0.82rem;"><i class='bx bx-check-double me-1'></i>Lima belas ribu rupiah</div>
                        <small class="text-secondary d-block mt-1" style="font-size:0.75rem;"><i class='bx bx-info-circle me-1'></i>Tarif standar: Rp 15.000 / anak / bulan</small>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Tanggal Bayar <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" value="{{ now('Asia/Jakarta')->toDateString() }}" style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px; padding:0.6rem 0.85rem;" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px; padding:0.6rem 0.85rem;" required>
                                <option value="Tunai" selected>Tunai (Cash di TPQ)</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS Mushalla</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-white small fw-semibold">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Titip lewat ananda, infaq tambahan, dll..." style="background-color:#14243d !important; border:1px solid rgba(255,255,255,0.18) !important; color:#ffffff !important; border-radius:10px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top p-3" style="background:rgba(0,0,0,0.3);border-color:rgba(255,255,255,0.1)!important;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tpq-gold px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow">
                        <i class='bx bx-check-circle fs-5'></i> Simpan & Terbitkan Kuitansi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI BATALKAN / HAPUS PEMBAYARAN SPP -->
<div class="modal fade" id="deleteSppModal" tabindex="-1" aria-labelledby="deleteSppModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content tpq-modal-content modal-delete-danger" style="background:#0f1c30 !important; background-color:#0f1c30 !important; border-radius:20px; overflow:hidden;">
            <div class="modal-header border-bottom p-4 pb-3" style="border-color:rgba(239,68,68,0.25)!important; background:linear-gradient(135deg, rgba(239,68,68,0.15) 0%, rgba(15,28,48,0.6) 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="delete-icon-pulse flex-shrink-0" style="width:46px;height:46px;border-radius:14px;background:rgba(239,68,68,0.18);border:1px solid rgba(239,68,68,0.4);display:flex;align-items:center;justify-content:center;color:#ef4444;font-size:1.5rem;">
                        <i class='bx bx-trash'></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="deleteSppModalTitle">
                            Batalkan Pembayaran SPP?
                        </h5>
                        <small class="text-danger-emphasis d-block" style="font-size:0.78rem;">Status santri akan kembali menjadi Belum Lunas</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="deleteSppForm" method="POST" onsubmit="return validateDeleteSppSubmit(this)">
                @csrf
                @method('DELETE')
                <input type="hidden" name="payment_id" id="deleteSppIdInput" value="">
                
                <div class="modal-body p-4 pt-3">
                    <p class="text-secondary small mb-3">
                        Apakah Anda yakin ingin membatalkan transaksi pembayaran SPP ini?
                    </p>

                    <div class="p-3 rounded-3 mb-3" style="background:rgba(15,23,42,0.65);border:1px solid rgba(255,255,255,0.08);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <small class="text-secondary" style="font-size:0.8rem;">Nama Santri:</small>
                            <strong class="text-white small" id="delSppStudentName">-</strong>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <small class="text-secondary" style="font-size:0.8rem;">Periode / Kuitansi:</small>
                            <span class="text-white-50 small text-end" id="delSppInfo">-</span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between">
                            <small class="text-secondary" style="font-size:0.8rem;">Nominal:</small>
                            <span class="fw-bold font-monospace text-emerald fs-5" id="delSppAmount">Rp 15.000</span>
                        </div>
                    </div>

                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-0 py-2 px-3" style="background:rgba(239,68,68,0.12);border:1px dashed rgba(239,68,68,0.35);border-radius:10px;font-size:0.8rem;color:#fca5a5;">
                        <i class='bx bx-error-circle fs-5 flex-shrink-0'></i>
                        <span>Kuitansi akan dibatalkan dan catatan penerimaan kas SPP ini akan dihapus.</span>
                    </div>
                </div>

                <div class="modal-footer border-top p-3" style="background:rgba(0,0,0,0.3);border-color:rgba(255,255,255,0.08)!important;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">
                        <i class='bx bx-x me-1'></i> Batal
                    </button>
                    <button type="submit" id="btnConfirmDeleteSpp" class="btn btn-danger px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow">
                        <i class='bx bx-trash'></i> Ya, Batalkan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Global functions defined IMMEDIATELY so onclick works without waiting for DOMContentLoaded
    function openDeleteSppModal(button) {
        if (!button) return;
        try {
            const action = button.getAttribute('data-action') || '';
            const id = button.getAttribute('data-id') || '';
            const title = button.getAttribute('data-title') || 'Batalkan Pembayaran SPP?';
            const student = button.getAttribute('data-student') || '-';
            const info = button.getAttribute('data-info') || '-';
            const amount = button.getAttribute('data-amount') || 'Rp 15.000';

            const form = document.getElementById('deleteSppForm');
            if (form) {
                if (action) {
                    form.action = action;
                } else if (id) {
                    form.action = '/tpq/spp/' + id;
                }
            }

            const idInput = document.getElementById('deleteSppIdInput');
            if (idInput && id) {
                idInput.value = id;
            }

            const titleEl = document.getElementById('deleteSppModalTitle');
            if (titleEl) titleEl.textContent = title;

            const studentEl = document.getElementById('delSppStudentName');
            if (studentEl) studentEl.textContent = student;

            const infoEl = document.getElementById('delSppInfo');
            if (infoEl) infoEl.textContent = info;

            const amountEl = document.getElementById('delSppAmount');
            if (amountEl) amountEl.textContent = amount;

            const btnConfirm = document.getElementById('btnConfirmDeleteSpp');
            if (btnConfirm) {
                btnConfirm.disabled = false;
                btnConfirm.innerHTML = "<i class='bx bx-trash'></i> Ya, Batalkan Pembayaran";
            }
        } catch (err) {
            console.error('Error in openDeleteSppModal:', err);
        }
    }
    window.openDeleteSppModal = openDeleteSppModal;

    function validateDeleteSppSubmit(form) {
        if (!form) return false;
        const idInput = document.getElementById('deleteSppIdInput');
        const hasId = idInput && idInput.value;
        const hasValidAction = form.action && !form.action.endsWith('/spp') && !form.action.endsWith('/spp/');

        if (!hasId && !hasValidAction) {
            alert('ID transaksi SPP belum terdeteksi. Silakan tutup jendela modal dan klik tombol batalkan sekali lagi.');
            return false;
        }

        const btnConfirm = document.getElementById('btnConfirmDeleteSpp');
        if (btnConfirm) {
            btnConfirm.disabled = true;
            btnConfirm.innerHTML = "<i class='bx bx-loader-alt bx-spin me-1'></i> Membatalkan...";
        }
        return true;
    }
    window.validateDeleteSppSubmit = validateDeleteSppSubmit;

    document.addEventListener('DOMContentLoaded', function () {
        const payModal = new bootstrap.Modal(document.getElementById('quickPayModal'));
        const modalStudentSelect = document.getElementById('modalStudentSelect');
        const modalMonthSelect = document.getElementById('modalMonthSelect');
        const modalYearSelect = document.getElementById('modalYearSelect');
        const sppModalAmountDisplay = document.getElementById('sppModalAmountDisplay');
        const modalAmountInput = document.getElementById('modalAmountInput');
        const sppModalAmountHelper = document.getElementById('sppModalAmountHelper');
        const previewName = document.getElementById('modalStudentPreviewName');
        const previewNis = document.getElementById('modalStudentPreviewNis');

        function angkaTerbilang(angka) {
            const bilangan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
            angka = parseInt(angka, 10);
            if (isNaN(angka) || angka <= 0) return '';
            
            function sebut(n) {
                if (n < 12) return bilangan[n];
                if (n < 20) return sebut(n - 10) + ' belas';
                if (n < 100) return sebut(Math.floor(n / 10)) + ' puluh ' + sebut(n % 10);
                if (n < 200) return 'seratus ' + sebut(n - 100);
                if (n < 1000) return sebut(Math.floor(n / 100)) + ' ratus ' + sebut(n % 100);
                if (n < 2000) return 'seribu ' + sebut(n - 1000);
                if (n < 1000000) return sebut(Math.floor(n / 1000)) + ' ribu ' + sebut(n % 1000);
                if (n < 1000000000) return sebut(Math.floor(n / 1000000)) + ' juta ' + sebut(n % 1000000);
                if (n < 1000000000000) return sebut(Math.floor(n / 1000000000)) + ' milyar ' + sebut(n % 1000000000);
                return '';
            }
            
            const hasil = sebut(angka).replace(/\s+/g, ' ').trim();
            if (!hasil) return '';
            return hasil.charAt(0).toUpperCase() + hasil.slice(1) + ' rupiah';
        }

        function syncSppAmount() {
            if (!sppModalAmountDisplay) return;
            const rawDigits = sppModalAmountDisplay.value.replace(/\D/g, '');
            if (!rawDigits) {
                sppModalAmountDisplay.value = '';
                if (modalAmountInput) modalAmountInput.value = '';
                if (sppModalAmountHelper) {
                    sppModalAmountHelper.style.display = 'none';
                    sppModalAmountHelper.textContent = '';
                }
                return;
            }

            const formatted = rawDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            sppModalAmountDisplay.value = formatted;
            if (modalAmountInput) modalAmountInput.value = rawDigits;

            if (sppModalAmountHelper) {
                const num = parseInt(rawDigits, 10);
                if (num > 0) {
                    sppModalAmountHelper.innerHTML = `<i class='bx bx-check-double me-1'></i>${angkaTerbilang(num)}`;
                    sppModalAmountHelper.style.display = 'block';
                } else {
                    sppModalAmountHelper.style.display = 'none';
                }
            }
        }

        if (sppModalAmountDisplay) {
            sppModalAmountDisplay.addEventListener('input', syncSppAmount);
            sppModalAmountDisplay.addEventListener('paste', function() {
                setTimeout(syncSppAmount, 10);
            });
            sppModalAmountDisplay.addEventListener('blur', syncSppAmount);
        }

        // Form submit guarantee
        const quickPayForm = document.getElementById('quickPayForm') || document.querySelector('#quickPayModal form');
        if (quickPayForm) {
            quickPayForm.addEventListener('submit', function() {
                if (sppModalAmountDisplay && modalAmountInput) {
                    modalAmountInput.value = sppModalAmountDisplay.value.replace(/\D/g, '');
                }
            });
        }

        function updatePreview(name, nis) {
            if (previewName && name) {
                previewName.textContent = name;
            }
            if (previewNis && nis) {
                previewNis.textContent = 'NIS: ' + nis;
            }
        }

        document.querySelectorAll('.open-pay-modal').forEach(function(button) {
            button.addEventListener('click', function () {
                const studentId = this.getAttribute('data-student-id');
                const studentName = this.getAttribute('data-student-name');
                const studentNis = this.getAttribute('data-student-nis');
                const month = this.getAttribute('data-month');
                const year = this.getAttribute('data-year');
                const amount = this.getAttribute('data-amount') || '15000';

                if (modalStudentSelect && studentId) {
                    modalStudentSelect.value = studentId;
                }
                if (modalMonthSelect && month) {
                    modalMonthSelect.value = month;
                }
                if (modalYearSelect && year) {
                    modalYearSelect.value = year;
                }
                if (sppModalAmountDisplay && amount) {
                    const clean = String(amount).replace(/\D/g, '');
                    sppModalAmountDisplay.value = clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    if (modalAmountInput) modalAmountInput.value = clean;
                    if (sppModalAmountHelper) {
                        const num = parseInt(clean, 10);
                        if (num > 0) {
                            sppModalAmountHelper.innerHTML = `<i class='bx bx-check-double me-1'></i>${angkaTerbilang(num)}`;
                            sppModalAmountHelper.style.display = 'block';
                        }
                    }
                }

                updatePreview(studentName, studentNis);

                payModal.show();
            });
        });

        if (modalStudentSelect) {
            modalStudentSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const name = selectedOption.getAttribute('data-name') || selectedOption.text;
                const nis = selectedOption.getAttribute('data-nis') || '-';
                updatePreview(name, nis);
            });
        }

        // Function to populate and show delete SPP modal
        window.openDeleteSppModal = function(button) {
            if (!button) return;
            const action = button.getAttribute('data-action') || '';
            const title = button.getAttribute('data-title') || 'Batalkan Pembayaran SPP?';
            const student = button.getAttribute('data-student') || '-';
            const info = button.getAttribute('data-info') || '-';
            const amount = button.getAttribute('data-amount') || 'Rp 15.000';

            const form = document.getElementById('deleteSppForm');
            if (form && action) form.action = action;

            const titleEl = document.getElementById('deleteSppModalTitle');
            if (titleEl) titleEl.textContent = title;

            const studentEl = document.getElementById('delSppStudentName');
            if (studentEl) studentEl.textContent = student;

            const infoEl = document.getElementById('delSppInfo');
            if (infoEl) infoEl.textContent = info;

            const amountEl = document.getElementById('delSppAmount');
            if (amountEl) amountEl.textContent = amount;

            const btnConfirm = document.getElementById('btnConfirmDeleteSpp');
            if (btnConfirm) {
                btnConfirm.disabled = false;
                btnConfirm.innerHTML = "<i class='bx bx-trash'></i> Ya, Batalkan Pembayaran";
            }

            const modalEl = document.getElementById('deleteSppModal');
            if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        };

        // Event delegation for delete SPP
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.open-delete-spp-modal');
            if (btn) {
                window.openDeleteSppModal(btn);
            }
        });

        const deleteSppModalEl = document.getElementById('deleteSppModal');
        if (deleteSppModalEl) {
            deleteSppModalEl.addEventListener('show.bs.modal', function(event) {
                if (event.relatedTarget) {
                    window.openDeleteSppModal(event.relatedTarget);
                }
            });
        }

        const deleteSppForm = document.getElementById('deleteSppForm');
        const btnConfirmDeleteSpp = document.getElementById('btnConfirmDeleteSpp');
        if (deleteSppForm) {
            deleteSppForm.addEventListener('submit', function() {
                if (btnConfirmDeleteSpp) {
                    btnConfirmDeleteSpp.disabled = true;
                    btnConfirmDeleteSpp.innerHTML = "<i class='bx bx-loader-alt bx-spin me-1'></i> Membatalkan...";
                }
            });
        });
    });
</script>
@endpush
@endsection
