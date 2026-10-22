<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke Sistem TPQ Mushalla Al-Muttaqin - Portal Akses Admin dan Santri">
    <title>Masuk / Login • TPQ Mushalla Al-Muttaqin</title>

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
            max-width: 440px;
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
            background: linear-gradient(90deg, #10b981, #f59e0b, #059669);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Top Auth Controls (Home & Theme Toggle) -->
        <div class="d-flex align-items-center justify-content-between mb-4 w-100" style="max-width: 440px;">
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
                    <h4 class="text-white fw-bold mt-3 mb-0">TPQ Mushalla Al-Muttaqin</h4>
                    <span class="brand-badge mt-1" style="font-size:0.68rem;">Sistem Informasi & Portal Santri</span>
                </a>
                <p class="text-secondary small mt-2 mb-0">Masuk untuk mengakses portal (Admin & Santri)</p>
            </div>

            <!-- Flash Error / Success Notifications -->
            @if(session('success'))
                <div class="tpq-alert-success mb-3 p-2 px-3 small">
                    <i class='bx bxs-check-circle fs-5 flex-shrink-0'></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('timeout') || request('timeout'))
                <div class="mb-3 p-3 small d-flex align-items-center gap-2 text-start rounded-3 animate-fade-in" style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.35);color:#fcd34d;">
                    <i class='bx bx-time-five fs-4 flex-shrink-0' style="color:#fbbf24;"></i>
                    <div class="fw-medium">{{ session('timeout') ?? 'Sesi login Anda telah berakhir otomatis karena tidak ada aktivitas selama 30 menit demi keamanan sistem. Silakan login kembali.' }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="tpq-alert-info mb-3 p-2 px-3 small">
                    <i class='bx bxs-info-circle fs-5 flex-shrink-0'></i>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="tpq-alert-danger mb-3 p-2 px-3 small">
                    <i class='bx bxs-error-circle fs-5 flex-shrink-0'></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <!-- Login Form (Clean, No Demo Credentials Displayed) -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="tpq-form-label" for="loginEmail">Alamat Email <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-envelope'></i>
                        </span>
                        <input type="email" id="loginEmail" name="email" class="form-control tpq-form-control @error('email') is-invalid @enderror" required placeholder="nama@email.com" value="{{ old('email') }}" autofocus autocomplete="email">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <label class="tpq-form-label" for="loginPassword">Kata Sandi <span class="text-danger">*</span></label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary-subtle text-secondary" style="border-color:var(--tpq-border)!important;">
                            <i class='bx bx-lock-alt'></i>
                        </span>
                        <input type="password" id="loginPassword" name="password" class="form-control tpq-form-control @error('password') is-invalid @enderror" required placeholder="••••••••" autocomplete="current-password">
                        <button class="btn btn-outline-secondary border-secondary-subtle" type="button" id="togglePasswordBtn" style="border-color:var(--tpq-border)!important;" aria-label="Tampilkan / Sembunyikan Kata Sandi">
                            <i class='bx bx-show' id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label text-secondary small" for="rememberMe">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-tpq-primary btn-lg w-100 py-2 mb-3">
                    <i class='bx bx-log-in-circle'></i> Masuk ke Sistem TPQ
                </button>
            </form>

            <!-- Register Santri First Prompt -->
            <div class="p-3 rounded-3 text-center mb-3" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.25);">
                <p class="text-secondary small mb-2">Belum terdaftar sebagai santri TPQ Mushalla Al-Muttaqin?</p>
                <a href="{{ route('register') }}" class="btn btn-sm btn-tpq-gold w-100">
                    <i class='bx bx-user-plus'></i> Daftar Jadi Santri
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

    <!-- Toggle Password Visibility Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passInput = document.getElementById('loginPassword');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    if (passInput.type === 'password') {
                        passInput.type = 'text';
                        toggleIcon.className = 'bx bx-hide';
                    } else {
                        passInput.type = 'password';
                        toggleIcon.className = 'bx bx-show';
                    }
                });
            }
        });
    </script>
    <script src="{{ asset('assets/js/tpq-theme.js') }}"></script>
</body>
</html>
