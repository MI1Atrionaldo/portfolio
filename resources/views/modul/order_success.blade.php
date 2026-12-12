@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan Modul • ' . $order->order_code)

@section('content')
<section class="py-5" style="min-height:80vh;">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
                
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class='bx bx-check-circle fs-4'></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class='bx bx-info-circle fs-4'></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                <div class="tpq-card p-4 p-md-5 position-relative overflow-hidden">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-lg" style="width:72px;height:72px;background:rgba(245,158,11,0.15);border:2px solid #fbbf24;">
                            <i class='bx bx-receipt fs-1 text-warning'></i>
                        </div>
                        <span class="badge bg-warning-subtle text-warning px-3 py-1 mb-2">Instruksi Pembayaran Modul</span>
                        <h3 class="text-white fw-bold mb-1">Pesanan {{ $order->order_code }}</h3>
                        <p class="text-secondary small">Terima kasih Bapak/Ibu <strong>{{ $order->buyer_name }}</strong>, pesanan Anda telah tercatat.</p>
                    </div>

                    <!-- Detail Pesanan Card -->
                    <div class="p-3 rounded-3 mb-4" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                        <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2" style="border-color:var(--tpq-border)!important;">
                            <span class="text-secondary small">Nama Modul / Soal:</span>
                            <strong class="text-white text-end" style="max-width:280px;">{{ $order->material?->title }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2" style="border-color:var(--tpq-border)!important;">
                            <span class="text-secondary small">Kategori:</span>
                            <span class="text-light small">{{ $order->material?->category }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2" style="border-color:var(--tpq-border)!important;">
                            <span class="text-secondary small">No. WhatsApp Pembeli:</span>
                            <span class="text-emerald font-monospace small">{{ $order->buyer_phone }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <span class="text-secondary fw-semibold">Total Tagihan Infaq:</span>
                            <h4 class="text-warning fw-bold mb-0 font-monospace">{{ $order->formatted_amount }}</h4>
                        </div>
                    </div>

                    <!-- Status Pembayaran Box -->
                    @if($order->isPaid())
                        <div class="p-4 rounded-3 text-center mb-4" style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.4);">
                            <i class='bx bxs-check-circle text-emerald display-5 mb-2'></i>
                            <h4 class="text-white fw-bold mb-1">Alhamdulillah, Pembayaran LUNAS!</h4>
                            <p class="text-secondary small mb-3">Pesanan Anda telah diverifikasi oleh pengurus TPQ Mushalla Al-Muttaqin. File PDF sekarang siap diunduh.</p>
                            <a href="{{ $order->download_url }}" class="btn btn-tpq-primary btn-lg shadow-lg">
                                <i class='bx bxs-download'></i> Unduh File PDF Sekarang
                            </a>
                        </div>
                    @else
                        <!-- Rekening Transfer TPQ -->
                        <div class="p-4 rounded-3 mb-4" style="background:rgba(14,165,233,0.08);border:1px solid rgba(14,165,233,0.3);">
                            <h6 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                                <i class='bx bx-credit-card text-info'></i> Rekening Resmi TPQ Mushalla Al-Muttaqin
                            </h6>
                            <div class="p-3 rounded-2 mb-3 bg-dark border" style="border-color:var(--tpq-border)!important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-secondary d-block">Bank Syariah Indonesia (BSI)</small>
                                        <strong class="text-white fs-5 font-monospace">7123456789</strong>
                                        <small class="text-secondary d-block">a.n. TPQ Mushalla Al-Muttaqin</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-tpq-outline" onclick="navigator.clipboard.writeText('7123456789'); alert('Nomor rekening BSI berhasil disalin!');">
                                        <i class='bx bx-copy'></i> Salin
                                    </button>
                                </div>
                            </div>

                            <p class="text-secondary small mb-0">
                                Silakan transfer sesuai nominal <strong>{{ $order->formatted_amount }}</strong>. Seluruh hasil penjualan digunakan untuk operasional, ATK, dan sarana santri TPQ Mushalla Al-Muttaqin.
                            </p>
                        </div>

                        <!-- WhatsApp Action & Upload Bukti -->
                        @php
                            $adminPhone = '628123456789'; // Ganti dengan nomor pengurus
                            $confirmUrl = route('modul.order.success', $order);
                            $waText = urlencode("Assalamu'alaikum Pengurus TPQ Al-Muttaqin,\nSaya sudah melakukan pemesanan modul:\n- Kode: {$order->order_code}\n- Modul: {$order->material?->title}\n- Atas Nama: {$order->buyer_name}\n- Nominal: {$order->formatted_amount}\n\nMohon diverifikasi pembayaran saya. Terima kasih.");
                        @endphp

                        <div class="d-grid gap-2 mb-4">
                            <a href="https://wa.me/{{ $adminPhone }}?text={{ $waText }}" target="_blank" class="btn btn-tpq-primary btn-lg">
                                <i class='bx bxl-whatsapp fs-5'></i> Konfirmasi Pembayaran ke WhatsApp Admin
                            </a>
                        </div>

                        <!-- Form Upload Bukti Transfer Opsional -->
                        <div class="pt-3 border-top" style="border-color:var(--tpq-border)!important;">
                            <h6 class="text-white fw-semibold small mb-2 d-flex align-items-center gap-1">
                                <i class='bx bx-upload text-warning'></i> Upload Foto Bukti Struk Transfer (Opsional)
                            </h6>
                            <form action="{{ route('modul.order.proof', $order) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-sm-row gap-2">
                                @csrf
                                <input type="file" name="proof_payment" class="form-control form-control-sm tpq-form-control" accept="image/*" required>
                                <button type="submit" class="btn btn-sm btn-tpq-outline text-nowrap">
                                    <i class='bx bx-check'></i> Kirim Struk
                                </button>
                            </form>
                            @if($order->proof_payment)
                                <small class="text-emerald mt-2 d-block">
                                    <i class='bx bx-check-circle me-1'></i>Bukti transfer telah Anda kirimkan. Menunggu konfirmasi admin.
                                </small>
                            @endif
                        </div>
                    @endif

                    <div class="text-center mt-4 pt-2">
                        <a href="{{ route('home') }}" class="text-secondary small text-decoration-none hover-white">
                            <i class='bx bx-home'></i> Kembali ke Beranda TPQ
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
