<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Buku Kas Operasional {{ $periodLabel }} • TPQ Mushalla Al-Muttaqin</title>
    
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
            max-width: 1020px;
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
            width: 72px;
            height: 72px;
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
            font-size: 0.82rem;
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
            color: #0f172a;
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
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 3px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 0.82rem;
        }
        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 10px;
        }
        .report-table th {
            background: #f1f5f9;
            font-weight: 700;
            text-align: left;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-type {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        .badge-in {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .badge-out {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .amount-in {
            color: #059669;
            font-weight: 600;
        }
        .amount-out {
            color: #dc2626;
            font-weight: 600;
        }
        .amount-balance {
            color: #0f172a;
            font-weight: 700;
        }
        .signature-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding: 0 40px;
        }
        .sign-col {
            text-align: center;
            min-width: 200px;
        }
        .actions-bar {
            max-width: 1020px;
            margin: 20px auto 0;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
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
                <h3>LAPORAN ARUS KAS & BUKU KAS OPERASIONAL UMUM</h3>
                <p>Mushalla Al-Muttaqin • Pencatatan Pemasukan, Pengeluaran & Saldo Kas Riil</p>
            </div>
        </div>

        <!-- Title -->
        <div class="report-title">
            <h4>BUKU KAS UMUM PERIODE {{ strtoupper($periodLabel) }}</h4>
            <p>Dicetak pada: {{ now('Asia/Jakarta')->translatedFormat('l, d F Y - H:i') }} WIB</p>
        </div>

        <!-- Summary Stats -->
        <div class="stats-summary">
            <div class="stat-box">
                <div class="label">Saldo Awal Periode</div>
                <div class="val" style="color:#2563eb;">Rp {{ number_format($startingBalance, 0, ',', '.') }}</div>
            </div>
            <div class="stat-box">
                <div class="label">Total Kas Masuk</div>
                <div class="val" style="color:#059669;">+ Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </div>
            <div class="stat-box">
                <div class="label">Total Kas Keluar</div>
                <div class="val" style="color:#dc2626;">- Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </div>
            <div class="stat-box">
                <div class="label">Saldo Kas Akhir</div>
                <div class="val" style="color:{{ $endingBalance >= 0 ? '#065f46' : '#dc2626' }};">
                    Rp {{ number_format($endingBalance, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Ledger Table Data -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width:35px;text-align:center;">No</th>
                    <th style="width:75px;">Tanggal</th>
                    <th style="width:105px;">No. Bukti</th>
                    <th>Uraian / Keterangan Transaksi</th>
                    <th style="width:110px;">Kategori</th>
                    <th style="width:100px;">PIC / Petugas</th>
                    <th style="width:100px;text-align:right;">Masuk (Debit)</th>
                    <th style="width:100px;text-align:right;">Keluar (Kredit)</th>
                    <th style="width:110px;text-align:right;">Saldo Kas</th>
                </tr>
            </thead>
            <tbody>
                <!-- Saldo Awal Row -->
                <tr style="background:#f8fafc;font-weight:600;">
                    <td style="text-align:center;">-</td>
                    <td>-</td>
                    <td style="font-family:monospace;font-size:0.75rem;">SALDO-AWAL</td>
                    <td colspan="3"><strong>Saldo Kas Sebelum Periode Ini</strong></td>
                    <td style="text-align:right;">-</td>
                    <td style="text-align:right;">-</td>
                    <td style="text-align:right;" class="amount-balance">
                        Rp {{ number_format($startingBalance, 0, ',', '.') }}
                    </td>
                </tr>

                @php
                    $runningBalance = $startingBalance;
                @endphp

                @if(isset($periodSpp) && $periodSpp > 0)
                    @php
                        $runningBalance += $periodSpp;
                    @endphp
                    <tr style="background:#f0fdf4;">
                        <td style="text-align:center;">#</td>
                        <td>-</td>
                        <td style="font-family:monospace;font-size:0.75rem;">KAS-SPP-SANTRI</td>
                        <td colspan="2">
                            <strong>Penerimaan Kas Iuran SPP Santri Periode {{ $periodLabel }}</strong>
                            <div style="font-size:0.75rem;color:#059669;">Rekapitulasi iuran syahriah santri (Rp 15.000/anak) yang telah lunas</div>
                        </td>
                        <td>Petugas Kas</td>
                        <td style="text-align:right;" class="amount-in">
                            Rp {{ number_format($periodSpp, 0, ',', '.') }}
                        </td>
                        <td style="text-align:right;">
                            <span style="color:#cbd5e1;">-</span>
                        </td>
                        <td style="text-align:right;" class="amount-balance">
                            Rp {{ number_format($runningBalance, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

                @forelse($transactions as $idx => $t)
                    @php
                        if ($t->type === \App\Models\CashTransaction::TYPE_IN) {
                            $runningBalance += $t->amount;
                        } else {
                            $runningBalance -= $t->amount;
                        }
                    @endphp
                    <tr>
                        <td style="text-align:center;">{{ $idx + 1 }}</td>
                        <td>{{ $t->transaction_date ? $t->transaction_date->format('d/m/Y') : '-' }}</td>
                        <td style="font-family:monospace;font-size:0.75rem;">{{ $t->transaction_code }}</td>
                        <td>
                            <strong>{{ $t->description }}</strong>
                            @if($t->notes)
                                <div style="font-size:0.75rem;color:#64748b;">Catatan: {{ $t->notes }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge-type {{ $t->type === 'masuk' ? 'badge-in' : 'badge-out' }}">
                                {{ $t->category }}
                            </span>
                        </td>
                        <td>{{ $t->pic_name ?: ($t->recorded_by ?: '-') }}</td>
                        <td style="text-align:right;" class="amount-in">
                            @if($t->type === 'masuk')
                                Rp {{ number_format($t->amount, 0, ',', '.') }}
                            @else
                                <span style="color:#cbd5e1;">-</span>
                            @endif
                        </td>
                        <td style="text-align:right;" class="amount-out">
                            @if($t->type === 'keluar')
                                Rp {{ number_format($t->amount, 0, ',', '.') }}
                            @else
                                <span style="color:#cbd5e1;">-</span>
                            @endif
                        </td>
                        <td style="text-align:right;" class="amount-balance">
                            Rp {{ number_format($runningBalance, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:20px;color:#64748b;">
                            Tidak ada transaksi kas tercatat pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:#f1f5f9;font-weight:bold;">
                    <td colspan="6" style="text-align:right;padding-right:15px;text-transform:uppercase;">
                        JUMLAH PERGERAKAN KAS PERIODE INI:
                    </td>
                    <td style="text-align:right;color:#059669;font-size:0.9rem;">
                        + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;color:#dc2626;font-size:0.9rem;">
                        - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;color:#065f46;font-size:0.95rem;">
                        Rp {{ number_format($endingBalance, 0, ',', '.') }}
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
                <p style="text-decoration:underline;font-weight:bold;">( {{ Auth::user()->name ?? 'Admin Kas TPQ' }} )</p>
            </div>
        </div>
    </div>

    <!-- Action Bar (Hidden on print) -->
    <div class="actions-bar">
        <a href="{{ route('tpq.cash.index') }}" class="btn btn-back">
            <i class='bx bx-arrow-back'></i> Kembali ke Buku Kas
        </a>
        <button type="button" onclick="window.print()" class="btn btn-print">
            <i class='bx bx-printer'></i> Cetak Laporan Kas (PDF / Print)
        </button>
    </div>

</body>
</html>
