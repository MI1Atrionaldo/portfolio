@extends('layouts.app')

@section('title', $material->title . ' • Modul Digital TPQ')

@section('content')
<section class="py-5" style="min-height:85vh;">
    <div class="container py-lg-4">
        <!-- Breadcrumb Header -->
        <div class="mb-4">
            <a href="{{ route('home') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 hover-white">
                <i class='bx bx-arrow-back'></i> Kembali ke Beranda
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-purple-subtle text-purple" style="background:rgba(168,85,247,0.15);color:#c084fc;border:1px solid rgba(168,85,247,0.3);">
                    {{ $material->category }}
                </span>
                <span class="badge bg-secondary-subtle text-light">Level: {{ $material->level }}</span>
                @if($material->total_pages)
                    <span class="badge bg-dark text-secondary border" style="border-color:var(--tpq-border)!important;">
                        <i class='bx bx-file-blank me-1'></i>{{ $material->total_pages }} Halaman
                    </span>
                @endif
                @if($material->discount_percentage)
                    <span class="badge bg-danger text-white">HEMAT {{ $material->discount_percentage }}%</span>
                @endif
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <!-- Left Column: Cover / Thumbnail & Order Box -->
            <div class="col-12 col-lg-5 col-xl-4">
                <div class="tpq-card p-4 text-center sticky-lg-top" style="top:100px;">
                    <div class="position-relative mb-4 rounded-3 overflow-hidden shadow-2xl mx-auto border" style="max-width:280px;border-color:rgba(168,85,247,0.3)!important;background:rgba(15,23,42,0.8);">
                        @if($material->cover_image)
                            <img src="{{ $material->cover_url }}" alt="{{ $material->title }}" class="img-fluid w-100" style="object-fit:cover;max-height:360px;">
                        @else
                            <div class="p-5 d-flex flex-column align-items-center justify-content-center" style="height:320px;background:linear-gradient(135deg, rgba(168,85,247,0.2), rgba(15,28,48,0.9));">
                                <i class='bx bxs-file-pdf text-warning display-1 mb-2'></i>
                                <span class="text-white fw-bold d-block">{{ $material->category }}</span>
                                <small class="text-secondary">Dokumen Resmi TPQ</small>
                            </div>
                        @endif

                        @if($material->discount_percentage)
                            <div class="position-absolute top-0 end-0 m-2 badge bg-danger shadow px-2 py-1">
                                Diskon {{ $material->discount_percentage }}%
                            </div>
                        @endif
                    </div>

                    <!-- Price Display -->
                    <div class="mb-3">
                        @if($material->is_for_sale)
                            @if($material->promo_price && $material->promo_price < $material->price)
                                <div class="text-secondary text-decoration-line-through small">{{ $material->formatted_price }}</div>
                                <h3 class="text-warning fw-bold mb-0 font-monospace">{{ $material->formatted_promo_price }}</h3>
                            @else
                                <h3 class="text-white fw-bold mb-0 font-monospace">{{ $material->formatted_price }}</h3>
                            @endif
                            <small class="text-secondary d-block mt-1">Infaq Pembelian Sekali • Akses Selamanya</small>
                        @else
                            <h3 class="text-emerald fw-bold mb-0">GRATIS</h3>
                            <small class="text-secondary d-block">Materi Terbuka untuk Umum</small>
                        @endif
                    </div>

                    <!-- Benefit Santri Highlight -->
                    @if($material->is_free_for_santri)
                        <div class="p-2 rounded-2 mb-4 d-flex align-items-center justify-content-center gap-2" style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.3);">
                            <i class='bx bx-check-shield text-emerald fs-5'></i>
                            <span class="text-white small">Khusus Santri Resmi: <strong>100% GRATIS</strong></span>
                        </div>
                    @endif

                    <!-- Action Button -->
                    @if($isAccessible)
                        <a href="{{ route('modul.download', $material) }}" class="btn btn-tpq-primary w-100 py-3 shadow-lg">
                            <i class='bx bxs-download fs-5'></i> Unduh File PDF Lengkap
                        </a>
                        <small class="text-emerald d-block mt-2">
                            <i class='bx bx-check-circle me-1'></i>Akses terbuka dengan akun santri / admin resmi
                        </small>
                    @else
                        <button type="button" class="btn btn-tpq-gold w-100 py-3 shadow-lg mb-2" data-bs-toggle="modal" data-bs-target="#orderModal">
                            <i class='bx bxs-cart-add fs-5'></i> Beli Sekarang ({{ $material->formatted_promo_price ?: $material->formatted_price }})
                        </button>
                        <small class="text-secondary d-block" style="font-size:0.75rem;">
                            Sudah menjadi santri TPQ? <a href="{{ route('login') }}" class="text-emerald text-decoration-none">Login Akun Santri</a> untuk download gratis.
                        </small>
                    @endif
                </div>
            </div>

            <!-- Right Column: Detail Content & Information -->
            <div class="col-12 col-lg-7 col-xl-8">
                <div class="tpq-card p-4 p-md-5">
                    <h2 class="text-white fw-bold mb-3 display-6" style="font-size:1.85rem;">{{ $material->title }}</h2>

                    <div class="d-flex align-items-center gap-4 text-secondary small pb-3 mb-4 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <span><i class='bx bx-download text-emerald me-1'></i>{{ $material->download_count }} Kali Diunduh</span>
                        <span><i class='bx bx-calendar text-info me-1'></i>Diterbitkan: {{ $material->created_at->format('d M Y') }}</span>
                    </div>

                    <!-- Summary Blockquote -->
                    <div class="p-3 rounded-3 mb-4" style="background:rgba(255,255,255,0.02);border-left:4px solid var(--tpq-emerald);">
                        <h6 class="text-white fw-bold mb-1">Ringkasan Modul</h6>
                        <p class="text-secondary small mb-0 leading-relaxed">{{ $material->summary }}</p>
                    </div>

                    <!-- Detail Description Content -->
                    <h5 class="text-white fw-bold mb-3">Tentang Modul / Bank Soal Ini</h5>
                    <div class="text-light lh-lg mb-4" style="font-size:1.02rem;">
                        {!! nl2br(e($material->content ?: $material->summary)) !!}
                    </div>

                    <!-- Included Perks List -->
                    <h6 class="text-white fw-bold mb-3">Apa yang Anda Dapatkan:</h6>
                    <div class="row g-2 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="p-2 rounded-2 d-flex align-items-center gap-2" style="background:rgba(255,255,255,0.02);">
                                <i class='bx bx-check text-emerald fs-4'></i>
                                <span class="text-white small">File PDF Siap Cetak (A4 / F4)</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-2 rounded-2 d-flex align-items-center gap-2" style="background:rgba(255,255,255,0.02);">
                                <i class='bx bx-check text-emerald fs-4'></i>
                                <span class="text-white small">Teks Arab Jelas & Berharakat</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-2 rounded-2 d-flex align-items-center gap-2" style="background:rgba(255,255,255,0.02);">
                                <i class='bx bx-check text-emerald fs-4'></i>
                                <span class="text-white small">Disusun Khusus Kurikulum TPQ</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-2 rounded-2 d-flex align-items-center gap-2" style="background:rgba(255,255,255,0.02);">
                                <i class='bx bx-check text-emerald fs-4'></i>
                                <span class="text-white small">Dukungan Konsultasi ke Guru TPQ</span>
                            </div>
                        </div>
                    </div>

                    <!-- Callout Santri Baru -->
                    <div class="p-4 rounded-3 text-center" style="background:linear-gradient(135deg, rgba(6,78,59,0.3), rgba(15,28,48,0.9));border:1px solid rgba(16,185,129,0.3);">
                        <h5 class="text-white fw-bold mb-1">Ingin Dapatkan Seluruh Modul Secara Gratis?</h5>
                        <p class="text-secondary small mb-3">Daftarkan putra/putri Anda sebagai santri resmi TPQ Mushalla Al-Muttaqin untuk mengakses seluruh perpustakaan modul, bank soal, dan rapor santri.</p>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-tpq-primary">
                            <i class='bx bx-user-plus'></i> Daftar Jadi Santri Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Pemesanan Modul Cepat -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tpq-modal-content">
            <div class="modal-header border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                <h5 class="modal-title text-white fw-bold" id="orderModalLabel">
                    <i class='bx bxs-shopping-bag text-warning me-2'></i>Pesan Modul Digital
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('modul.order', $material) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="p-3 rounded-2 mb-3 bg-dark border" style="border-color:var(--tpq-border)!important;">
                        <span class="text-secondary small d-block">Modul yang dipesan:</span>
                        <strong class="text-white d-block mb-1">{{ $material->title }}</strong>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top" style="border-color:var(--tpq-border)!important;">
                            <span class="text-secondary small">Total Infaq:</span>
                            <span class="text-warning fw-bold fs-5 font-monospace">{{ $material->formatted_promo_price ?: $material->formatted_price }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="buyerName">Nama Lengkap Pemesan <span class="text-danger">*</span></label>
                        <input type="text" name="buyer_name" id="buyerName" class="form-control tpq-form-control" placeholder="Contoh: Ibu Fatimah" required value="{{ old('buyer_name', Auth::user()?->name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="buyerPhone">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="tel" name="buyer_phone" id="buyerPhone" class="form-control tpq-form-control" placeholder="Contoh: 08123456789" required value="{{ old('buyer_phone', Auth::user()?->phone) }}">
                        <small class="text-secondary" style="font-size:0.75rem;">File dan link unduh PDF akan dikirimkan ke WhatsApp ini.</small>
                    </div>

                    <div class="mb-3">
                        <label class="tpq-form-label" for="buyerEmail">Alamat Email <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.68rem;">Opsional</span></label>
                        <input type="email" name="buyer_email" id="buyerEmail" class="form-control tpq-form-control" placeholder="nama@email.com" value="{{ old('buyer_email', Auth::user()?->email) }}">
                    </div>

                    <div class="mb-2">
                        <label class="tpq-form-label" for="orderNotes">Catatan Tambahan <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.68rem;">Opsional</span></label>
                        <textarea name="notes" id="orderNotes" rows="2" class="form-control tpq-form-control" placeholder="Pesan untuk pengurus TPQ...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary-subtle" style="border-color:var(--tpq-border)!important;">
                    <button type="button" class="btn btn-sm btn-tpq-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-tpq-gold">
                        <i class='bx bx-check'></i> Lanjutkan ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
