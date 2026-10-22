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
            padding: 2.5rem 1rem 4rem;
            display: flex;
            justify-content: center;
        }

        /* The Sheet of Paper (A4 Form Factor) */
        .rapor-sheet {
            background: var(--rapor-paper);
            width: 100%;
            max-width: 820px;
            min-height: 1120px;
            margin: 0 auto;
            padding: 32px 36px 36px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.18), 0 2px 10px rgba(0, 0, 0, 0.08);
            position: relative;
            background-color: #fff;
            color: #111;
        }

        /* Islamic Ornamental Frame Borders */
        .islamic-frame {
            border: 2px solid #2d3748;
            padding: 18px 22px;
            position: relative;
            background: #fff;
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
            font-size: 0.84rem;
            color: #0f172a;
        }

        .rapor-identity-table td {
            padding: 2.5px 4px;
            vertical-align: top;
        }

        .rapor-identity-table td.label-cell {
            font-weight: 700;
            width: 15%;
            white-space: nowrap;
            text-transform: uppercase;
            font-size: 0.8rem;
            color: #1e293b;
        }

        .rapor-identity-table td.colon-cell {
            width: 2%;
            text-align: center;
            font-weight: 700;
        }

        .rapor-identity-table td.val-cell {
            font-weight: 700;
            width: 33%;
            color: #0f172a;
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
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            font-size: 0.84rem;
            color: #0f172a;
        }

        .sig-col {
            width: 42%;
            text-align: center;
        }

        .sig-col .sig-title {
            font-weight: 600;
            margin-bottom: 60px;
        }

        .sig-col .sig-name {
            font-weight: 800;
            display: inline-block;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 2px;
            text-transform: uppercase;
            color: #0f172a;
            letter-spacing: 0.04em;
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

        /* Stamp Badge (Stempel Digital) */
        .rapor-stamp {
            position: absolute;
            right: 48px;
            bottom: 38px;
            width: 95px;
            height: 95px;
            border: 2px dashed rgba(6, 95, 70, 0.45);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(6, 95, 70, 0.7);
            font-size: 0.62rem;
            font-weight: 800;
            text-align: center;
            line-height: 1.15;
            transform: rotate(-12deg);
            pointer-events: none;
            text-transform: uppercase;
            padding: 4px;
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
                    <form action="{{ route('tpq.students.publish-rapor', $student) }}" method="POST" class="d-inline">
                        @csrf
                        @if($grade && $grade->is_published)
                            <button type="submit" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1" onclick="return confirm('Apakah Anda yakin ingin menarik kembali penerbitan rapor ini? Santri tidak akan dapat melihatnya hingga diterbitkan ulang.')">
                                <i class='bx bx-lock-alt'></i> Tarik Publikasi (Draft)
                            </button>
                        @else
                            <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 shadow">
                                <i class='bx bx-broadcast'></i> <strong>Terbitkan Rapor untuk Santri</strong>
                            </button>
                        @endif
                    </form>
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

    @php
        // Helper calculation for values
        $tilawah = $grade->tilawah_membaca ?? ($grade->makharijul_huruf ?? 85);
        $menulis = $grade->menulis ?? 85;
        $hafalan = $grade->hafalan ?? ($grade->hafalan_surat ?? 88);
        $aqidah = $grade->aqidah_akhlak ?? ($grade->adab_akhlak ?? 90);
        $fiqih = $grade->fiqih ?? 85;
        $ski = $grade->ski ?? 85;
        $praktek = $grade->praktek_ibadah ?? 88;
        $subuh = $grade->didikan_subuh ?? 90;

        $totalNilai = $tilawah + $menulis + $hafalan + $aqidah + $fiqih + $ski + $praktek + $subuh;
        $rataRata = round($totalNilai / 8, 1);

        $waliKelas = $grade->wali_kelas ?? 'TRIO NALDO, A.Md.Kom';
        $tanggalTerbit = $grade->published_at 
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
                    <!-- Left Logo: BKSTPQ / Mushalla Al-Muttaqin -->
                    <div class="rapor-logo-box">
                        <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ">
                    </div>

                    <!-- Center Text -->
                    <div class="rapor-header-text">
                        <h1>LAPOR HASIL BELAJAR</h1>
                        <h2>TPQ MUSHALLA AL-MUTTAQIN</h2>
                        <p>Jln. Sisingamangaraja IV No 2 Kel. Simpang Haru Kec. Padang Timur Kota Padang</p>
                    </div>

                    <!-- Right Logo: Stempel Bulat / Logo Al-Muttaqin -->
                    <div class="rapor-logo-box">
                        <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo Al-Muttaqin" style="border-radius:50%;border:2px solid #065f46;">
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
                            <td class="text-center small">{{ $tilawah >= 85 ? 'Sangat Baik' : 'Baik' }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>b. Menulis</td>
                            <td class="text-center fw-bold">{{ $menulis }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($menulis) }}</td>
                            <td class="text-center small">{{ $menulis >= 85 ? 'Sangat Baik' : 'Baik' }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>c. Hafalan</td>
                            <td class="text-center fw-bold">{{ $hafalan }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($hafalan) }}</td>
                            <td class="text-center small">{{ $hafalan >= 85 ? 'Mutqin' : 'Lancar' }}</td>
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
                            <td class="text-center small">{{ $aqidah >= 85 ? 'Terpuji' : 'Baik' }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>b. Fiqih</td>
                            <td class="text-center fw-bold">{{ $fiqih }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($fiqih) }}</td>
                            <td class="text-center small">{{ $fiqih >= 85 ? 'Paham' : 'Cukup Paham' }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>c. SKI (Sejarah Kebudayaan Islam)</td>
                            <td class="text-center fw-bold">{{ $ski }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($ski) }}</td>
                            <td class="text-center small">{{ $ski >= 85 ? 'Sangat Baik' : 'Baik' }}</td>
                        </tr>

                        <!-- 3. Praktek Ibadah -->
                        <tr>
                            <td class="text-center">3.</td>
                            <td class="fw-bold">Praktek Ibadah</td>
                            <td class="text-center fw-bold">{{ $praktek }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($praktek) }}</td>
                            <td class="text-center small">{{ $praktek >= 85 ? 'Tertib & Benar' : 'Baik' }}</td>
                        </tr>

                        <!-- 4. Didikan Subuh -->
                        <tr>
                            <td class="text-center">4.</td>
                            <td class="fw-bold">Didikan Subuh</td>
                            <td class="text-center fw-bold">{{ $subuh }}</td>
                            <td class="text-center">{{ \App\Models\Grade::terbilangDigit($subuh) }}</td>
                            <td class="text-center small">{{ $subuh >= 85 ? 'Rajin Berjamaah' : 'Aktif' }}</td>
                        </tr>

                        <!-- Baris Jumlah & Rata-rata -->
                        <tr class="summary-row">
                            <td colspan="2" class="text-center fw-bold">Jumlah</td>
                            <td class="text-center fw-bold">{{ $totalNilai }}</td>
                            <td class="text-center fw-bold">{{ \App\Models\Grade::terbilangDigit($totalNilai) }}</td>
                            <td class="text-center small fw-bold">Skala 800</td>
                        </tr>
                        <tr class="summary-row">
                            <td colspan="2" class="text-center fw-bold">Rata-rata</td>
                            <td class="text-center fw-bold">{{ $rataRata }}</td>
                            <td class="text-center fw-bold">{{ \App\Models\Grade::terbilangDigit($rataRata) }}</td>
                            <td class="text-center small fw-bold">{{ $rataRata >= 90 ? 'Mumtaz (A)' : ($rataRata >= 80 ? 'Jayyid Jiddan (B)' : 'Jayyid (C)') }}</td>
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
                            <td class="text-center fw-bold">{{ $attendance->hadir ?? 20 }} Hari</td>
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
                            <td class="text-center fw-bold">{{ $grade->kelakuan ?? 'B' }}</td>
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

                <!-- 5. Tanda Tangan & Pengesahan -->
                <div class="rapor-signatures">
                    <!-- Sisi Kiri: Orang Tua / Wali -->
                    <div class="sig-col">
                        <div class="sig-title">
                            Mengetahui :<br>
                            Orang Tua / Wali
                        </div>
                        <div class="sig-name">
                            (&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
                        </div>
                    </div>

                    <!-- Sisi Kanan: Wali Kelas -->
                    <div class="sig-col position-relative">
                        <div class="sig-title">
                            Padang, {{ $tanggalTerbit }}<br>
                            Wali Kelas
                        </div>
                        <div class="sig-name">
                            {{ $waliKelas }}
                        </div>
                    </div>
                </div>

                <!-- Stempel Digital Simbolik TPQ -->
                <div class="rapor-stamp">
                    <span>TPQ AL-MUTTAQIN</span>
                    <i class='bx bx-check-circle' style="font-size:1.1rem;margin:1px 0;"></i>
                    <span>TERVERIFIKASI</span>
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

            // Configure html2canvas for sharp 300DPI-like rendering
            html2canvas(element, {
                scale: 2.2, // High resolution
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false,
                scrollX: 0,
                scrollY: 0
            }).then(canvas => {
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
                alert('Gagal mendownload gambar. Silakan gunakan tombol Cetak / Simpan PDF.');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>
