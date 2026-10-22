@extends('layouts.tpq')

@section('title', 'Profil & Keamanan Akun Admin')

@push('styles')
<style>
    .profile-card {
        background: #0f1c30;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }
    [data-bs-theme="light"] .profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
    }
    .profile-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.02);
    }
    [data-bs-theme="light"] .profile-card-header {
        border-bottom: 1px solid #f1f5f9;
        background: #f8fafc;
    }
    .profile-avatar-wrap {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto;
        border-radius: 50%;
        border: 4px solid #10b981;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.35);
        overflow: visible;
    }
    .profile-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        background: #14243d;
    }
    .avatar-upload-badge {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #10b981;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid #0f1c30;
        box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        transition: transform 0.2s, background-color 0.2s;
    }
    .avatar-upload-badge:hover {
        background: #059669;
        transform: scale(1.1);
    }
    .pw-toggle-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 0 0.75rem;
    }
    .pw-toggle-btn:hover {
        color: #34d399;
    }
</style>
@endpush

@section('content')
<!-- Hero Header Panel -->
<div class="tpq-hero-panel p-4 p-md-5 mb-4 position-relative">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;font-size:0.8rem;font-weight:600;">
                <i class='bx bxs-shield-quarter fs-6'></i> Pengaturan Akun & Keamanan
            </div>
            <h1 class="tpq-hero-title mb-2">Profil Pengurus & Akun Admin</h1>
            <p class="tpq-hero-subtitle mb-0">
                Kelola foto profil sistem, pembaharuan alamat email, dan ganti kata sandi pengurus TPQ Mushalla Al-Muttaqin dengan aman.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('tpq.dashboard') }}" class="btn btn-outline-secondary px-3 py-2 text-white">
                <i class='bx bx-arrow-back me-1'></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<form action="{{ route('tpq.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <!-- Kolom Kiri: Foto Profil & Informasi Dasar -->
        <div class="col-lg-5 col-xl-4">
            <div class="profile-card text-center p-4 mb-4">
                <div class="profile-avatar-wrap mb-3">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" id="avatarPreview" class="profile-avatar-img">
                    <label for="avatarInput" class="avatar-upload-badge" title="Ganti Foto Profil">
                        <i class='bx bx-camera fs-5'></i>
                    </label>
                </div>
                
                <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/png,image/jpeg,image/jpg,image/webp">

                <h5 class="fw-bold text-white mb-1">{{ $user->name }}</h5>
                <p class="text-secondary small mb-2">{{ $user->email }}</p>

                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-1.5 fw-semibold" style="background:rgba(16,185,129,0.2);color:#34d399;border:1px solid rgba(16,185,129,0.3);font-size:0.75rem;">
                        <i class='bx bxs-badge-check me-1'></i>Administrator TPQ
                    </span>
                    <span class="badge rounded-pill px-3 py-1.5 fw-semibold" style="background:rgba(56,189,248,0.2);color:#38bdf8;border:1px solid rgba(56,189,248,0.3);font-size:0.75rem;">
                        <i class='bx bx-check-shield me-1'></i>Akun Aktif
                    </span>
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-sm btn-tpq-outline" onclick="document.getElementById('avatarInput').click();">
                        <i class='bx bx-upload me-1'></i> Unggah Foto
                    </button>
                    @if($user->avatar)
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteAvatar();">
                            <i class='bx bx-trash me-1'></i> Hapus
                        </button>
                    @endif
                </div>
                <small class="text-secondary d-block mt-2" style="font-size:0.72rem;">Format: JPG, PNG, WEBP (Maksimal 2MB)</small>

                <hr class="my-4" style="border-color:rgba(255,255,255,0.08);">

                <!-- Detail Metadata Akun -->
                <div class="text-start">
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom" style="border-color:rgba(255,255,255,0.06)!important;">
                        <span class="text-secondary small"><i class='bx bx-id-card me-1 text-emerald'></i> ID Pengguna</span>
                        <span class="text-white small fw-bold">#USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom" style="border-color:rgba(255,255,255,0.06)!important;">
                        <span class="text-secondary small"><i class='bx bx-calendar me-1 text-warning'></i> Bergabung</span>
                        <span class="text-white small fw-bold">{{ $user->created_at ? $user->created_at->isoFormat('D MMMM Y') : 'Pengurus TPQ' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom" style="border-color:rgba(255,255,255,0.06)!important;">
                        <span class="text-secondary small"><i class='bx bx-timer me-1 text-info'></i> Batas Auto-Logout</span>
                        <span class="badge bg-warning-subtle text-warning fw-bold px-2 py-1" style="font-size:0.72rem;">30 Menit Tidak Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Edukasi Keamanan -->
            <div class="profile-card p-4">
                <div class="d-flex align-items-start gap-3">
                    <div style="width:40px;height:40px;border-radius:12px;background:rgba(245,158,11,0.2);display:flex;align-items:center;justify-content:center;color:#fbbf24;font-size:1.3rem;flex-shrink:0;">
                        <i class='bx bx-lock-alt'></i>
                    </div>
                    <div>
                        <h6 class="text-white fw-bold mb-1" style="font-size:0.9rem;">Keamanan Sesi 30 Menit</h6>
                        <p class="text-secondary small mb-0" style="font-size:0.8rem;line-height:1.45;">
                            Sistem secara otomatis akan mengeluarkan (logout) sesi Anda jika tidak ada aktivitas mengetik atau klik selama <strong>30 menit</strong> demi menjaga kerahasiaan data santri dan kas TPQ.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Edit Data & Sandi -->
        <div class="col-lg-7 col-xl-8">
            <!-- Form 1: Data Identitas Akun -->
            <div class="profile-card mb-4">
                <div class="profile-card-header d-flex align-items-center gap-2">
                    <i class='bx bx-user-pin text-emerald fs-5'></i>
                    <h6 class="fw-bold text-white mb-0">Informasi Dasar Akun</h6>
                </div>
                <div class="p-4">
                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold" for="inputName">Nama Lengkap Pengurus / Admin <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;"><i class='bx bx-user'></i></span>
                            <input type="text" name="name" id="inputName" class="form-control" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Ustadz Muhammad Yusuf" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fff;">
                        </div>
                        @error('name')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold" for="inputEmail">Alamat Email Login <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#38bdf8;"><i class='bx bx-envelope'></i></span>
                            <input type="email" name="email" id="inputEmail" class="form-control" value="{{ old('email', $user->email) }}" required placeholder="admin@tpq.com" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fff;">
                        </div>
                        <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">Email ini digunakan untuk masuk / login ke dashboard sistem TPQ.</small>
                        @error('email')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label text-white small fw-semibold">Role Pengguna</label>
                            <input type="text" class="form-control" value="Administrator Utama (Admin)" disabled style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#94a3b8;">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label text-white small fw-semibold">Lembaga Naungan</label>
                            <input type="text" class="form-control" value="TPQ Mushalla Al-Muttaqin" disabled style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#94a3b8;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form 2: Ganti Kata Sandi (Password) -->
            <div class="profile-card mb-4">
                <div class="profile-card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class='bx bx-key text-warning fs-5'></i>
                        <h6 class="fw-bold text-white mb-0">Ubah Kata Sandi (Opsional)</h6>
                    </div>
                    <span class="badge rounded-pill px-2.5 py-1" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);font-size:0.7rem;">
                        Kosongkan jika tidak diganti
                    </span>
                </div>
                <div class="p-4">
                    <div class="alert alert-dark p-3 mb-3 d-flex align-items-center gap-2" style="background:rgba(15,28,48,0.7);border:1px solid rgba(255,255,255,0.08);border-radius:12px;">
                        <i class='bx bx-info-circle text-info fs-5 flex-shrink-0'></i>
                        <span class="text-secondary small">Jika Anda ingin mengganti kata sandi, isi kata sandi saat ini dan tentukan kata sandi baru minimal 6 karakter.</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-semibold" for="inputCurrentPassword">Kata Sandi Saat Ini</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fbbf24;"><i class='bx bx-lock-open-alt'></i></span>
                            <input type="password" name="current_password" id="inputCurrentPassword" class="form-control" placeholder="Masukkan kata sandi saat ini..." style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fff;">
                            <button type="button" class="input-group-text pw-toggle-btn" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);border-left:none;" onclick="togglePasswordVisibility('inputCurrentPassword', this)">
                                <i class='bx bx-show fs-5'></i>
                            </button>
                        </div>
                        @error('current_password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label text-white small fw-semibold" for="inputNewPassword">Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;"><i class='bx bx-lock-alt'></i></span>
                                <input type="password" name="password" id="inputNewPassword" class="form-control" placeholder="Kata sandi baru (min. 6 kar)..." style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fff;">
                                <button type="button" class="input-group-text pw-toggle-btn" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);border-left:none;" onclick="togglePasswordVisibility('inputNewPassword', this)">
                                    <i class='bx bx-show fs-5'></i>
                                </button>
                            </div>
                            @error('password')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label text-white small fw-semibold" for="inputConfirmPassword">Ulangi Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#34d399;"><i class='bx bx-check-shield'></i></span>
                                <input type="password" name="password_confirmation" id="inputConfirmPassword" class="form-control" placeholder="Konfirmasi kata sandi baru..." style="background:#14243d;border:1px solid rgba(255,255,255,0.18);color:#fff;">
                                <button type="button" class="input-group-text pw-toggle-btn" style="background:#14243d;border:1px solid rgba(255,255,255,0.18);border-left:none;" onclick="togglePasswordVisibility('inputConfirmPassword', this)">
                                    <i class='bx bx-show fs-5'></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Simpan Perubahan -->
            <div class="d-flex align-items-center justify-content-end gap-3 pt-2">
                <a href="{{ route('tpq.dashboard') }}" class="btn btn-outline-secondary px-4 py-2 text-white">
                    Batal
                </a>
                <button type="submit" class="btn btn-tpq-gold px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2 shadow">
                    <i class='bx bx-save fs-5'></i> Simpan Perubahan Profil & Sandi
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Form Tersembunyi untuk Hapus Foto Profil -->
<form id="deleteAvatarForm" action="{{ route('tpq.profile.destroy-avatar') }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    // Live Image Preview when user selects avatar file
    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file foto maksimal adalah 2MB. Silakan pilih foto dengan resolusi yang lebih kecil.');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Toggle Password Visibility
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
            icon.style.color = '#34d399';
        } else {
            input.type = 'password';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
            icon.style.color = '';
        }
    }

    // Konfirmasi Hapus Foto
    function confirmDeleteAvatar() {
        if (confirm('Apakah Anda yakin ingin menghapus foto profil dan mengembalikan ke avatar default sistem?')) {
            document.getElementById('deleteAvatarForm').submit();
        }
    }
</script>
@endpush
@endsection
