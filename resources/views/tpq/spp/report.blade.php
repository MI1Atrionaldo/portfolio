<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kas SPP {{ $monthName }} {{ $selectedYear }} • TPQ Mushalla Al-Muttaqin</title>
    
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            padding: 30px 15px;
            font-size: 13px;
            line-height: 1.4;
        }
        .report-sheet {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        .header-letterhead {
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 3px double #0f172a;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .header-logo {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
        }
        .header-text {
            flex-grow: 1;
            text-align: center;
        }
        .header-text h2 {
            font-size: 1.25rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #064e3b;
        }
        .header-text h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .header-text p {
            font-size: 0.8rem;
            color: #475569;
        }
        .report-title {
            text-align: center;
            margin-bottom: 24px;
        }
        .report-title h4 {
            font-size: 1.15rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .report-title p {
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }
        .stat-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            text-align: center;
        }
        .stat-box .label {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 600;
        }
        .stat-box .val {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 2px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 0.82rem;
        }
        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
        }
        .report-table th {
            background: #f1f5f9;
            font-weight: 700;
            text-align: left;
        }
        .badge-lunas {
            color: #065f46;
            font-weight: 700;
        }
        .badge-belum {
            color: #dc2626;
            font-weight: 700;
        }
        .signature-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding: 0 30px;
        }
        .sign-col {
            text-align: center;
            min-width: 200px;
        }
        .actions-bar {
            max-width: 900px;
            margin: 20px auto 0;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-print { background: #065f46; color: #fff; }
        .btn-back { background: #e2e8f0; color: #1e293b; }
        @media print {
            body { background: #fff; padding: 0; }
            .report-sheet { border: none; box-shadow: none; max-width: 100%; padding: 20px 0; }
            .actions-bar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="report-sheet">
        <!-- Letterhead -->
        <div class="header-letterhead">
            <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ" class="header-logo">
            <div class="header-text">
                <h2>TAMAN PENDIDIKAN AL-QUR'AN (TPQ) MUSHALLA AL-MUTTAQIN</h2>
                <h3>LAPORAN KAS & REKAPITULASI IURAN SYAHRIAH (SPP) SANTRI</h3>
                <p>Alamat: Mushalla Al-Muttaqin • Tarif Iuran: Rp 15.000,- / Santri / Bulan</p>
            </div>
        </div>

        <!-- Title -->
        <div class="report-title">
            <h4>REKAP PEMBAYARAN BULAN {{ strtoupper($monthName) }} {{ $selectedYear }}</h4>
            <p>Program: {{ $selectedLevel ?: 'Semua Program (TPA, Tahsin, Tahfidz)' }}</p>
        </div>

        <!-- Summary Stats -->
        <div class="stats-summary">
            <div class="stat-box">
                <div class="label">Total Santri Aktif</div>
                <div class="val">{{ $students->count() }} Santri</div>
            </div>
            <div class="stat-box">
                <div class="label">Sudah Lunas</div>
                <div class="val" style="color:#059669;">{{ $totalPaid }} Santri</div>
            </div>
            <div class="stat-box">
                <div class="label">Belum Lunas</div>
                <div class="val" style="color:#dc2626;">{{ $students->count() - $totalPaid }} Santri</div>
            </div>
            <div class="stat-box">
                <div class="label">Total Kas Terkumpul</div>
                <div class="val" style="color:#065f46;">Rp {{ number_format($totalCollected, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Table Data -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width:35px;text-align:center;">No</th>
                    <th>NIS</th>
                    <th>Nama Santri</th>
                    <th>Program & Kelas</th>
                    <th>Wali Santri</th>
                    <th style="text-align:center;">Status</th>
                    <th>Tgl Bayar</th>
                    <th>No. Kuitansi</th>
                    <th style="text-align:right;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $idx => $s)
                    @php
                        $pmt = $payments->get($s->id);
                        $isLunas = $pmt && $pmt->isPaid();
                    @endphp
                    <tr>
                        <td style="text-align:center;">{{ $idx + 1 }}</td>
                        <td style="font-family:monospace;">{{ $s->nis }}</td>
                        <td><strong>{{ $s->name }}</strong></td>
                        <td>{{ $s->level }} - {{ $s->class ?? 'Kelas 1' }}</td>
                        <td>{{ $s->guardian_name ?? '-' }}</td>
                        <td style="text-align:center;">
                            @if($isLunas)
                                <span class="badge-lunas">LUNAS</span>
                            @else
                                <span class="badge-belum">BELUM</span>
                            @endif
                        </td>
                        <td>{{ $isLunas && $pmt->payment_date ? $pmt->payment_date->format('d/m/Y') : '-' }}</td>
                        <td style="font-family:monospace;font-size:0.75rem;">{{ $isLunas ? $pmt->invoice_number : '-' }}</td>
                        <td style="text-align:right;font-weight:600;">
                            @if($isLunas)
                                Rp {{ number_format($pmt->amount, 0, ',', '.') }}
                            @else
                                <span style="color:#94a3b8;">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:#f8fafc;font-weight:bold;">
                    <td colspan="8" style="text-align:right;padding-right:15px;">TOTAL DANA MASUK (KAS TPQ):</td>
                    <td style="text-align:right;color:#065f46;font-size:0.95rem;">
                        Rp {{ number_format($totalCollected, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Signatures -->
        <div class="signature-grid">
            <div class="sign-col">
                <p>Mengetahui,</p>
                <p style="font-weight:600;margin-bottom:60px;">Kepala / Ketua TPQ</p>
                <p style="text-decoration:underline;font-weight:bold;">( ........................................ )</p>
            </div>
            <div class="sign-col">
                <p>Padang, {{ now('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
                <p style="font-weight:600;margin-bottom:60px;">Bendahara / Petugas Kas</p>
                <p style="text-decoration:underline;font-weight:bold;">( {{ Auth::user()->name ?? 'Admin TPQ' }} )</p>
            </div>
        </div>
    </div>

    <div class="actions-bar">
        <a href="{{ route('tpq.spp.index') }}" class="btn btn-back">
            <i class='bx bx-arrow-back'></i> Kembali ke Kas SPP
        </a>
        <button type="button" onclick="window.print()" class="btn btn-print">
            <i class='bx bx-printer'></i> Cetak Laporan (PDF / Print)
        </button>
    </div>

</body>
</html>
