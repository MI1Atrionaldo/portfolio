<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pendaftaran Santri Baru TPQ Mushalla Al-Muttaqin">
    <title>Daftar Jadi Santri • TPQ Mushalla Al-Muttaqin</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logobkstpq.jpg') }}" type="image/jpeg"/>
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logobkstpq.jpg') }}"/>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Core & Custom Design -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/tpq-design.css') }}" rel="stylesheet">

    <!-- Anti-flicker Theme Init -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('tpq_theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            position: relative;
        }
        .auth-card {
            width: 100%;
            max-width: 520px;
            background: #0f1c30;
            border: 1px solid var(--tpq-border-emerald);
            border-radius: var(--tpq-radius-xl);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7), var(--tpq-glow-emerald);
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #10b981, #06b6d4);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Top Auth Controls (Home & Theme Toggle) -->
        <div class="d-flex align-items-center justify-content-between mb-4 w-100" style="max-width: 520px;">
            <a href="{{ route('home') }}" class="btn btn-sm btn-tpq-outline d-inline-flex align-items-center gap-1">
                <i class='bx bx-arrow-back'></i> Beranda
            </a>
            <button type="button" class="theme-toggle-btn" onclick="toggleTpqTheme()" title="Ubah Tema Terang / Gelap" aria-label="Ubah Tema Terang / Gelap">
                <i class='bx bx-sun theme-toggle-icon'></i>
                <span class="theme-toggle-text">Mode Terang</span>
            </button>
        </div>

        <div class="auth-card">
            <!-- Brand Logo Header -->
            <div class="text-center mb-4">
                <a href="{{ route('home') }}" class="d-inline-flex flex-column align-items-center text-decoration-none">
                    <img src="{{ asset('assets/images/logobkstpq.jpg') }}" alt="Logo TPQ Mushalla Al-Muttaqin" style="width:68px;height:68px;border-radius:18px;object-fit:cover;border:3px solid rgba(16,185,129,0.4);box-shadow:0 8px 25px rgba(0,0,0,0.4);">
                    <h4 class="text-white fw-bold mt-3 mb-0">Daftar Jadi Santri</h4>
                    <span class="brand-badge mt-1" style="font-size:0.68rem;">Penerimaan Santri Baru Tahun {{ date('Y') }}/{{ date('Y')+1 }}</span>
                </a>
                <p class="text-secondary small mt-2 mb-0">Isi data calon santri untuk mendapatkan akun portal belajar, melihat nilai dan kehadiran.</p>
            </div>

            <!-- Error Notifications -->
            @if($errors->any())
                <div class="tpq-alert-danger mb-3 p-2 px-3 small">
                    <i class='bx bxs-error-circle fs-5 flex-shrink-0'></i>
                    <div>
                        <strong class="d-block mb-1">Periksa kembali data pendaftaran:</strong>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Registration Form -->
            <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Nama Lengkap Santri -->
                <div class="mb-3">
                    <label class="tpq-form-label" for="regName">Nama Lengkap Santri <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-user'></i>
                        </span>
                        <input type="text" id="regName" name="name" class="form-control tpq-form-control @error('name') is-invalid @enderror" required placeholder="Contoh: Muhammad Al-Fatih" value="{{ old('name') }}" autofocus>
                    </div>
                </div>

                <!-- Jenis Kelamin & Pilihan Program (Row) -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="tpq-form-label" for="regGender">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select id="regGender" name="gender" class="form-select tpq-form-control @error('gender') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="tpq-form-label" for="regLevel">Program Pilihan <span class="text-danger">*</span></label>
                        <select id="regLevel" name="level" class="form-select tpq-form-control @error('level') is-invalid @enderror" required>
                            <option value="">-- Pilih Program --</option>
                            <option value="TPA" {{ old('level') === 'TPA' ? 'selected' : '' }}>Iqro' (Khusus Membaca Iqro')</option>
                            <option value="Quran" {{ in_array(old('level'), ['Quran', "Al-Qur'an"]) ? 'selected' : '' }}>Al-Qur'an (Khusus Membaca Al-Qur'an)</option>
                            <option value="Tahsin" {{ old('level') === 'Tahsin' ? 'selected' : '' }}>Tahsin Tilawah</option>
                            <option value="Tahfidz" {{ old('level') === 'Tahfidz' ? 'selected' : '' }}>Tahfidz Juz 'Amma</option>
                        </select>
                    </div>
                </div>

                <!-- Email Wali / Santri -->
                <div class="mb-3">
                    <label class="tpq-form-label" for="regEmail">Alamat Email (Wali / Santri) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-envelope'></i>
                        </span>
                        <input type="email" id="regEmail" name="email" class="form-control tpq-form-control @error('email') is-invalid @enderror" required placeholder="wali.santri@email.com" value="{{ old('email') }}">
                    </div>
                    <small class="text-secondary" style="font-size:0.75rem;">Email ini digunakan untuk masuk/login ke portal santri.</small>
                </div>

                <!-- No WhatsApp & Nama Wali (Row) -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="tpq-form-label" for="regPhone">No. WhatsApp Wali</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                                <i class='bx bxl-whatsapp'></i>
                            </span>
                            <input type="text" id="regPhone" name="phone" class="form-control tpq-form-control @error('phone') is-invalid @enderror" placeholder="081234567890" value="{{ old('phone') }}">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="tpq-form-label" for="regGuardian">Nama Orang Tua / Wali</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                                <i class='bx bx-id-card'></i>
                            </span>
                            <input type="text" id="regGuardian" name="guardian_name" class="form-control tpq-form-control @error('guardian_name') is-invalid @enderror" placeholder="Nama Orang Tua" value="{{ old('guardian_name') }}">
                        </div>
                    </div>
                </div>

                <!-- Foto Profil Santri (Opsional) -->
                <div class="mb-3">
                    <label class="tpq-form-label" for="regPhoto">
                        Foto Profil Santri <span class="badge bg-secondary-subtle text-light ms-1" style="font-size:0.7rem;">Opsional</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-camera'></i>
                        </span>
                        <input type="file" id="regPhoto" name="photo" class="form-control tpq-form-control @error('photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                    </div>
                    <small class="text-secondary d-block mt-1" style="font-size:0.75rem;">
                        <i class='bx bx-info-circle me-1'></i>Format: JPG, JPEG, PNG, WEBP (maks. 2MB). Foto bisa di-upload saat pendaftaran atau nanti di-update oleh admin.
                    </small>
                    @error('photo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="tpq-form-label" for="regPassword">Kata Sandi Akun Portal <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-lock-alt'></i>
                        </span>
                        <input type="password" id="regPassword" name="password" class="form-control tpq-form-control @error('password') is-invalid @enderror" required placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <!-- Password Confirmation -->
                <div class="mb-4">
                    <label class="tpq-form-label" for="regPasswordConfirm">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-check-shield'></i>
                        </span>
                        <input type="password" id="regPasswordConfirm" name="password_confirmation" class="form-control tpq-form-control" required placeholder="Ketik ulang kata sandi">
                    </div>
                </div>

                <button type="submit" class="btn btn-tpq-gold btn-lg w-100 py-2 mb-3">
                    <i class='bx bx-user-plus'></i> Daftar Jadi Santri & Masuk Portal
                </button>
            </form>

            <!-- Already Have Account Prompt -->
            <div class="p-3 rounded-3 text-center mb-3" style="background:rgba(255,255,255,0.02);border:1px solid var(--tpq-border);">
                <p class="text-secondary small mb-2">Sudah terdaftar sebagai santri atau admin?</p>
                <a href="{{ route('login') }}" class="btn btn-sm btn-tpq-outline w-100">
                    <i class='bx bx-log-in-circle'></i> Masuk / Login Sekarang
                </a>
            </div>

            <!-- Back to Home -->
            <div class="text-center pt-2">
                <a href="{{ route('home') }}" class="text-secondary small text-decoration-none hover-white">
                    <i class='bx bx-arrow-back'></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
