<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi SPP {{ $payment->invoice_number }} • TPQ Mushalla Al-Muttaqin</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary: #065f46;
            --primary-dark: #064e3b;
            --gold: #b45309;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-dark);
            padding: 30px 15px;
            font-size: 14px;
            line-height: 1.5;
        }

        .receipt-wrapper {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            position: relative;
        }

        .receipt-header {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: #ffffff;
            padding: 24px 32px;
            position: relative;
        }

        .receipt-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .receipt-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .receipt-logo {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .receipt-title-box h1 {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .receipt-title-box p {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .receipt-badge-status {
            background: #ffffff;
            color: #065f46;
            font-weight: 800;
            font-size: 0.85rem;
            padding: 6px 16px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .receipt-body {
            padding: 32px;
        }

        .receipt-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .meta-item label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 2px;
        }

        .meta-item span {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-dark);
            font-family: monospace;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .receipt-table td {
            padding: 12px 14px;
            border-bottom: 1px dashed #e2e8f0;
            vertical-align: top;
        }

        .receipt-table td.col-label {
            width: 220px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .receipt-table td.col-colon {
            width: 20px;
            color: var(--text-muted);
            text-align: center;
        }

        .receipt-table td.col-value {
            color: var(--text-dark);
            font-weight: 600;
        }

        .amount-box {
            background: #ecfdf5;
            border: 2px dashed #059669;
            border-radius: 12px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .amount-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #065f46;
        }

        .amount-terbilang {
            font-style: italic;
            color: #047857;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .amount-number {
            font-size: 1.85rem;
            font-weight: 800;
            color: #065f46;
            letter-spacing: -0.5px;
        }

        .receipt-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .receipt-note {
            max-width: 380px;
            font-size: 0.78rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .signature-box {
            text-align: center;
            min-width: 200px;
        }

        .signature-city-date {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .signature-space {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .stamp-mark {
            width: 75px;
            height: 75px;
            border: 2px dashed rgba(6, 95, 70, 0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #065f46;
            font-size: 0.65rem;
            font-weight: 800;
            text-align: center;
            transform: rotate(-12deg);
            opacity: 0.8;
            position: absolute;
        }

        .signature-name {
            font-weight: 700;
            color: var(--text-dark);
            text-decoration: underline;
            font-size: 0.92rem;
        }

        .signature-role {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .actions-bar {
            max-width: 780px;
            margin: 20px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-print {
            background: #065f46;
            color: #ffffff;
        }

        .btn-print:hover {
            background: #047857;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-back:hover {
            background: #cbd5e1;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .receipt-wrapper {
                border: none;
                box-shadow: none;
                max-width: 100%;
            }

            .actions-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="receipt-wrapper">
        <!-- Header -->
        <div class="receipt-header">
            <div class="receipt-header-top">
                <div class="receipt-brand">
                    <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ" class="receipt-logo">
                    <div class="receipt-title-box">
                        <h1>TPQ Mushalla Al-Muttaqin</h1>
                        <p>Kuitansi Bukti Pembayaran Resmi Iuran Syahriah / SPP Santri</p>
                    </div>
                </div>
                <div class="receipt-badge-status">
                    <i class='bx bx-check-circle'></i> LUNAS
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="receipt-body">
            <!-- Metadata Cards -->
            <div class="receipt-meta-grid">
                <div class="meta-item">
                    <label>No. Kuitansi</label>
                    <span style="color:#065f46;">{{ $payment->invoice_number }}</span>
                </div>
                <div class="meta-item">
                    <label>Tanggal Bayar</label>
                    <span>{{ $payment->payment_date ? $payment->payment_date->translatedFormat('d F Y') : '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>Metode Pembayaran</label>
                    <span>{{ $payment->payment_method }}</span>
                </div>
            </div>

            <!-- Details Table -->
            <table class="receipt-table">
                <tr>
                    <td class="col-label">Telah Diterima Dari</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">
                        <strong>{{ $student->guardian_name ?: 'Orang Tua / Wali Santri' }}</strong>
                        <div style="font-size:0.85rem;font-weight:normal;color:#64748b;margin-top:2px;">
                            Wali dari ananda <strong style="color:#065f46;">{{ $student->name }}</strong>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="col-label">Nomor Induk Santri (NIS)</td>
                    <td class="col-colon">:</td>
                    <td class="col-value font-monospace">{{ $student->nis }}</td>
                </tr>
                <tr>
                    <td class="col-label">Program & Kelas</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">
                        {{ $student->level }} ({{ $student->class ?? 'Kelas 1' }})
                    </td>
                </tr>
                <tr>
                    <td class="col-label">Guna Membayar</td>
                    <td class="col-colon">:</td>
                    <td class="col-value" style="color:#065f46;font-size:1.02rem;">
                        <strong>Iuran SPP / Syahriah Bulan {{ $payment->period_label }}</strong>
                    </td>
                </tr>
                @if($payment->notes)
                <tr>
                    <td class="col-label">Keterangan Tambahan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value" style="font-weight:normal;color:#475569;">
                        {{ $payment->notes }}
                    </td>
                </tr>
                @endif
            </table>

            <!-- Amount Box -->
            <div class="amount-box">
                <div>
                    <div class="amount-label">Jumlah Pembayaran</div>
                    <div class="amount-terbilang">"{{ $terbilang }}"</div>
                </div>
                <div class="amount-number">
                    {{ $payment->formatted_amount }},-
                </div>
            </div>

            <!-- Footer & Signatures -->
            <div class="receipt-footer">
                <div class="receipt-note">
                    <strong>Catatan:</strong>
                    <p>Kuitansi ini merupakan bukti pembayaran sah yang dikeluarkan oleh Sistem Informasi Manajemen TPQ Mushalla Al-Muttaqin (SIMTAQ). Simpan kuitansi ini sebagai bukti pelunasan.</p>
                </div>

                <div class="signature-box">
                    <div class="signature-city-date">
                        Padang, {{ $payment->payment_date ? $payment->payment_date->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                    </div>
                    <div class="signature-space">
                        <div class="stamp-mark">
                            TPQ AL-MUTTAQIN<br>LUNAS
                        </div>
                    </div>
                    <div class="signature-name">{{ $payment->receiver_name ?? 'Pengurus TPQ' }}</div>
                    <div class="signature-role">Bendahara / Pengurus TPQ</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Control Bar -->
    <div class="actions-bar">
        <a href="{{ url()->previous() ?: route('tpq.spp.index') }}" class="btn btn-back">
            <i class='bx bx-arrow-back'></i> Kembali
        </a>
        <button type="button" onclick="window.print()" class="btn btn-print">
            <i class='bx bx-printer'></i> Cetak / Simpan PDF Kuitansi
        </button>
    </div>

</body>
</html>
