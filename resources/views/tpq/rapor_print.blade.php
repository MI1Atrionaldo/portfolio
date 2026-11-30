<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lapor Hasil Belajar • {{ $student->name }} ({{ $student->nis }})</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>

    <!-- Google Fonts: Amiri & Plus Jakarta Sans & Times-like Serif for official look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- html2canvas for high quality JPG download -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

    <style>
        :root {
            --rapor-bg: #f1f5f9;
            --rapor-paper: #ffffff;
            --rapor-ink: #0f172a;
            --rapor-border: #1e293b;
            --rapor-green: #065f46;
            --rapor-header-bg: #eaf3ea;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            background-color: var(--rapor-bg);
            color: var(--rapor-ink);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* Top Action Toolbar */
        .rapor-toolbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.85rem 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .rapor-wrapper {
            padding: 1.5rem 0.5rem 3.5rem;
            display: flex;
            justify-content: flex-start;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            background: #0f172a;
            box-sizing: border-box;
        }

        @media (min-width: 840px) {
            .rapor-wrapper {
                justify-content: center;
                padding: 2.5rem 1rem 4rem;
            }
        }

        /* The Sheet of Paper (Standard A4 Form Factor: 794px x 1123px) */
        .rapor-sheet {
            background: var(--rapor-paper);
            width: 794px !important;
            min-width: 794px !important;
            max-width: 794px !important;
            min-height: 1120px;
            margin: 0 auto;
            padding: 28px 32px 32px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.25), 0 2px 10px rgba(0, 0, 0, 0.12);
            position: relative;
            background-color: #fff;
            color: #111;
            box-sizing: border-box;
            flex-shrink: 0;
        }

        /* Islamic Ornamental Frame Borders */
        .islamic-frame {
            border: 2px solid #2d3748;
            padding: 18px 22px;
            position: relative;
            background: #fff;
            box-sizing: border-box;
        }

        .islamic-frame::before {
            content: '';
            position: absolute;
            inset: 3px;
            border: 1px solid #718096;
            pointer-events: none;
        }

        /* Decorative Corner Ornaments */
        .corner-ornament {
            position: absolute;
            width: 28px;
            height: 28px;
            pointer-events: none;
            z-index: 2;
        }
        .corner-tl { top: -2px; left: -2px; border-top: 5px solid #065f46; border-left: 5px solid #065f46; }
        .corner-tr { top: -2px; right: -2px; border-top: 5px solid #065f46; border-right: 5px solid #065f46; }
        .corner-bl { bottom: -2px; left: -2px; border-bottom: 5px solid #065f46; border-left: 5px solid #065f46; }
        .corner-br { bottom: -2px; right: -2px; border-bottom: 5px solid #065f46; border-right: 5px solid #065f46; }

        /* Secondary Corner Accent */
        .corner-accent {
            position: absolute;
            width: 16px;
            height: 16px;
            background: #d97706;
            opacity: 0.15;
            pointer-events: none;
        }
        .accent-tl { top: 6px; left: 6px; }
        .accent-tr { top: 6px; right: 6px; }
        .accent-bl { bottom: 6px; left: 6px; }
        .accent-br { bottom: 6px; right: 6px; }

        /* Kop Header */
        .rapor-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 12px;
            position: relative;
        }

        .rapor-logo-box {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .rapor-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .rapor-header-text {
            text-align: center;
            flex: 1;
        }

        .rapor-header-text h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin: 0 0 2px 0;
            color: #0f172a;
            text-transform: uppercase;
        }

        .rapor-header-text h2 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin: 0 0 4px 0;
            color: #065f46;
            text-transform: uppercase;
        }

        .rapor-header-text p {
            font-size: 0.78rem;
            margin: 0;
            color: #475569;
            font-weight: 500;
        }

        /* Kop Divider Double Line */
        .kop-divider {
            border: 0;
            border-top: 3px solid #0f172a;
            border-bottom: 1px solid #0f172a;
            height: 5px;
            margin: 8px 0 16px 0;
        }

        /* Identity Block */
        .rapor-identity-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 0.82rem;
            color: #0f172a;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .rapor-identity-table td {
            padding: 3px 4px;
            vertical-align: top;
            box-sizing: border-box;
        }

        .rapor-identity-table td.label-cell {
            font-weight: 700;
            width: 14%;
            white-space: nowrap;
            text-transform: uppercase;
            font-size: 0.78rem;
            color: #1e293b;
        }

        .rapor-identity-table td.colon-cell {
            width: 2%;
            text-align: center;
            font-weight: 700;
        }

        .rapor-identity-table td.val-cell {
            font-weight: 700;
            width: 34%;
            color: #0f172a;
            word-break: break-word;
            line-height: 1.3;
        }

        /* Main Grade Table */
        .rapor-grades-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
            margin-bottom: 16px;
            color: #0f172a;
        }

        .rapor-grades-table th,
        .rapor-grades-table td {
            border: 1px solid #334155;
            padding: 5px 8px;
        }

        .rapor-grades-table thead th {
            background-color: var(--rapor-header-bg);
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            font-size: 0.82rem;
            color: #064e3b;
        }

        .rapor-grades-table tbody tr.section-row td {
            background-color: #f8fafc;
            font-weight: 700;
            color: #0f172a;
        }

        .rapor-grades-table tbody tr.summary-row td {
            background-color: var(--rapor-header-bg);
            font-weight: 800;
            color: #064e3b;
        }

        .text-center { text-align: center !important; }
        .text-end { text-align: right !important; }
        .fw-bold { font-weight: 700 !important; }

        /* Secondary Tables (Absensi & Sikap) */
        .rapor-bottom-tables {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .rapor-sub-table {
            width: 48%;
            border-collapse: collapse;
            font-size: 0.8rem;
            color: #0f172a;
        }

        .rapor-sub-table th,
        .rapor-sub-table td {
            border: 1px solid #334155;
            padding: 4px 8px;
        }

        .rapor-sub-table td.label-col {
            background-color: var(--rapor-header-bg);
            font-weight: 700;
            text-align: center;
            width: 28%;
            color: #064e3b;
        }

        /* Signatures Block */
        .rapor-signatures {
            margin-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 0.82rem;
            color: #0f172a;
        }

        .sig-col-parent {
            width: 32%;
            text-align: center;
        }

        .sig-col-parent .sig-title,
        .sig-col-wali .sig-title {
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 8px;
            color: #1e293b;
        }

        .sig-space-parent {
            height: 72px;
        }

        .sig-col-parent .sig-name-parent {
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #334155;
            font-size: 0.8rem;
        }

        /* Middle: QR Verification Badge */
        .sig-col-qr {
            width: 26%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding-bottom: 4px;
        }

        .sig-qr-box {
            background: #ffffff;
            padding: 5px;
            border-radius: 8px;
            border: 1.5px solid rgba(6, 95, 70, 0.28);
            box-shadow: 0 3px 10px rgba(6, 95, 70, 0.08);
            display: inline-block;
        }

        .sig-qr-img {
            width: 62px;
            height: 62px;
            display: block;
            border-radius: 4px;
        }

        .sig-qr-label {
            font-size: 0.58rem;
            font-weight: 800;
            color: #065f46;
            letter-spacing: 0.08em;
            margin-top: 5px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }

        .sig-qr-desc {
            font-size: 0.49rem;
            color: #64748b;
            line-height: 1.15;
            max-width: 130px;
            margin-top: 1px;
        }

        /* Right: Wali Kelas */
        .sig-col-wali {
            width: 36%;
            text-align: center;
            position: relative;
        }

        .sig-stamp-wrapper {
            position: relative;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px 0;
        }

        .sig-handwritten-img {
            height: 74px;
            width: auto;
            max-width: 100%;
            position: relative;
            z-index: 3;
            filter: drop-shadow(0 1px 1.5px rgba(0, 0, 0, 0.18));
            transform: translateY(-2px);
        }

        /* Authentic Official Circular Stamp */
        .rapor-official-stamp {
            position: absolute;
            left: 12px;
            top: -6px;
            width: 84px;
            height: 84px;
            border-radius: 50%;
            border: 2px solid rgba(6, 95, 70, 0.85);
            color: #065f46;
            transform: rotate(-10deg);
            z-index: 2;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: inset 0 0 0 1.5px rgba(6, 95, 70, 0.55);
            background: radial-gradient(circle, rgba(6, 95, 70, 0.06) 0%, rgba(6, 95, 70, 0.02) 70%, transparent 100%);
            padding: 3px;
        }

        .stamp-ring-inner {
            position: absolute;
            inset: 4px;
            border: 1px dashed rgba(6, 95, 70, 0.65);
            border-radius: 50%;
            pointer-events: none;
        }

        .stamp-text-top {
            font-size: 0.50rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            line-height: 1;
            text-transform: uppercase;
        }

        .stamp-text-mid {
            font-size: 0.56rem;
            font-weight: 900;
            letter-spacing: 0.06em;
            line-height: 1.1;
            color: #047857;
        }

        .stamp-stars {
            font-size: 0.54rem;
            color: #065f46;
            margin: 1px 0;
            display: flex;
            align-items: center;
            gap: 2px;
            justify-content: center;
        }

        .stamp-text-bottom {
            font-size: 0.50rem;
            font-weight: 800;
            letter-spacing: 0.07em;
            line-height: 1;
            text-transform: uppercase;
            color: #065f46;
        }

        .stamp-text-city {
            font-size: 0.43rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #047857;
            line-height: 1;
        }

        .sig-col-wali .sig-name {
            font-weight: 800;
            display: inline-block;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 1px;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.04em;
            font-size: 0.85rem;
        }

        .sig-col-wali .sig-nip {
            font-size: 0.68rem;
            color: #64748b;
            font-weight: 600;
            margin-top: 2px;
        }

        /* Watermark */
        .rapor-watermark {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-25deg);
            font-family: 'Cinzel', serif;
            font-size: 4.8rem;
            font-weight: 900;
            color: rgba(6, 95, 70, 0.038);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            z-index: 1;
        }

        /* Print Media Styles */
        @page {
            size: A4 portrait;
            margin: 8mm 6mm;
        }

        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .rapor-toolbar {
                display: none !important;
            }
            .rapor-wrapper {
                padding: 0 !important;
                margin: 0 !important;
            }
            .rapor-sheet {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px 14px !important;
                margin: 0 !important;
            }
            .tpq-modal-backdrop {
                display: none !important;
            }
        }

        /* Unpublish Confirmation Modal */
        .tpq-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(3, 7, 18, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s;
        }
        .tpq-modal-backdrop.show {
            opacity: 1;
            visibility: visible;
        }
        .tpq-modal-dialog {
            background: #0f1c30;
            border: 1px solid rgba(245, 158, 11, 0.45);
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.85), 0 0 35px rgba(245, 158, 11, 0.2);
            border-radius: 16px;
            width: 100%;
            max-width: 450px;
            padding: 2.25rem 1.85rem;
            text-align: center;
            position: relative;
            transform: scale(0.92) translateY(12px);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            color: #f8fafc;
        }
        .tpq-modal-backdrop.show .tpq-modal-dialog {
            transform: scale(1) translateY(0);
        }
        .tpq-modal-icon-warning {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: rgba(245, 158, 11, 0.12);
            border: 2px solid rgba(245, 158, 11, 0.45);
            color: #f59e0b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 0 25px rgba(245, 158, 11, 0.25);
            animation: alertPulseWarning 2s ease-in-out infinite;
        }
        @keyframes alertPulseWarning {
            0%, 100% { box-shadow: 0 0 15px rgba(245, 158, 11, 0.2); transform: scale(1); }
            50% { box-shadow: 0 0 32px rgba(245, 158, 11, 0.45); transform: scale(1.04); }
        }
        .btn-tpq-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: 1px solid #fbbf24;
            color: #0f172a !important;
            font-weight: 700;
            border-radius: 8px;
            padding: 0.65rem 1.35rem;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.35);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        .btn-tpq-warning:hover {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            color: #0f172a !important;
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.45);
        }
        .btn-tpq-outline {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #cbd5e1;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.65rem 1.35rem;
            transition: all 0.2s;
        }
        .btn-tpq-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.35);
        }
    </style>
</head>
<body>

    <!-- Top Action Toolbar (Hidden during Print & JPG Generation) -->
    <header class="rapor-toolbar no-print">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
            <!-- Left: Info & Status -->
            <div class="d-flex align-items-center gap-2">
                @if(!empty($isAdmin))
                    <a href="{{ route('tpq.students.show', $student) }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1">
                        <i class='bx bx-arrow-back'></i> Kembali ke Detail Santri
                    </a>
                @else
                    <a href="{{ route('santri.portal') }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1">
                        <i class='bx bx-arrow-back'></i> Kembali ke Portal
                    </a>
                @endif

                @if($grade && $grade->is_published)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class='bx bxs-check-shield'></i> <strong>Status: DITERBITKAN RESMI</strong>
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class='bx bx-time'></i> <strong>Status: DRAFT (Belum Diterbitkan)</strong>
                    </span>
                @endif
            </div>

            <!-- Right: Action Buttons -->
            <div class="d-flex align-items-center gap-2">
                @if(!empty($isAdmin))
                    <!-- Admin: Publish / Unpublish Toggle -->
                    @if($grade && $grade->is_published)
                        <button type="button" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1 shadow-sm" onclick="openUnpublishModal()">
                            <i class='bx bx-undo'></i> Tarik Publikasi (Draft)
                        </button>
                    @else
                        <form action="{{ route('tpq.students.publish-rapor', $student) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 shadow">
                                <i class='bx bx-broadcast'></i> <strong>Terbitkan Rapor untuk Santri</strong>
                            </button>
                        </form>
                    @endif
                @endif

                <!-- Print / Save as PDF Button -->
                <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow" onclick="window.print()">
                    <i class='bx bx-printer fs-5'></i> <strong>Cetak / Simpan PDF</strong>
                </button>

                <!-- Download as JPG Button -->
                <button type="button" id="btnDownloadJpg" class="btn btn-sm btn-warning text-dark fw-bold d-inline-flex align-items-center gap-1 shadow" onclick="downloadRaporJpg()">
                    <i class='bx bx-image fs-5'></i> <strong>Download Gambar (JPG)</strong>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Screen Preview Hint -->
    <div class="mobile-rapor-hint d-md-none text-center py-2 px-3 small no-print" style="background:#090d16;color:#94a3b8;border-bottom:1px solid rgba(255,255,255,0.08);">
        <i class='bx bx-move-horizontal text-emerald me-1'></i> <span>Geser ke samping untuk melihat lembar rapor utuh A4, atau klik <strong>Download Gambar (JPG)</strong> untuk menyimpan.</span>
    </div>

    @php
        // Helper calculation for values (null jika belum diinput oleh ustadz)
        $tilawah = $grade ? ($grade->tilawah_membaca ?? $grade->makharijul_huruf) : null;
        $menulis = $grade ? $grade->menulis : null;
        $hafalan = $grade ? ($grade->hafalan ?? $grade->hafalan_surat) : null;
        $aqidah = $grade ? ($grade->aqidah_akhlak ?? $grade->adab_akhlak) : null;
        $fiqih = $grade ? $grade->fiqih : null;
        $ski = $grade ? $grade->ski : null;
        $praktek = $grade ? $grade->praktek_ibadah : null;
        $subuh = $grade ? $grade->didikan_subuh : null;

        $validScores = array_filter([$tilawah, $menulis, $hafalan, $aqidah, $fiqih, $ski, $praktek, $subuh], fn($v) => !is_null($v));
        $totalNilai = count($validScores) > 0 ? array_sum($validScores) : null;
        $rataRata = count($validScores) > 0 ? round($totalNilai / count($validScores), 1) : null;

        $waliKelas = $grade->wali_kelas ?? 'TRIO NALDO, A.Md.Kom';
        $tanggalTerbit = ($grade && $grade->published_at) 
            ? $grade->published_at->translatedFormat('d F Y') 
            : now()->translatedFormat('d F Y');
    @endphp

    <!-- Paper Sheet Container -->
    <div class="rapor-wrapper">
        <div class="rapor-sheet" id="raporDocument">
            <!-- Background Watermark -->
            <div class="rapor-watermark">AL-MUTTAQIN</div>

            <!-- Authentic Islamic Corner Frame -->
            <div class="islamic-frame">
                <div class="corner-ornament corner-tl"></div>
                <div class="corner-ornament corner-tr"></div>
                <div class="corner-ornament corner-bl"></div>
                <div class="corner-ornament corner-br"></div>

                <div class="corner-accent accent-tl"></div>
                <div class="corner-accent accent-tr"></div>
                <div class="corner-accent accent-bl"></div>
                <div class="corner-accent accent-br"></div>

                <!-- 1. Kop Resmi Lembaga -->
                <div class="rapor-header">
                    <!-- Left Logo: BKS TPQ TQA -->
                    <div class="rapor-logo-box">
                        <img src="{{ asset('assets/images/logobkstpq.png') }}" alt="Logo BKS TPQ">
                    </div>

                    <!-- Center Text -->
                    <div class="rapor-header-text">
                        <h1>LAPORAN HASIL BELAJAR</h1>
                        <h2>TPQ MUSHALLA AL-MUTTAQIN</h2>
                        <p>Jln. Sisingamangaraja IV No 2 Kel. Simpang Haru Kec. Padang Timur Kota Padang</p>
                    </div>

                    <!-- Right Logo: Resmi TPQ Mushalla Al-Muttaqin -->
                    <div class="rapor-logo-box">
                        <img src="{{ asset('assets/images/logo_almuttaqin.png') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="border-radius:50%;border:2px solid #065f46;">
                    </div>
                </div>

                <!-- Divider Ganda Kop -->
                <div class="kop-divider"></div>

                <!-- 2. Identitas Santri & TPQ -->
                <table class="rapor-identity-table">
                    <tr>
                        <td class="label-cell">NAMA TPQ</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell">MUSHALLA AL - MUTTAQIN</td>
                        
                        <td class="label-cell">NAMA SANTRI</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell" style="font-size:0.88rem;color:#064e3b;">{{ strtoupper($student->name) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">ALAMAT</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell">JLN. SISINGAMANGARAJA IV NO 2</td>

                        <td class="label-cell">NIS / NO. INDUK</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell font-monospace">{{ $student->nis ?? 'TPQ-2026-001' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">KELAS</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell">{{ strtoupper($student->class ?? '1 ( SATU )') }}</td>

                        <td class="label-cell">SEMESTER</td>
                        <td class="colon-cell">:</td>
                        <td class="val-cell">{{ strtoupper($grade->semester ?? 'SEMESTER II') }}</td>
                    </tr>
                </table>

                <!-- 3. Tabel Nilai 8 Mata Pelajaran Kurikulum TPA / Iqro' -->
                <table class="rapor-grades-table">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 36px;">No</th>
                            <th rowspan="2">Bidang Studi</th>
                            <th colspan="2" style="width: 260px;">Nilai</th>
                            <th rowspan="2" style="width: 140px;">Catatan</th>
                        </tr>
                        <tr>
                            <th style="width: 75px;">Angka</th>
                            <th style="width: 185px;">Huruf</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- I. Pelajaran Pokok -->
                        <tr class="section-row">
                            <td class="text-center fw-bold">I</td>
                            <td colspan="4" class="fw-bold">Pelajaran Pokok</td>
                        </tr>

                        <!-- 1. Al-Qur'an -->
                        <tr style="background:#fafafa;">
                            <td class="text-center">1.</td>
                            <td colspan="4" class="fw-bold">Al-Qur'an</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>a. Tilawah / Membaca</td>
                            <td class="text-center fw-bold">{{ $tilawah }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($tilawah) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($tilawah) }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>b. Menulis</td>
                            <td class="text-center fw-bold">{{ $menulis }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($menulis) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($menulis) }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>c. Hafalan</td>
                            <td class="text-center fw-bold">{{ $hafalan }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($hafalan) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($hafalan) }}</td>
                        </tr>

                        <!-- 2. Pengetahuan Keislaman -->
                        <tr style="background:#fafafa;">
                            <td class="text-center">2.</td>
                            <td colspan="4" class="fw-bold">Pengetahuan Keislaman</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>a. Aqidah Akhlak</td>
                            <td class="text-center fw-bold">{{ $aqidah }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($aqidah) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($aqidah) }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>b. Fiqih</td>
                            <td class="text-center fw-bold">{{ $fiqih }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($fiqih) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($fiqih) }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>c. SKI (Sejarah Kebudayaan Islam)</td>
                            <td class="text-center fw-bold">{{ $ski }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($ski) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($ski) }}</td>
                        </tr>

                        <!-- 3. Praktek Ibadah -->
                        <tr>
                            <td class="text-center">3.</td>
                            <td class="fw-bold">Praktek Ibadah</td>
                            <td class="text-center fw-bold">{{ $praktek }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($praktek) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($praktek) }}</td>
                        </tr>

                        <!-- 4. Didikan Subuh -->
                        <tr>
                            <td class="text-center">4.</td>
                            <td class="fw-bold">Didikan Subuh</td>
                            <td class="text-center fw-bold">{{ $subuh }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($subuh) }}</td>
                            <td class="text-center small">{{ \App\Models\Grade::getCatatanPredikat($subuh) }}</td>
                        </tr>

                        <!-- Baris Jumlah & Rata-rata -->
                        <tr class="summary-row">
                            <td colspan="2" class="text-center fw-bold">Jumlah</td>
                            <td class="text-center fw-bold">{{ $totalNilai ?? '-' }}</td>
                            <td class="text-center fw-bold">{{ $totalNilai ? \App\Models\Grade::terbilangDigit($totalNilai) : '-' }}</td>
                            <td class="text-center small fw-bold">Skala 800</td>
                        </tr>
                        <tr class="summary-row">
                            <td colspan="2" class="text-center fw-bold">Rata-rata</td>
                            <td class="text-center fw-bold">{{ $rataRata ?? '-' }}</td>
                            <td class="text-center fw-bold">{{ $rataRata ? \App\Models\Grade::terbilangDigit($rataRata) : '-' }}</td>
                            <td class="text-center small fw-bold">{{ $rataRata ? \App\Models\Grade::getCatatanRataRata($rataRata) : '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- 4. Dua Tabel Tambahan: Absensi & Sikap -->
                <div class="rapor-bottom-tables">
                    <!-- Tabel Absensi -->
                    <table class="rapor-subtable rapor-sub-table">
                        <tr>
                            <td rowspan="4" class="label-col">Absensi</td>
                            <td style="width: 38%;">Hadir</td>
                            <td class="text-center fw-bold">{{ ($attendance && $attendance->hadir > 0) ? $attendance->hadir . ' Hari' : '0 Hari' }}</td>
                        </tr>
                        <tr>
                            <td>Sakit</td>
                            <td class="text-center">{{ $attendance->sakit ? $attendance->sakit . ' Hari' : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Izin</td>
                            <td class="text-center">{{ $attendance->izin ? $attendance->izin . ' Hari' : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Alpa</td>
                            <td class="text-center">{{ $attendance->alpa ? $attendance->alpa . ' Hari' : '-' }}</td>
                        </tr>
                    </table>

                    <!-- Tabel Sikap / Karakter -->
                    <table class="rapor-subtable rapor-sub-table">
                        <tr>
                            <td rowspan="3" class="label-col">Sikap</td>
                            <td style="width: 44%;">Kelakuan</td>
                            <td class="text-center fw-bold">{{ $grade->kelakuan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Kerajinan</td>
                            <td class="text-center fw-bold">{{ $grade->kerajinan ?? 'B' }}</td>
                        </tr>
                        <tr>
                            <td>Kebersihan</td>
                            <td class="text-center fw-bold">{{ $grade->kebersihan ?? 'B' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- 5. Tanda Tangan & Pengesahan Dokumen Resmi -->
                <div class="rapor-signatures">
                    <!-- Sisi Kiri: Orang Tua / Wali Santri -->
                    <div class="sig-col-parent">
                        <div class="sig-title">
                            Mengetahui :<br>
                            Orang Tua / Wali Santri
                        </div>
                        <div class="sig-space-parent"></div>
                        <div class="sig-name-parent">
                            (&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
                        </div>
                    </div>

                    <!-- Sisi Tengah: QR Code Validasi Resmi TPQ Al-Muttaqin -->
                    <div class="sig-col-qr">
                        <div class="sig-qr-box">
                            <img src="{{ asset('assets/images/qr_almuttaqin.png') }}" class="sig-qr-img" alt="QR Validasi Rapor">
                        </div>
                        <div class="sig-qr-label">
                            <i class='bx bxs-shield-alt-2'></i> VALIDASI DIGITAL
                        </div>
                        <div class="sig-qr-desc">
                            Scan QR untuk verifikasi keaslian dokumen resmi
                        </div>
                    </div>

                    <!-- Sisi Kanan: Wali Kelas dengan Tanda Tangan Asli & Stempel Resmi -->
                    <div class="sig-col-wali">
                        <div class="sig-title">
                            Padang, {{ $tanggalTerbit }}<br>
                            Wali Kelas
                        </div>
                        <div class="sig-stamp-wrapper">
                            <!-- Tanda Tangan Asli Wali Kelas (Transparan) -->
                            <img src="{{ asset('assets/images/ttd_wali_kelas.png') }}" class="sig-handwritten-img" alt="Tanda Tangan Asli Wali Kelas">
                        </div>
                        <div class="sig-name">
                            {{ $waliKelas }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Script for Generating High-Resolution JPG -->
    <script>
        function downloadRaporJpg() {
            const btn = document.getElementById('btnDownloadJpg');
            const originalContent = btn.innerHTML;
            btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memproses JPG...";
            btn.disabled = true;

            const element = document.getElementById('raporDocument');

            // Simpan posisi scroll sebelum render
            const originalScrollLeft = window.pageXOffset || document.documentElement.scrollLeft || document.body.scrollLeft || 0;
            const originalScrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            window.scrollTo(0, 0);

            // Configure html2canvas for sharp 300DPI-like rendering with desktop canvas emulation
            html2canvas(element, {
                scale: 2.2, // Ultra High resolution
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false,
                width: 794,
                windowWidth: 1024, // Memastikan html2canvas mengklon dalam mode desktop tanpa dipengaruhi lebar layar HP
                scrollX: 0,
                scrollY: 0
            }).then(canvas => {
                window.scrollTo(originalScrollLeft, originalScrollTop);
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                const link = document.createElement('a');
                
                // Format file name: Rapor_TPQ_NamaSantri_Semester.jpg
                const studentName = '{{ \Illuminate\Support\Str::slug($student->name, "_") }}';
                const semester = '{{ \Illuminate\Support\Str::slug($grade->semester ?? "Semester", "_") }}';
                link.download = 'Rapor_TPQ_' + studentName + '_' + semester + '.jpg';
                link.href = imgData;
                link.click();

                btn.innerHTML = originalContent;
                btn.disabled = false;
            }).catch(err => {
                window.scrollTo(originalScrollLeft, originalScrollTop);
                console.error("html2canvas error:", err);
                alert('Gagal mendownload gambar. Silakan gunakan tombol Cetak / Simpan PDF.');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            });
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
        <div class="tpq-modal-dialog">
            <div class="tpq-modal-icon-warning">
                <i class='bx bx-undo'></i>
            </div>
            <h5 class="fw-bold mb-2 text-white" id="unpublishModalTitle">Tarik Publikasi Rapor?</h5>
            
            <div class="p-3 rounded-3 my-3 text-start d-flex align-items-center gap-3" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;background:rgba(245,158,11,0.18);color:#f59e0b;font-size:1.35rem;">
                    <i class='bx bx-lock-alt'></i>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-bold text-truncate text-white" style="font-size:0.95rem;">{{ $student->name }}</div>
                    <div class="text-secondary small font-monospace" style="font-size:0.78rem;">NIS: {{ $student->nis }} &bull; Program: {{ $student->level }}</div>
                </div>
                <span class="badge bg-warning text-dark px-2 py-1 fw-bold" style="font-size:0.75rem;">Ke Status Draft</span>
            </div>

            <p class="text-secondary small mb-4 text-start leading-relaxed" style="font-size:0.85rem;">
                Apakah Anda yakin ingin menarik kembali penerbitan rapor santri ini?
                <span class="d-block mt-2 p-2 rounded-2 text-light" style="background:rgba(239,68,68,0.15);border-left:3px solid #ef4444;">
                    <i class='bx bx-info-circle text-warning me-1'></i>
                    Status rapor akan kembali menjadi <strong>Draft</strong>. Santri dan wali santri <strong>tidak akan dapat melihat atau mendownload rapor</strong> di portal santri sampai diterbitkan kembali oleh admin.
                </span>
            </p>

            <form id="unpublishRaporForm" action="{{ route('tpq.students.publish-rapor', $student) }}" method="POST">
                @csrf
                <div class="d-flex justify-content-center gap-2">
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
</body>
</html>
