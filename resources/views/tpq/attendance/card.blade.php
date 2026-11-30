<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kartu Santri & QR Kehadiran' }} • TPQ Mushalla Al-Muttaqin</title>
    <link rel="icon" href="{{ asset('assets/images/favicon-32x32.png') }}" type="image/png">

    <!-- Google Fonts & Boxicons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- html2canvas for JPG download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        :root {
            --tpq-green-dark: #064e3b;
            --tpq-green-mid: #065f46;
            --tpq-green-light: #10b981;
            --tpq-gold: #d97706;
            --tpq-gold-light: #fbbf24;
            --card-width: 480px;
            --card-height: 295px;
        }

        .icon-qr {
            display: inline-block;
            width: 1.15em;
            height: 1.15em;
            vertical-align: -0.15em;
            background-color: currentColor;
            -webkit-mask: url("/assets/images/qr_icon.svg") no-repeat center / contain;
            mask: url("/assets/images/qr_icon.svg") no-repeat center / contain;
        }

        body {
            background-color: #0f172a;
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* Top Toolbar */
        .kts-toolbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.85rem 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .cards-wrapper {
            padding: 2.5rem 1.5rem 4rem;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            align-items: center;
        }

        /* The ID Card Container */
        .kts-card {
            width: var(--card-width);
            height: var(--card-height);
            border-radius: 18px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 55%, #e2e8f0 100%);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            color: #0f172a;
            user-select: none;
            page-break-inside: avoid;
        }

        /* Islamic Geometric Accent Header */
        .kts-header {
            background: linear-gradient(135deg, var(--tpq-green-dark) 0%, var(--tpq-green-mid) 100%);
            color: #ffffff;
            padding: 10px 16px 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            border-bottom: 3px solid var(--tpq-gold);
        }

        .kts-header::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 90px;
            background: radial-gradient(circle at 100% 50%, rgba(217, 119, 6, 0.35), transparent 70%);
            pointer-events: none;
        }

        .kts-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            padding: 2px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kts-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .kts-header-titles {
            flex-grow: 1;
            line-height: 1.15;
        }

        .kts-header-titles h5 {
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            margin: 0;
            color: #ffffff;
            text-transform: uppercase;
        }

        .kts-header-titles p {
            font-size: 0.65rem;
            margin: 2px 0 0;
            color: var(--tpq-gold-light);
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .kts-badge-chip {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            font-size: 0.58rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Card Body Layout */
        .kts-body {
            flex-grow: 1;
            padding: 12px 16px 8px;
            display: flex;
            gap: 14px;
            position: relative;
            background: #ffffff;
        }

        /* Background Watermark */
        .kts-watermark {
            position: absolute;
            left: 45%;
            top: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            font-family: 'Cinzel', serif;
            font-size: 3.2rem;
            font-weight: 900;
            color: rgba(6, 95, 70, 0.04);
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
        }

        /* Left Side: Photo & Status */
        .kts-photo-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 95px;
            flex-shrink: 0;
        }

        .kts-photo-frame {
            width: 86px;
            height: 104px;
            border-radius: 10px;
            overflow: hidden;
            border: 2.5px solid var(--tpq-green-dark);
            box-shadow: 0 4px 10px rgba(6, 78, 59, 0.2);
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kts-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kts-photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 2.4rem;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        }

        .kts-status-pill {
            margin-top: 6px;
            font-size: 0.60rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Center Column: Student Details */
        .kts-details-col {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.35;
        }

        .kts-student-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--tpq-green-dark);
            margin: 0 0 4px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .kts-meta-table {
            width: 100%;
            font-size: 0.72rem;
            border-collapse: collapse;
        }

        .kts-meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .kts-meta-label {
            color: #64748b;
            font-weight: 600;
            width: 72px;
        }

        .kts-meta-colon {
            width: 10px;
            color: #94a3b8;
            text-align: center;
        }

        .kts-meta-val {
            color: #0f172a;
            font-weight: 700;
        }

        .kts-nis-badge {
            font-family: 'JetBrains Mono', monospace;
            background: rgba(6, 95, 70, 0.08);
            color: var(--tpq-green-dark);
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        /* Right Column: QR Code Box */
        .kts-qr-col {
            width: 110px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-left: 1px dashed #cbd5e1;
            padding-left: 12px;
        }

        .kts-qr-box {
            width: 95px;
            height: 95px;
            background: #ffffff;
            border: 2px solid #0f172a;
            border-radius: 10px;
            padding: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kts-qr-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .kts-qr-caption {
            font-size: 0.55rem;
            font-weight: 800;
            color: var(--tpq-green-dark);
            margin-top: 5px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            line-height: 1.15;
        }

        .kts-qr-subtext {
            font-size: 0.46rem;
            color: #64748b;
            line-height: 1.1;
            margin-top: 1px;
        }

        /* Footer */
        .kts-footer {
            background: #f1f5f9;
            border-top: 1px solid #e2e8f0;
            padding: 5px 16px;
            font-size: 0.58rem;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .kts-footer-address {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 320px;
        }

        .kts-footer-slogan {
            font-weight: 700;
            color: var(--tpq-green-mid);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Print Media Styles */
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .kts-toolbar {
                display: none !important;
            }
            .cards-wrapper {
                padding: 0 !important;
                gap: 15mm !important;
                justify-content: flex-start !important;
            }
            .kts-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                page-break-inside: avoid !important;
                margin-bottom: 8mm !important;
            }
        }
    </style>
</head>
<body>

    <!-- Top Action Toolbar -->
    <header class="kts-toolbar no-print">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
            <!-- Left: Info & Back -->
            <div class="d-flex align-items-center gap-2">
                @if(!empty($isSantri))
                    <a href="{{ route('santri.portal') }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1">
                        <i class='bx bx-arrow-back'></i> Kembali ke Portal Santri
                    </a>
                @elseif(!empty($single))
                    <a href="{{ route('tpq.students.show', $students->first()) }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1">
                        <i class='bx bx-arrow-back'></i> Kembali ke Detail Santri
                    </a>
                @else
                    <a href="{{ route('tpq.students') }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1">
                        <i class='bx bx-arrow-back'></i> Kembali ke Data Santri
                    </a>
                @endif

                <span class="badge bg-emerald-subtle text-emerald border border-emerald-subtle px-3 py-2 d-inline-flex align-items-center gap-1">
                    <i class='bx bx-id-card fs-6'></i> <strong>KARTU SANTRI & QR KEHADIRAN ({{ $students->count() }} SANTRI)</strong>
                </span>
            </div>

            <!-- Right: Actions -->
            <div class="d-flex align-items-center gap-2">
                @if(empty($isSantri))
                    <a href="{{ route('tpq.attendance.scanner') }}" class="btn btn-sm btn-outline-info d-inline-flex align-items-center gap-1">
                        <i class='icon-qr fs-5'></i> <strong>Buka Scanner QR</strong>
                    </a>
                @endif

                <!-- Print Button -->
                <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow" onclick="window.print()">
                    <i class='bx bx-printer fs-5'></i> <strong>Cetak Kartu (Print / PDF)</strong>
                </button>

                <!-- Download as JPG Button (for single card) -->
                @if(!empty($single))
                    <button type="button" id="btnDownloadCardJpg" class="btn btn-sm btn-warning text-dark fw-bold d-inline-flex align-items-center gap-1 shadow" onclick="downloadCardJpg()">
                        <i class='bx bx-image fs-5'></i> <strong>Download Gambar (JPG)</strong>
                    </button>
                @endif
            </div>
        </div>
    </header>

    <!-- Cards Container -->
    <main class="cards-wrapper">
        @foreach($students as $student)
            <div class="kts-card" id="card-{{ $student->id }}">
                <!-- Header Card -->
                <div class="kts-header">
                    <div class="kts-logo">
                        <img src="{{ asset('assets/images/logobkstpq.png') }}" alt="Logo BKS TPQ" style="border-radius:0;">
                    </div>
                    <div class="kts-header-titles">
                        <h5>TPQ MUSHALLA AL-MUTTAQIN</h5>
                        <p>Kartu Tanda Santri & Presensi QR</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="kts-badge-chip">
                            {{ $student->level }}
                        </div>
                        <img src="{{ asset('assets/images/logo_almuttaqin.png') }}" alt="Logo Al-Muttaqin" style="width:36px;height:36px;object-fit:contain;border-radius:50%;">
                    </div>
                </div>

                <!-- Body Card -->
                <div class="kts-body">
                    <!-- Watermark -->
                    <div class="kts-watermark">AL-MUTTAQIN</div>

                    <!-- Left: Photo Frame -->
                    <div class="kts-photo-col">
                        <div class="kts-photo-frame">
                            @if($student->photo)
                                <img src="{{ $student->photo_url }}" alt="Foto {{ $student->name }}">
                            @else
                                <div class="kts-photo-placeholder">
                                    <i class='bx bx-user'></i>
                                </div>
                            @endif
                        </div>
                        <span class="kts-status-pill {{ $student->status === 'Aktif' ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                            {{ $student->status }}
                        </span>
                    </div>

                    <!-- Center: Details -->
                    <div class="kts-details-col">
                        <h4 class="kts-student-name">{{ $student->name }}</h4>
                        <table class="kts-meta-table">
                            <tr>
                                <td class="kts-meta-label">NIS</td>
                                <td class="kts-meta-colon">:</td>
                                <td class="kts-meta-val"><span class="kts-nis-badge">{{ $student->nis }}</span></td>
                            </tr>
                            <tr>
                                <td class="kts-meta-label">Program</td>
                                <td class="kts-meta-colon">:</td>
                                <td class="kts-meta-val">{{ $student->level }} {{ $student->class ? '• ' . $student->class : '' }}</td>
                            </tr>
                            <tr>
                                <td class="kts-meta-label">Wali</td>
                                <td class="kts-meta-colon">:</td>
                                <td class="kts-meta-val">{{ $student->guardian_name ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="kts-meta-label">Bergabung</td>
                                <td class="kts-meta-colon">:</td>
                                <td class="kts-meta-val">{{ $student->join_date ? $student->join_date->translatedFormat('d F Y') : '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Right: QR Code Box -->
                    <div class="kts-qr-col">
                        <div class="kts-qr-box">
                            <img src="{{ $student->qr_code_data_uri }}" alt="QR Code {{ $student->name }}">
                        </div>
                        <div class="kts-qr-caption">
                            <i class='icon-qr'></i> SCAN ABSEN
                        </div>
                        <div class="kts-qr-subtext">
                            Tunjukkan ke Ustadz
                        </div>
                    </div>
                </div>

                <!-- Footer Card -->
                <div class="kts-footer">
                    <span class="kts-footer-address">
                        <i class='bx bx-map-pin me-1 text-emerald'></i> Jl. Sisingamangaraja IV No 2 Kel. Simpang Haru, Padang Timur
                    </span>
                    <span class="kts-footer-slogan">
                        BERAKHLAK & BERPRESTASI
                    </span>
                </div>
            </div>
        @endforeach
    </main>

    <!-- Script for JPG Download -->
    @if(!empty($single))
        <script>
            function downloadCardJpg() {
                const btn = document.getElementById('btnDownloadCardJpg');
                const orig = btn.innerHTML;
                btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memproses JPG...";
                btn.disabled = true;

                const card = document.getElementById('card-{{ $students->first()->id }}');

                html2canvas(card, {
                    scale: 3, // Ultra-sharp 300DPI
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    logging: false
                }).then(canvas => {
                    const imgData = canvas.toDataURL('image/jpeg', 0.98);
                    const link = document.createElement('a');
                    const studentName = '{{ \Illuminate\Support\Str::slug($students->first()->name, "_") }}';
                    link.download = 'Kartu_Santri_QR_' + studentName + '.jpg';
                    link.href = imgData;
                    link.click();
                    btn.innerHTML = orig;
                    btn.disabled = false;
                }).catch(err => {
                    alert('Gagal mendownload gambar kartu santri: ' + err.message);
                    btn.innerHTML = orig;
                    btn.disabled = false;
                });
            }
        </script>
    @endif

</body>
</html>
