@extends('layouts.app')

@section('title', 'Rapor Belum Diterbitkan • TPQ Mushalla Al-Muttaqin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="tpq-card text-center p-4 p-md-5 position-relative overflow-hidden shadow-lg" style="border-radius:24px;">
                <!-- Decorative Icon Badge -->
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center shadow" style="width:90px;height:90px;border-radius:28px;background:linear-gradient(135deg,rgba(245,158,11,0.2),rgba(217,119,6,0.35));border:2px solid rgba(245,158,11,0.4);color:#fbbf24;">
                    <i class='bx bxs-lock-open-alt fs-1 animate-pulse-glow'></i>
                </div>

                <span class="badge bg-warning/20 text-warning px-3 py-2 rounded-pill fw-bold mb-3" style="font-size:0.8rem;border:1px solid rgba(245,158,11,0.3);">
                    ⏳ STATUS: SEDANG DALAM PENYUSUNAN
                </span>

                <h3 class="fw-bold mb-2" style="color:var(--tpq-text-primary);">
                    Rapor Resmi Belum Diterbitkan
                </h3>

                <p class="small mb-4" style="color:var(--tpq-text-secondary);line-height:1.7;">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh.<br>
                    Rapor hasil belajar ananda <strong class="text-emerald">{{ $student->name }}</strong> untuk periode <strong>{{ $grade->semester ?? 'Semester Ini' }}</strong> saat ini masih dalam proses evaluasi & finalisasi oleh Ustadz / Wali Kelas.
                </p>

                <!-- Status Card Notice -->
                <div class="p-3 rounded-3 text-start mb-4" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.25);">
                    <div class="d-flex align-items-start gap-3">
                        <i class='bx bx-info-circle text-emerald fs-4 mt-1 flex-shrink-0'></i>
                        <div class="small" style="color:var(--tpq-text-primary);">
                            <strong>Kapan Rapor Dapat Diunduh?</strong><br>
                            <span style="color:var(--tpq-text-secondary);">
                                Santri dan Wali Santri akan dapat melihat, mencetak, serta mengunduh dokumen resmi Lapor Hasil Belajar (PDF & JPG) segera setelah Admin / Ustadz menekan tombol <em>"Terbitkan Rapor"</em>.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                    <a href="{{ route('santri.portal') }}" class="btn btn-tpq-primary px-4 py-2">
                        <i class='bx bx-user-check me-1'></i> Kembali ke Portal Santri
                    </a>
                    <a href="{{ route('santri.belajar') }}" class="btn btn-tpq-gold px-4 py-2">
                        <i class='bx bxs-rocket me-1'></i> Belajar Materi & Kuis
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
