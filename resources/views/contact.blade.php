@extends('layouts.app')

@section('title', 'Kontak & Sekretariat • TPQ Mushalla Al-Muttaqin')

@section('content')
<!-- Header Banner -->
<section class="py-5 position-relative">
    <div class="container py-lg-3">
        <div class="text-center max-w-2xl mx-auto">
            <span class="brand-badge mb-2 d-inline-block">Layanan Informasi</span>
            <h1 class="display-6 fw-bold text-white mb-3">
                Hubungi Sekretariat <span class="text-emerald">TPQ Mushalla Al-Muttaqin</span>
            </h1>
            <p class="text-secondary lead" style="font-size:1.05rem;">
                Punya pertanyaan seputar penerimaan santri baru, jadwal halaqah, atau kurikulum pembelajaran? Tim pengurus kami siap melayani Anda.
            </p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-4 mb-5">
    <div class="container">
        @if(session('success'))
            <div class="tpq-alert-success mb-4 animate-fade-in">
                <i class='bx bxs-check-circle fs-4 text-emerald flex-shrink-0'></i>
                <div class="flex-grow-1">
                    <strong>Pesan Terkirim!</strong> {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Info Cards & FAQ -->
            <div class="col-12 col-lg-5">
                <div class="space-y-4">
                    <!-- Direct WA Card -->
                    <div class="tpq-card p-4" style="background:linear-gradient(135deg,rgba(6,78,59,0.35),rgba(15,28,48,0.9));border-color:rgba(16,185,129,0.3);">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="stat-icon-wrapper icon-emerald" style="width:50px;height:50px;">
                                <i class='bx bxl-whatsapp fs-2 text-emerald'></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-0">Chat WhatsApp Cepat</h6>
                                <small class="text-secondary">Respon cepat jam kerja operasional</small>
                            </div>
                        </div>
                        <p class="text-secondary small mb-3">
                            Konsultasikan penempatan kelas putra/putri Anda langsung dengan Koordinator Pengajar TPQ Mushalla Al-Muttaqin.
                        </p>
                        <a href="https://wa.me/6281234567890?text=Assalamu'alaikum%20Pengurus%20TPQ%20Mushalla%20Al-Muttaqin,%20saya%20ingin%20berkonsultasi%20mengenai%20pendaftaran%20santri%20baru" target="_blank" class="btn btn-tpq-primary w-100">
                            <i class='bx bxl-whatsapp fs-5'></i> Kirim Pesan WhatsApp
                        </a>
                    </div>

                    <!-- Address & Hours Card -->
                    <div class="tpq-card p-4">
                        <h6 class="text-white fw-bold mb-3"><i class='bx bx-map-pin text-emerald me-2'></i>Alamat Sekretariat & Waktu Belajar</h6>
                        
                        <div class="space-y-3 small text-secondary">
                            <div class="d-flex gap-3 mb-3">
                                <i class='bx bx-building-house text-emerald fs-5 flex-shrink-0'></i>
                                <span>Jl. Sisingamangaraja IV No 2 Kel.Simpang Haru  Kec.Padang Timur Kota Padang</span>
                            </div>

                            <div class="d-flex gap-3 mb-3">
                                <i class='bx bx-time-five text-warning fs-5 flex-shrink-0'></i>
                                <div>
                                    <strong class="text-white d-block">Jam Pelayanan Kantor:</strong>
                                    <span>Senin - Kamis: 15.00 - 18.00 WIB</span><br>
                                    <span>Sabtu: 08.00 - 12.00 WIB</span>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <i class='bx bx-envelope text-info fs-5 flex-shrink-0'></i>
                                <span>sekretariat@tpq-bks.sch.id</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick FAQ Accordion -->
                    <div class="tpq-card p-4">
                        <h6 class="text-white fw-bold mb-3"><i class='bx bx-help-circle text-warning me-2'></i>Pertanyaan Sering Diajukan (FAQ)</h6>
                        
                        <div class="space-y-3 small">
                            <div class="p-3 rounded-3 mb-2" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <strong class="text-white d-block mb-1">Berapa usia minimal santri baru?</strong>
                                <span class="text-secondary">Usia minimal santri jenjang TPA Iqro' adalah 4 tahun (sudah bisa mandiri tanpa ditemani di kelas).</span>
                            </div>

                            <div class="p-3 rounded-3 mb-2" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <strong class="text-white d-block mb-1">Bagaimana penentuan kelas santri?</strong>
                                <span class="text-secondary">Akan diadakan placement test (tes penempatan) singkat membaca huruf hijaiyah saat mendaftar.</span>
                            </div>

                            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                                <strong class="text-white d-block mb-1">Apakah ada seragam resmi santri?</strong>
                                <span class="text-secondary">Ya, disediakan baju muslim/muslimah khas TPQ Mushalla Al-Muttaqin bernuansa hijau emerald dan putih.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Contact Form -->
            <div class="col-12 col-lg-7">
                <div class="tpq-card p-4 p-md-5">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom" style="border-color:var(--tpq-border)!important;">
                        <div>
                            <h4 class="text-white fw-bold mb-1">Kirim Pesan / Formulir Pertanyaan</h4>
                            <small class="text-secondary">Isi form di bawah ini dan admin akan membalas segera.</small>
                        </div>
                        <i class='bx bx-paper-plane text-emerald fs-1'></i>
                    </div>

                    <form action="{{ route('contact.send') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="tpq-form-label">Nama Lengkap Anda <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control tpq-form-control" required placeholder="Contoh: Bapak Hendra Wijaya">
                        </div>

                        <div class="col-md-6">
                            <label class="tpq-form-label">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control tpq-form-control" required placeholder="nama@email.com">
                        </div>

                        <div class="col-12">
                            <label class="tpq-form-label">Subjek / Keperluan <span class="text-danger">*</span></label>
                            <select name="subject" class="form-select tpq-form-select" required>
                                <option value="Informasi Pendaftaran Santri Baru">Informasi Pendaftaran Santri Baru</option>
                                <option value="Konsultasi Program Tahfidz / Tahsin">Konsultasi Program Tahfidz / Tahsin</option>
                                <option value="Infaq & Donasi Sarana TPQ">Infaq & Donasi Sarana TPQ</option>
                                <option value="Pertanyaan Seputar Administrasi">Pertanyaan Seputar Administrasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="tpq-form-label">Pesan / Pertanyaan Anda <span class="text-danger">*</span></label>
                            <textarea name="message" rows="5" class="form-control tpq-form-control" required placeholder="Tuliskan pertanyaan atau informasi yang ingin Anda tanyakan secara jelas..."></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-tpq-primary btn-lg w-100">
                                <i class='bx bx-send'></i> Kirim Pesan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
