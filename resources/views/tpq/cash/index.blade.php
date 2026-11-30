@extends('layouts.tpq')

@section('title', 'Buku Kas Umum & Operasional')

@push('styles')
<style>
    /* ==========================================================================
       BUKU KAS UMUM TPQ RESPONSIVE STYLING
       ========================================================================== */
    .cash-stat-card {
        background: var(--tpq-surface-card);
        border: 1px solid var(--tpq-border);
        border-radius: var(--tpq-radius-lg);
        padding: 1.25rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .cash-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .table-actions-cell {
        white-space: nowrap !important;
        min-width: 120px;
        text-align: right;
    }
    /* Hero Action Buttons - Solid, High Contrast & 100% Responsive Grid */
    .cash-hero-actions-grid {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
    }
    .btn-cash-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.6rem 1.15rem;
        font-weight: 700;
        font-size: 0.88rem;
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap !important;
        height: 42px;
        line-height: 1;
    }
    .btn-cash-action,
    .btn-cash-action * {
        white-space: nowrap !important;
    }
    .btn-cash-in {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4) !important;
    }
    .btn-cash-in:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6) !important;
        color: #ffffff !important;
    }
    .btn-cash-out {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.4) !important;
    }
    .btn-cash-out:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.6) !important;
        color: #ffffff !important;
    }
    .btn-cash-print {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12) !important;
    }
    .btn-cash-print:hover {
        transform: translateY(-2px);
        background: #f8fafc !important;
        color: #065f46 !important;
    }
    @media (min-width: 992px) {
        .cash-hero-actions-grid {
            flex-wrap: nowrap;
        }
        .btn-cash-action {
            flex: 0 0 auto;
        }
    }
    @media (max-width: 991px) and (min-width: 576px) {
        .cash-hero-actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
        }
        .cash-hero-actions-grid .btn-cash-print {
            grid-column: span 2;
        }
    }
    @media (max-width: 575px) {
        .cash-hero-actions-grid {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            width: 100%;
        }
        .btn-cash-action {
            width: 100% !important;
        }
    }
    /* Modal solid opaque styling */
    .modal-backdrop.show {
        opacity: 0.85 !important;
        background-color: #030712 !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
    }
    .tpq-modal-content {
        background-color: #0f1c30 !important;
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95), 0 0 35px rgba(16, 185, 129, 0.15) !important;
        border-radius: 20px !important;
        color: #f8fafc !important;
    }
    [data-bs-theme="light"] .tpq-modal-content {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.2) !important;
    }
    .tpq-modal-content .form-control,
    .tpq-modal-content .form-select {
        background-color: #14243d !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
        border-radius: 10px;
    }
    [data-bs-theme="light"] .tpq-modal-content .form-control,
    [data-bs-theme="light"] .tpq-modal-content .form-select {
        background-color: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
    }
    .tpq-modal-content .form-control:focus,
    .tpq-modal-content .form-select:focus {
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
    .cash-filter-card .form-select,
    .cash-filter-card .form-control {
        min-height: 38px;
        font-size: 0.85rem;
    }
</style>
@endpush

@section('content')
<!-- Hero Header Panel -->
<div class="tpq-hero-panel p-4 p-md-5 mb-4 position-relative">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="brand-badge"><i class='bx bx-book-content me-1'></i> Pembukuan Kas Umum</span>
                <span class="badge rounded-pill px-3 py-1" style="background:rgba(56,189,248,0.2);color:#38bdf8;border:1px solid rgba(56,189,248,0.3);font-size:0.75rem;">
                    <i class='bx bx-check-shield me-1'></i> Terhubung Otomatis dengan Kas SPP Santri
                </span>
            </div>

            <h2 class="text-white fw-bold display-6 mb-2">
                Buku Kas Masuk & Kas Keluar
            </h2>

            <p class="text-white-50 lead mb-4" style="font-size:1.02rem;max-width:660px;">
                Catat saldo awal, infaq/donasi masuk, serta pengeluaran belanja TPQ seperti pengadaan Al-Qur'an/Iqro', ATK, sarana santri, dan honor ustadz secara transparan.
            </p>

            <div class="cash-hero-actions-grid">
                <button type="button" class="btn btn-cash-action btn-cash-in open-create-modal" data-bs-toggle="modal" data-bs-target="#createCashModal" data-type="masuk" id="btnOpenKasMasuk">
                    <i class='bx bx-plus-circle fs-5'></i> <span>+ Catat Kas Masuk</span>
                </button>
                <button type="button" class="btn btn-cash-action btn-cash-out open-create-modal" data-bs-toggle="modal" data-bs-target="#createCashModal" data-type="keluar" id="btnOpenKasKeluar">
                    <i class='bx bx-minus-circle fs-5'></i> <span>- Catat Kas Keluar</span>
                </button>
                <a href="{{ route('tpq.cash.report', ['year' => $selectedYear, 'month' => $selectedMonth]) }}" target="_blank" class="btn btn-cash-action btn-cash-print">
                    <i class='bx bx-printer fs-5'></i> <span>Cetak Laporan Kas</span>
                </a>
            </div>
        </div>

        <div class="col-lg-4 d-none d-lg-block">
            <div class="p-3.5 rounded-4 text-start" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);backdrop-filter:blur(10px);padding:1.25rem;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-label text-white-50 small text-uppercase fw-bold letter-spacing-wide">Saldo Kas Riil Keseluruhan</span>
                    <span class="badge rounded-pill bg-emerald-subtle text-emerald px-2 py-0.5" style="font-size:0.7rem;">Sinkron Realtime</span>
                </div>
                <h2 class="{{ $totalCurrentBalance >= 0 ? 'text-emerald' : 'text-danger' }} fw-bold mb-2">
                    Rp {{ number_format($totalCurrentBalance, 0, ',', '.') }}
                </h2>
                <div class="border-top border-white/10 pt-2 small text-white-50" style="font-size:0.78rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class='bx bx-check text-emerald me-1'></i> Uang SPP Santri Lunas:</span>
                        <strong class="text-white">Rp {{ number_format($sppTotalAllTime, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class='bx bx-plus text-emerald me-1'></i> Kas Masuk Non-SPP:</span>
                        <strong class="text-white">Rp {{ number_format($generalIncomeAllTime, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class='bx bx-minus text-danger me-1'></i> Pengeluaran / Belanja:</span>
                        <strong class="text-danger">-Rp {{ number_format($generalExpenseAllTime, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alert Notifikasi -->
@if(session('success'))
    <div class="alert alert-success d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;">
        <div class="d-flex align-items-center gap-2">
            <i class='bx bx-check-circle fs-4 flex-shrink-0'></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<!-- Info Integrasi Kas SPP -->
<div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 mb-4 rounded-3 shadow-sm" style="background:rgba(56,189,248,0.1);border:1px solid rgba(56,189,248,0.25);color:#38bdf8;">
    <div class="d-flex align-items-center gap-2">
        <i class='bx bx-info-circle fs-4 flex-shrink-0'></i>
        <span style="font-size:0.87rem;color:#e2e8f0;">
            <strong class="text-white">Kas Iuran Santri Terhubung Otomatis:</strong> Total iuran SPP sebesar <strong class="text-emerald">Rp {{ number_format($sppTotalAllTime, 0, ',', '.') }}</strong> dari santri yang telah lunas otomatis ditambahkan ke Saldo Kas TPQ.
        </span>
    </div>
    <a href="{{ route('tpq.spp.index') }}" class="btn btn-sm btn-outline-info d-inline-flex align-items-center gap-1 text-nowrap" style="border-color:rgba(56,189,248,0.4);color:#38bdf8;font-size:0.8rem;">
        <i class='bx bx-wallet-alt'></i> <span>Buka Kas SPP</span>
    </a>
</div>

<!-- Summary Financial Metric Cards -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <!-- Sisa Saldo Kas Bersih -->
    <div class="col">
        <div class="stat-widget h-100" style="border-left:4px solid #10b981;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Total Saldo Kas Riil</span>
                    <div class="stat-value {{ $totalCurrentBalance >= 0 ? 'text-emerald' : 'text-danger' }}">
                        Rp {{ number_format($totalCurrentBalance, 0, ',', '.') }}
                    </div>
                    <small class="text-secondary">Uang kas siap digunakan</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bx-wallet'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Kas Masuk dari Iuran SPP Santri -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Kas Iuran SPP Santri</span>
                    <div class="stat-value text-emerald">
                        Rp {{ number_format($sppTotalAllTime, 0, ',', '.') }}
                    </div>
                    <small class="text-emerald d-block">
                        <i class='bx bx-plus-circle me-1'></i>Bulan {{ $monthNames[$selectedMonth] ?? 'Ini' }}: +Rp {{ number_format($sppThisMonth, 0, ',', '.') }}
                    </small>
                </div>
                <div class="stat-icon-wrapper icon-cyan">
                    <i class='bx bx-user-check'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemasukan Kas Non-SPP (Infaq/Donasi/Saldo Awal) -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Kas Masuk Non-SPP</span>
                    <div class="stat-value text-info">
                        Rp {{ number_format($generalIncomeThisMonth, 0, ',', '.') }}
                    </div>
                    <small class="text-secondary">Infaq, donasi & saldo awal</small>
                </div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class='bx bx-donate-heart'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengeluaran Kas (Belanja & Operasional) -->
    <div class="col">
        <div class="stat-widget h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Kas Keluar Belanja</span>
                    <div class="stat-value text-danger">
                        Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}
                    </div>
                    <small class="text-secondary">Beli buku, ATK, operasional</small>
                </div>
                <div class="stat-icon-wrapper icon-rose">
                    <i class='bx bx-shopping-bag'></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="tpq-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('tpq.cash.index') }}" class="row g-2 g-md-3 align-items-end">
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
                <option value="">Semua Bulan (Setahun)</option>
                @foreach($monthNames as $mNum => $mLabel)
                    <option value="{{ $mNum }}" {{ $selectedMonth == $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-transfer-alt me-1 text-emerald'></i>Jenis Kas
            </label>
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="masuk" {{ $selectedType === 'masuk' ? 'selected' : '' }}>Pemasukan (Masuk)</option>
                <option value="keluar" {{ $selectedType === 'keluar' ? 'selected' : '' }}>Pengeluaran (Keluar)</option>
            </select>
        </div>

        <div class="col-6 col-sm-4 col-lg-2">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-tag me-1 text-emerald'></i>Kategori
            </label>
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <optgroup label="Pemasukan">
                    @foreach($incomeCategories as $c)
                        <option value="{{ $c }}" {{ $selectedCategory == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="Pengeluaran">
                    @foreach($expenseCategories as $c)
                        <option value="{{ $c }}" {{ $selectedCategory == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </optgroup>
            </select>
        </div>

        <div class="col-12 col-sm-8 col-lg-4">
            <label class="form-label small fw-semibold mb-1 text-secondary">
                <i class='bx bx-search me-1 text-emerald'></i>Cari Uraian / Kode / PIC
            </label>
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Ketik kata kunci..." value="{{ $search }}">
                <button type="submit" class="btn btn-tpq-primary px-3 fw-semibold">
                    <i class='bx bx-search'></i> Filter
                </button>
                @if($search || $selectedType || $selectedCategory || $selectedMonth != now('Asia/Jakarta')->month)
                    <a href="{{ route('tpq.cash.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class='bx bx-reset'></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Table Transaksi Buku Kas -->
<div class="tpq-card overflow-hidden mb-4 shadow-sm">
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color:var(--tpq-border)!important;">
        <h6 class="mb-0 text-white fw-semibold d-flex align-items-center gap-2">
            <i class='bx bx-list-check text-emerald fs-5'></i>
            <span>Buku Kas Transaksi ({{ $transactions->total() }} Catatan)</span>
        </h6>
        <div class="d-flex align-items-center gap-2 small">
            <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Pemasukan (+)</span></span>
            <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Pengeluaran (-)</span></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="color:var(--tpq-text);">
            <thead style="background:rgba(0,0,0,0.25);border-bottom:1px solid var(--tpq-border);">
                <tr>
                    <th class="ps-4" style="width:50px;">No</th>
                    <th style="white-space:nowrap;">Tgl Transaksi</th>
                    <th style="white-space:nowrap;">Kode Transaksi</th>
                    <th>Jenis & Kategori</th>
                    <th>Uraian / Deskripsi</th>
                    <th>PIC / Donatur / Toko</th>
                    <th class="text-end" style="white-space:nowrap;">Kas Masuk (Debit)</th>
                    <th class="text-end" style="white-space:nowrap;">Kas Keluar (Kredit)</th>
                    <th style="white-space:nowrap;text-align:center;">Nota</th>
                    <th class="table-actions-cell pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $idx => $t)
                    @php
                        $isMasuk = $t->isIncome();
                    @endphp
                    <tr>
                        <td class="ps-4 text-secondary small">{{ $transactions->firstItem() + $idx }}</td>
                        <td style="white-space:nowrap;" class="text-white small">
                            {{ $t->transaction_date ? $t->transaction_date->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td style="white-space:nowrap;">
                            <span class="badge font-monospace {{ $isMasuk ? 'text-emerald' : 'text-danger' }} px-2 py-1" style="background:{{ $isMasuk ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.1)' }};border:1px solid {{ $isMasuk ? 'rgba(16,185,129,0.25)' : 'rgba(239,68,68,0.25)' }};font-size:0.75rem;">
                                {{ $t->transaction_code }}
                            </span>
                        </td>
                        <td>
                            <div style="min-width:140px;">
                                @if($isMasuk)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 mb-1" style="font-size:0.7rem;">
                                        <i class='bx bx-down-arrow-alt'></i> Masuk
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 mb-1" style="font-size:0.7rem;">
                                        <i class='bx bx-up-arrow-alt'></i> Keluar
                                    </span>
                                @endif
                                <strong class="d-block text-white small">{{ $t->category }}</strong>
                            </div>
                        </td>
                        <td>
                            <div style="min-width:180px;max-width:280px;">
                                <p class="mb-0 text-white small fw-medium text-wrap">{{ $t->description }}</p>
                                @if($t->notes)
                                    <small class="text-secondary d-block font-italic" style="font-size:0.72rem;">Catatan: {{ $t->notes }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="text-white small d-block">{{ $t->pic_name ?: '-' }}</span>
                            <small class="text-secondary" style="font-size:0.7rem;">Oleh: {{ $t->recorded_by ?? 'Admin' }}</small>
                        </td>
                        <td class="text-end" style="white-space:nowrap;">
                            @if($isMasuk)
                                <strong class="text-emerald" style="font-size:0.95rem;">+{{ $t->formatted_amount }}</strong>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td class="text-end" style="white-space:nowrap;">
                            @if(!$isMasuk)
                                <strong class="text-danger" style="font-size:0.95rem;">-{{ $t->formatted_amount }}</strong>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;text-align:center;">
                            @if($t->receipt_photo)
                                <a href="{{ asset('storage/' . $t->receipt_photo) }}" target="_blank" class="btn btn-sm btn-outline-info p-1 px-2 d-inline-flex align-items-center gap-1" title="Lihat Foto Nota Belanja">
                                    <i class='bx bx-image'></i> <span>Nota</span>
                                </a>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                        <td class="table-actions-cell pe-4">
                            <div class="d-inline-flex align-items-center justify-content-end gap-2 flex-nowrap" style="white-space: nowrap;">
                                <!-- Edit Modal Button -->
                                <button type="button" 
                                        class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center justify-content-center p-0 open-edit-modal" 
                                        style="width:31px;height:31px;border-radius:8px;" 
                                        title="Ubah Transaksi"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCashModal"
                                        onclick="openEditCashModal(this)"
                                        data-id="{{ $t->id }}"
                                        data-code="{{ $t->transaction_code }}"
                                        data-type="{{ $t->type }}"
                                        data-category="{{ $t->category }}"
                                        data-amount="{{ $t->amount }}"
                                        data-date="{{ $t->transaction_date ? $t->transaction_date->format('Y-m-d') : '' }}"
                                        data-description="{{ $t->description }}"
                                        data-pic="{{ $t->pic_name }}"
                                        data-notes="{{ $t->notes }}">
                                    <i class='bx bx-edit-alt fs-6 text-info' style="pointer-events: none;"></i>
                                </button>

                                <!-- Tombol Hapus (Membuka Modal Konfirmasi Modern) -->
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center p-0 open-delete-cash-modal" 
                                        style="width:31px;height:31px;border-radius:8px;" 
                                        title="Hapus Transaksi"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteCashModal"
                                        onclick="openDeleteCashModal(this)"
                                        data-action="{{ route('tpq.cash.destroy', $t) }}"
                                        data-id="{{ $t->id }}"
                                        data-code="{{ $t->transaction_code }}"
                                        data-type="{{ $t->type }}"
                                        data-category="{{ $t->category }}"
                                        data-amount="Rp {{ number_format($t->amount, 0, ',', '.') }}"
                                        data-date="{{ $t->transaction_date ? $t->transaction_date->translatedFormat('d F Y') : '-' }}"
                                        data-description="{{ $t->description }}"
                                        data-pic="{{ $t->pic_name ?? '-' }}">
                                    <i class='bx bx-trash fs-6' style="pointer-events: none;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            <i class='bx bx-wallet fs-1 text-muted d-block mb-2'></i>
                            Belum ada catatan transaksi kas pada filter periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;">
            {{ $transactions->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH TRANSAKSI KAS (MASUK / KELUAR) -->
<div class="modal fade" id="createCashModal" tabindex="-1" aria-labelledby="createCashModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tpq-modal-content">
            <!-- Modal Header -->
            <div class="modal-header border-bottom p-4" style="border-color:rgba(255,255,255,0.1)!important;">
                <div class="d-flex align-items-center gap-3">
                    <div id="modalHeaderIcon" style="width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                        <i class='bx bx-plus'></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="createCashModalLabel">
                            Catat Transaksi Kas
                        </h5>
                        <small class="text-secondary d-block" id="modalHeaderSubtitle">Pencatatan kas operasional TPQ</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="{{ route('tpq.cash.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <!-- Jenis Transaksi (Masuk / Keluar) -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Jenis Kas <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="type" id="typeMasuk" value="masuk" checked autocomplete="off">
                                <label class="btn btn-outline-success w-100 py-2 d-flex align-items-center justify-content-center gap-2" for="typeMasuk">
                                    <i class='bx bx-down-arrow-circle fs-5'></i> <strong>Kas Masuk (+)</strong>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="type" id="typeKeluar" value="keluar" autocomplete="off">
                                <label class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center gap-2" for="typeKeluar">
                                    <i class='bx bx-up-arrow-circle fs-5'></i> <strong>Kas Keluar (-)</strong>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Kategori Transaksi <span class="text-danger">*</span></label>
                        <select name="category" id="modalCategorySelect" class="form-select" required>
                            <!-- Dynamically populated via JS -->
                        </select>
                    </div>

                    <!-- Nominal Uang -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Nominal Uang (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;font-weight:bold;font-size:1.05rem;">Rp</span>
                            <input type="text" 
                                   inputmode="numeric" 
                                   id="modalAmountDisplay" 
                                   class="form-control" 
                                   placeholder="Contoh: 300.000" 
                                   autocomplete="off" 
                                   required 
                                   style="font-weight:700;font-size:1.15rem;letter-spacing:0.5px;">
                            <input type="hidden" name="amount" id="modalAmountInput" required>
                        </div>
                        <div id="modalAmountHelper" class="mt-1 text-emerald small fw-semibold" style="display:none;font-size:0.82rem;"></div>
                    </div>

                    <!-- Tanggal Transaksi & Penanggung Jawab -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ now('Asia/Jakarta')->toDateString() }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold" id="labelPic">Donatur / Toko / PIC</label>
                            <input type="text" name="pic_name" class="form-control" placeholder="Nama pihak terkait...">
                        </div>
                    </div>

                    <!-- Uraian / Keterangan Belanja -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Uraian / Keterangan Transaksi <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Beli 10 buku Iqro & 2 pack spidol whiteboard..." required></textarea>
                    </div>

                    <!-- Upload Foto Nota / Struk (Opsional) -->
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Foto Struk / Nota Pembelian (Opsional)</label>
                        <input type="file" name="receipt_photo" class="form-control" accept="image/*">
                        <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">Format JPG, PNG, WEBP (Maksimal 3MB)</small>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="mb-2">
                        <label class="form-label text-white small fw-semibold">Catatan Tambahan</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Titipan Ustadzah Nurul...">
                    </div>
                </div>

                <div class="modal-footer border-top p-3" style="background:rgba(0,0,0,0.3);border-color:rgba(255,255,255,0.1)!important;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tpq-gold px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow">
                        <i class='bx bx-check-circle fs-5'></i> Simpan Transaksi Kas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT TRANSAKSI KAS -->
<div class="modal fade" id="editCashModal" tabindex="-1" aria-labelledby="editCashModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-bottom p-4" style="border-color:rgba(255,255,255,0.1)!important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;border-radius:12px;background:rgba(56,189,248,0.2);display:flex;align-items:center;justify-content:center;color:#38bdf8;font-size:1.4rem;">
                        <i class='bx bx-edit-alt'></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="editCashModalLabel">
                            Ubah Transaksi Kas
                        </h5>
                        <small class="text-secondary d-block" id="editCodePreview">Kode Transaksi</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="editCashForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Kategori Transaksi <span class="text-danger">*</span></label>
                        <select name="category" id="editCategorySelect" class="form-select" required>
                            <optgroup label="Pemasukan">
                                @foreach($incomeCategories as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Pengeluaran">
                                @foreach($expenseCategories as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Nominal Uang (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;font-weight:bold;font-size:1.05rem;">Rp</span>
                            <input type="text" 
                                   inputmode="numeric" 
                                   id="editAmountDisplay" 
                                   class="form-control" 
                                   placeholder="Contoh: 300.000" 
                                   autocomplete="off" 
                                   required 
                                   style="font-weight:700;font-size:1.15rem;letter-spacing:0.5px;">
                            <input type="hidden" name="amount" id="editAmountInput" required>
                        </div>
                        <div id="editAmountHelper" class="mt-1 text-emerald small fw-semibold" style="display:none;font-size:0.82rem;"></div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" id="editDateInput" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white small fw-semibold">Donatur / Toko / PIC</label>
                            <input type="text" name="pic_name" id="editPicInput" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Uraian / Keterangan Transaksi <span class="text-danger">*</span></label>
                        <textarea name="description" id="editDescInput" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold">Ganti Foto Struk / Nota (Opsional)</label>
                        <input type="file" name="receipt_photo" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-white small fw-semibold">Catatan Tambahan</label>
                        <input type="text" name="notes" id="editNotesInput" class="form-control">
                    </div>
                </div>

                <div class="modal-footer border-top p-3" style="background:rgba(0,0,0,0.3);border-color:rgba(255,255,255,0.1)!important;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tpq-primary px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow">
                        <i class='bx bx-check-circle fs-5'></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS TRANSAKSI KAS (MODERN & RESPONSIF) -->
<div class="modal fade" id="deleteCashModal" tabindex="-1" aria-labelledby="deleteCashModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content tpq-modal-content modal-delete-danger">
            <!-- Modal Header -->
            <div class="modal-header border-bottom p-4 pb-3" style="border-color:rgba(239,68,68,0.25)!important; background:linear-gradient(135deg, rgba(239,68,68,0.15) 0%, rgba(15,28,48,0.6) 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="delete-icon-pulse flex-shrink-0" style="width:46px;height:46px;border-radius:14px;background:rgba(239,68,68,0.18);border:1px solid rgba(239,68,68,0.4);display:flex;align-items:center;justify-content:center;color:#ef4444;font-size:1.5rem;">
                        <i class='bx bx-trash'></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="deleteCashModalLabel">
                            Hapus Transaksi Kas?
                        </h5>
                        <small class="text-danger-emphasis d-block" style="font-size:0.78rem;">Tindakan permanen & membatalkan catatan kas</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <!-- Form Deletion -->
            <form id="deleteCashForm" method="POST" onsubmit="return validateDeleteCashSubmit(this)">
                @csrf
                @method('DELETE')
                <input type="hidden" name="cash_id" id="deleteCashIdInput" value="">
                
                <div class="modal-body p-4 pt-3">
                    <p class="text-secondary small mb-3">
                        Apakah Anda yakin ingin menghapus data catatan transaksi kas berikut dari buku kas TPQ?
                    </p>

                    <!-- Detail Card Transaksi -->
                    <div class="p-3 rounded-3 mb-3" style="background:rgba(15,23,42,0.65);border:1px solid rgba(255,255,255,0.08);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge font-monospace px-2 py-1 text-white" id="delCashCode" style="background:rgba(255,255,255,0.1);font-size:0.75rem;">-</span>
                            <span id="delCashTypeBadge" class="badge px-2 py-1">-</span>
                        </div>
                        
                        <div class="d-flex align-items-baseline justify-content-between mb-2">
                            <small class="text-secondary" style="font-size:0.8rem;">Nominal Transaksi:</small>
                            <span class="fw-bold font-monospace fs-5" id="delCashAmount" style="letter-spacing:0.3px;">Rp 0</span>
                        </div>

                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <small class="text-secondary" style="font-size:0.8rem;">Uraian / Deskripsi:</small>
                            <span class="fw-semibold text-white text-end small" id="delCashDesc">-</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <small class="text-secondary" style="font-size:0.8rem;">Kategori:</small>
                            <span class="text-white-50 small text-end" id="delCashCategory">-</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-secondary" style="font-size:0.8rem;">Tanggal & Pihak:</small>
                            <span class="text-secondary small text-end" id="delCashDatePic">-</span>
                        </div>
                    </div>

                    <!-- Warning Alert -->
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-0 py-2 px-3" style="background:rgba(239,68,68,0.12);border:1px dashed rgba(239,68,68,0.35);border-radius:10px;font-size:0.8rem;color:#fca5a5;">
                        <i class='bx bx-error-circle fs-5 flex-shrink-0'></i>
                        <span>Data yang dihapus tidak dapat dipulihkan dan saldo kas akan otomatis dihitung ulang.</span>
                    </div>
                </div>

                <div class="modal-footer border-top p-3" style="background:rgba(0,0,0,0.3);border-color:rgba(255,255,255,0.08)!important;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">
                        <i class='bx bx-x me-1'></i> Batal
                    </button>
                    <button type="submit" id="btnConfirmDeleteCash" class="btn btn-danger px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow">
                        <i class='bx bx-trash'></i> Ya, Hapus Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Global functions defined IMMEDIATELY so onclick works without waiting for DOMContentLoaded
    function openDeleteCashModal(btn) {
        if (!btn) return;
        try {
            const action = btn.getAttribute('data-action') || '';
            const id = btn.getAttribute('data-id') || '';
            const code = btn.getAttribute('data-code') || '-';
            const desc = btn.getAttribute('data-description') || '-';
            const amount = btn.getAttribute('data-amount') || 'Rp 0';
            const type = btn.getAttribute('data-type') || 'masuk';
            const category = btn.getAttribute('data-category') || '-';
            const date = btn.getAttribute('data-date') || '-';
            const pic = btn.getAttribute('data-pic') || '-';

            const form = document.getElementById('deleteCashForm');
            if (form) {
                if (action) {
                    form.action = action;
                } else if (id) {
                    form.action = '/tpq/cash/' + id;
                }
            }

            const idInput = document.getElementById('deleteCashIdInput');
            if (idInput && id) {
                idInput.value = id;
            }

            const codeEl = document.getElementById('delCashCode');
            if (codeEl) codeEl.textContent = code;

            const descEl = document.getElementById('delCashDesc');
            if (descEl) descEl.textContent = desc;

            const amountEl = document.getElementById('delCashAmount');
            if (amountEl) {
                amountEl.textContent = amount;
                amountEl.style.color = (type === 'masuk') ? '#34d399' : '#f87171';
            }

            const typeBadgeEl = document.getElementById('delCashTypeBadge');
            if (typeBadgeEl) {
                if (type === 'masuk') {
                    typeBadgeEl.className = 'badge bg-success-subtle text-success border border-success-subtle px-2 py-1';
                    typeBadgeEl.innerHTML = "<i class='bx bx-down-arrow-circle me-1'></i>Kas Masuk";
                } else {
                    typeBadgeEl.className = 'badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1';
                    typeBadgeEl.innerHTML = "<i class='bx bx-up-arrow-circle me-1'></i>Kas Keluar";
                }
            }

            const catEl = document.getElementById('delCashCategory');
            if (catEl) catEl.textContent = category;

            const datePicEl = document.getElementById('delCashDatePic');
            if (datePicEl) {
                const picText = (pic && pic !== '-') ? ` • PIC: ${pic}` : '';
                datePicEl.textContent = `${date}${picText}`;
            }

            const btnConfirm = document.getElementById('btnConfirmDeleteCash');
            if (btnConfirm) {
                btnConfirm.disabled = false;
                btnConfirm.innerHTML = "<i class='bx bx-trash'></i> Ya, Hapus Transaksi";
            }
        } catch (err) {
            console.error('Error in openDeleteCashModal:', err);
        }
    }
    window.openDeleteCashModal = openDeleteCashModal;

    function validateDeleteCashSubmit(form) {
        if (!form) return false;
        const idInput = document.getElementById('deleteCashIdInput');
        const hasId = idInput && idInput.value;
        const hasValidAction = form.action && !form.action.endsWith('/cash') && !form.action.endsWith('/cash/');
        
        if (!hasId && !hasValidAction) {
            alert('ID transaksi kas belum terdeteksi. Silakan tutup jendela modal dan klik tombol hapus sekali lagi.');
            return false;
        }

        const btnConfirm = document.getElementById('btnConfirmDeleteCash');
        if (btnConfirm) {
            btnConfirm.disabled = true;
            btnConfirm.innerHTML = "<i class='bx bx-loader-alt bx-spin me-1'></i> Menghapus...";
        }
        return true;
    }
    window.validateDeleteCashSubmit = validateDeleteCashSubmit;

    function openEditCashModal(btn) {
        if (!btn) return;
        try {
            const id = btn.getAttribute('data-id');
            const code = btn.getAttribute('data-code');
            const category = btn.getAttribute('data-category');
            const amount = btn.getAttribute('data-amount');
            const date = btn.getAttribute('data-date');
            const desc = btn.getAttribute('data-description');
            const pic = btn.getAttribute('data-pic');
            const notes = btn.getAttribute('data-notes');

            const editForm = document.getElementById('editCashForm');
            if (editForm && id) editForm.action = '/tpq/cash/' + id;

            const editCodePreview = document.getElementById('editCodePreview');
            if (editCodePreview) editCodePreview.textContent = code || '';

            const editCat = document.getElementById('editCategorySelect');
            if (editCat) editCat.value = category || '';

            const cleanAmount = (amount || '').toString().replace(/\D/g, '');
            const editDisplay = document.getElementById('editAmountDisplay');
            const editHidden = document.getElementById('editAmountInput');
            if (editDisplay) {
                editDisplay.value = cleanAmount ? cleanAmount.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
            }
            if (editHidden) {
                editHidden.value = cleanAmount;
            }

            const dateEl = document.getElementById('editDateInput');
            if (dateEl) dateEl.value = date || '';

            const descEl = document.getElementById('editDescInput');
            if (descEl) descEl.value = desc || '';

            const picEl = document.getElementById('editPicInput');
            if (picEl) picEl.value = pic || '';

            const notesEl = document.getElementById('editNotesInput');
            if (notesEl) notesEl.value = notes || '';
        } catch (err) {
            console.error('Error in openEditCashModal:', err);
        }
    }
    window.openEditCashModal = openEditCashModal;

    document.addEventListener('DOMContentLoaded', function () {
        const incomeCats = @json(array_values($incomeCategories));
        const expenseCats = @json(array_values($expenseCategories));

        const categorySelect = document.getElementById('modalCategorySelect');
        const headerIcon = document.getElementById('modalHeaderIcon');
        const headerSubtitle = document.getElementById('modalHeaderSubtitle');
        const labelPic = document.getElementById('labelPic');

        // Indonesian Terbilang generator for live user feedback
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

        // Live Rupiah Currency Input Formatter (dots for thousands, no browser step errors)
        function attachRupiahFormatter(displayEl, hiddenEl, helperEl) {
            if (!displayEl) return;

            function syncValue() {
                const rawDigits = displayEl.value.replace(/\D/g, '');
                if (!rawDigits) {
                    displayEl.value = '';
                    if (hiddenEl) hiddenEl.value = '';
                    if (helperEl) {
                        helperEl.style.display = 'none';
                        helperEl.textContent = '';
                    }
                    return;
                }

                // Format with dots as thousand separator (e.g. 300.000)
                const formatted = rawDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                displayEl.value = formatted;
                if (hiddenEl) hiddenEl.value = rawDigits;

                if (helperEl) {
                    const num = parseInt(rawDigits, 10);
                    if (num > 0) {
                        const terbilang = angkaTerbilang(num);
                        helperEl.innerHTML = `<i class='bx bx-check-double me-1'></i>${terbilang}`;
                        helperEl.style.display = 'block';
                    } else {
                        helperEl.style.display = 'none';
                        helperEl.textContent = '';
                    }
                }
            }

            displayEl.addEventListener('input', syncValue);
            displayEl.addEventListener('paste', function() {
                setTimeout(syncValue, 10);
            });
            displayEl.addEventListener('blur', syncValue);

            if (displayEl.value) {
                syncValue();
            }
        }

        // Initialize currency inputs for Create & Edit Modals
        const createDisplay = document.getElementById('modalAmountDisplay');
        const createHidden = document.getElementById('modalAmountInput');
        const createHelper = document.getElementById('modalAmountHelper');
        attachRupiahFormatter(createDisplay, createHidden, createHelper);

        const editDisplay = document.getElementById('editAmountDisplay');
        const editHidden = document.getElementById('editAmountInput');
        const editHelper = document.getElementById('editAmountHelper');
        attachRupiahFormatter(editDisplay, editHidden, editHelper);

        // Safeguard on submit to guarantee hidden values are populated
        document.querySelectorAll('form').forEach(function(f) {
            f.addEventListener('submit', function() {
                if (createDisplay && createHidden) {
                    createHidden.value = createDisplay.value.replace(/\D/g, '');
                }
                if (editDisplay && editHidden) {
                    editHidden.value = editDisplay.value.replace(/\D/g, '');
                }
            });
        });

        function updateCategoryOptions(type) {
            if (!categorySelect) return;
            categorySelect.innerHTML = '';
            const list = (type === 'masuk') ? incomeCats : expenseCats;

            list.forEach(function(cat) {
                const opt = document.createElement('option');
                opt.value = cat;
                opt.textContent = cat;
                categorySelect.appendChild(opt);
            });

            if (type === 'masuk') {
                if (headerIcon) {
                    headerIcon.style.background = 'rgba(16,185,129,0.2)';
                    headerIcon.style.color = '#34d399';
                }
                if (headerSubtitle) headerSubtitle.textContent = 'Pencatatan kas masuk / saldo / infaq baru';
                if (labelPic) labelPic.textContent = 'Nama Donatur / Penyetor';
            } else {
                if (headerIcon) {
                    headerIcon.style.background = 'rgba(239,68,68,0.2)';
                    headerIcon.style.color = '#f87171';
                }
                if (headerSubtitle) headerSubtitle.textContent = 'Pencatatan pengeluaran / belanja barang operasional';
                if (labelPic) labelPic.textContent = 'Nama Toko / Penerima Dana / PIC';
            }
        }

        const createModalEl = document.getElementById('createCashModal');
        if (createModalEl) {
            createModalEl.addEventListener('show.bs.modal', function (event) {
                const triggerBtn = event.relatedTarget;
                if (triggerBtn && triggerBtn.getAttribute) {
                    const targetType = triggerBtn.getAttribute('data-type') || 'masuk';
                    const radioMasuk = document.getElementById('typeMasuk');
                    const radioKeluar = document.getElementById('typeKeluar');
                    if (targetType === 'masuk') {
                        if (radioMasuk) radioMasuk.checked = true;
                    } else {
                        if (radioKeluar) radioKeluar.checked = true;
                    }
                    updateCategoryOptions(targetType);
                }
            });

            createModalEl.addEventListener('shown.bs.modal', function () {
                if (createDisplay) createDisplay.focus();
            });
        }

        // Direct click fallback for buttons
        document.querySelectorAll('.open-create-modal').forEach(function(button) {
            button.addEventListener('click', function (e) {
                const targetType = this.getAttribute('data-type') || 'masuk';
                const radioMasuk = document.getElementById('typeMasuk');
                const radioKeluar = document.getElementById('typeKeluar');
                if (targetType === 'masuk') {
                    if (radioMasuk) radioMasuk.checked = true;
                } else {
                    if (radioKeluar) radioKeluar.checked = true;
                }
                updateCategoryOptions(targetType);
            });
        });

        // Radio change
        const typeMasuk = document.getElementById('typeMasuk');
        if (typeMasuk) {
            typeMasuk.addEventListener('change', function() {
                if (this.checked) updateCategoryOptions('masuk');
            });
        }
        const typeKeluar = document.getElementById('typeKeluar');
        if (typeKeluar) {
            typeKeluar.addEventListener('change', function() {
                if (this.checked) updateCategoryOptions('keluar');
            });
        }

        // Initialize default
        updateCategoryOptions('masuk');

        // Event delegation for both edit and delete buttons
        document.addEventListener('click', function(e) {
            const delBtn = e.target.closest('.open-delete-cash-modal');
            if (delBtn) {
                openDeleteCashModal(delBtn);
                return;
            }
            const editBtn = e.target.closest('.open-edit-modal');
            if (editBtn) {
                openEditCashModal(editBtn);
                return;
            }
        });

        // Bootstrap show.bs.modal event listener fallback
        const deleteCashModalEl = document.getElementById('deleteCashModal');
        if (deleteCashModalEl) {
            deleteCashModalEl.addEventListener('show.bs.modal', function(event) {
                if (event.relatedTarget) {
                    openDeleteCashModal(event.relatedTarget);
                }
            });
        }

        const editCashModalEl = document.getElementById('editCashModal');
        if (editCashModalEl) {
            editCashModalEl.addEventListener('show.bs.modal', function(event) {
                if (event.relatedTarget) {
                    openEditCashModal(event.relatedTarget);
                }
            });
        }
    });
</script>
@endpush
@endsection
