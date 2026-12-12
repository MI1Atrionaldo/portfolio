@extends('layouts.tpq')

@section('title', 'Pesanan Modul & Bank Soal PDF')

@section('content')
<!-- Header Page Title & Action -->
<div class="mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
    <div>
        <a href="{{ route('tpq.materials.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 hover-white">
            <i class='bx bx-arrow-back'></i> Kembali ke Materi Pembelajaran
        </a>
        <h4 class="text-white fw-bold mb-1 d-flex align-items-center gap-2">
            <i class='bx bxs-shopping-bag' style="color:#fbbf24;"></i> Pesanan Modul, Buku & Bank Soal PDF
        </h4>
        <p class="text-secondary small mb-0">Verifikasi pembayaran pesanan digital dari pengunjung umum dan kirimkan tautan unduh file PDF.</p>
    </div>

    <div class="tpq-header-actions">
        <a href="{{ route('modul.index') }}" target="_blank" class="btn btn-tpq-outline">
            <i class='bx bx-store-alt fs-5'></i> <span>Buka Katalog Publik</span>
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Total Pesanan</span>
                    <div class="stat-value text-white">{{ $stats['total_orders'] }}</div>
                    <small class="text-secondary">Seluruh Riwayat Order</small>
                </div>
                <div class="stat-icon-wrapper icon-purple">
                    <i class='bx bx-receipt'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Menunggu Verifikasi</span>
                    <div class="stat-value text-warning">{{ $stats['pending_orders'] }}</div>
                    <small class="text-secondary">Perlu Dicek Admin</small>
                </div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class='bx bx-time-five'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Pesanan Lunas</span>
                    <div class="stat-value text-emerald">{{ $stats['paid_orders'] }}</div>
                    <small class="text-secondary">Akses File Aktif</small>
                </div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class='bx bx-check-circle'></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="stat-widget">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="stat-label">Pendapatan Modul</span>
                    <div class="stat-value text-info" style="font-size:1.35rem;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                    <small class="text-secondary">Infaq / Kas Masuk</small>
                </div>
                <div class="stat-icon-wrapper icon-blue">
                    <i class='bx bx-wallet'></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="tpq-card p-3 mb-4">
    <form action="{{ route('tpq.materials.orders') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                    <i class='bx bx-search'></i>
                </span>
                <input type="text" name="search" class="form-control tpq-form-control form-control-sm" placeholder="Cari kode pesanan, nama pembeli, no WA..." value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-6 col-md-3">
            <select name="status" class="form-select tpq-form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Disetujui)</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="col-6 col-md-4 text-md-end">
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('tpq.materials.orders') }}" class="btn btn-sm btn-tpq-outline">
                    <i class='bx bx-reset'></i> Reset Filter
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="tpq-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead>
                <tr style="border-bottom:1px solid var(--tpq-border);">
                    <th class="ps-4">Kode & Tanggal</th>
                    <th>Modul / Buku Dipesan</th>
                    <th>Data Pembeli</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Bukti Transfer</th>
                    <th class="text-end pe-4">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $order->buyer_phone);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }
                        $downloadUrl = route('modul.download.token', ['token' => $order->access_token]);
                        $waMessage = urlencode("Assalamu'alaikum wr. wb. Bapak/Ibu {$order->buyer_name},\n\nTerima kasih telah memesan modul digital *{$order->material?->title}* dari TPQ Mushalla Al-Muttaqin.\n\nPembayaran Anda sebesar *{$order->formatted_amount}* telah *LUNAS & DIVERIFIKASI*.\n\nBerikut link resmi untuk mengunduh file PDF Anda:\n{$downloadUrl}\n\nSemoga berkah dan bermanfaat untuk pembelajaran Al-Qur'an putra/putri tercinta. Syukron jazakumullah khair.");
                    @endphp
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.03);">
                        <td class="ps-4">
                            <strong class="text-white font-monospace d-block" style="font-size:0.85rem;">{{ $order->order_code }}</strong>
                            <small class="text-secondary" style="font-size:0.72rem;">{{ $order->created_at->format('d M Y, H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong class="text-light d-block text-truncate" style="max-width:240px;" title="{{ $order->material?->title ?? '-' }}">
                                {{ $order->material?->title ?? 'Modul Telah Dihapus' }}
                            </strong>
                            <small class="text-secondary" style="font-size:0.72rem;">
                                {{ $order->material?->category ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="text-white fw-semibold d-block">{{ $order->buyer_name }}</span>
                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="text-emerald small text-decoration-none d-inline-flex align-items-center gap-1">
                                <i class='bx bxl-whatsapp'></i> {{ $order->buyer_phone }}
                            </a>
                            @if($order->buyer_email)
                                <small class="text-secondary d-block" style="font-size:0.7rem;">{{ $order->buyer_email }}</small>
                            @endif
                        </td>
                        <td>
                            <strong class="text-warning font-monospace">{{ $order->formatted_amount }}</strong>
                        </td>
                        <td>
                            @if($order->payment_status === 'paid')
                                <span class="badge bg-emerald-subtle text-emerald px-2 py-1" style="font-size:0.72rem;">
                                    <i class='bx bx-check-circle me-1'></i>Lunas
                                </span>
                            @elseif($order->payment_status === 'rejected')
                                <span class="badge bg-danger-subtle text-danger px-2 py-1" style="font-size:0.72rem;">
                                    <i class='bx bx-x-circle me-1'></i>Batal
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning px-2 py-1" style="font-size:0.72rem;">
                                    <i class='bx bx-time-five me-1'></i>Menunggu Cek
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($order->proof_payment)
                                <a href="{{ asset('storage/' . $order->proof_payment) }}" target="_blank" class="btn btn-sm btn-tpq-outline p-1 px-2 text-info" title="Lihat Bukti Transfer">
                                    <i class='bx bx-image'></i> Bukti Struk
                                </a>
                            @else
                                <span class="text-secondary small fst-italic" style="font-size:0.75rem;">Belum upload</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                @if(!$order->isPaid())
                                    <form action="{{ route('tpq.materials.orders.approve', $order) }}" method="POST" onsubmit="return confirm('Verifikasi pembayaran pesanan {{ $order->order_code }} sebesar {{ $order->formatted_amount }} sebagai LUNAS?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-tpq-primary p-1 px-2" title="Setujui Lunas">
                                            <i class='bx bx-check'></i> Verifikasi Lunas
                                        </button>
                                    </form>
                                @endif

                                @if($order->isPaid())
                                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}" target="_blank" class="btn btn-sm btn-tpq-outline text-emerald p-1 px-2" title="Kirim Link Unduh ke WA">
                                        <i class='bx bxl-whatsapp'></i> Kirim Link WA
                                    </a>
                                @endif

                                @if($order->payment_status !== 'rejected')
                                    <form action="{{ route('tpq.materials.orders.reject', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan {{ $order->order_code }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-tpq-outline text-danger p-1 px-2" title="Batalkan">
                                            <i class='bx bx-x'></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class='bx bx-shopping-bag fs-1 text-muted d-block mb-2'></i>
                            Belum ada riwayat pesanan modul digital dari pengunjung umum.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="p-3 border-top" style="border-color:var(--tpq-border)!important;">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
