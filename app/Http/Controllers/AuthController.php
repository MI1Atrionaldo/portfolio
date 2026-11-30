<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\User;
use App\Services\StudentPhotoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    /**
     * Show the unified login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('tpq.dashboard') 
                : redirect()->route('santri.portal');
        }

        return view('auth.login');
    }

    /**
     * Handle login authentication attempt for both Admin and Santri.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('tpq.dashboard')
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '! Anda berhasil masuk ke Dashboard Admin TPQ.');
            }

            return redirect()->route('santri.portal')
                ->with('success', 'Assalamu\'alaikum, ' . $user->name . '! Selamat datang di Portal Nilai & Kehadiran Santri.');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali.',
        ])->onlyInput('email');
    }

    /**
     * Show the student registration form.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('tpq.dashboard') 
                : redirect()->route('santri.portal');
        }

        return view('auth.register');
    }

    /**
     * Handle student registration ("Daftar Jadi Santri").
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'gender' => ['required', 'string', 'in:Laki-laki,Perempuan'],
            'level' => ['required', 'string', 'in:TPA,Quran,Al-Qur\'an,Tahsin,Tahfidz'],
            'phone' => ['nullable', 'string', 'max:25'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap santri wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau langsung login.',
            'gender.required' => 'Pilih jenis kelamin santri.',
            'level.required' => 'Pilih program bimbingan santri.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = StudentPhotoService::processAndStore($request->file('photo'));
        }

        // Generate next NIS format: TPQ-YYYY-XXX
        $nextId = (Student::max('id') ?? 0) + 1;
        $nis = 'TPQ-' . date('Y') . '-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);

        // 1. Create Student record
        $student = Student::create([
            'nis' => $nis,
            'name' => trim($data['name']),
            'gender' => $data['gender'],
            'level' => $data['level'],
            'class' => 'Kelas Baru (' . $data['level'] . ')',
            'join_date' => now()->toDateString(),
            'phone' => $data['phone'] ?? null,
            'guardian_name' => !empty($data['guardian_name']) ? trim($data['guardian_name']) : 'Wali dari ' . trim($data['name']),
            'status' => 'Aktif',
            'photo' => $photoPath,
        ]);

        // 2. Data nilai otomatis dikosongkan (null) dan kehadiran 0 untuk santri baru
        Grade::create([
            'student_id' => $student->id,
            'semester' => 'Semester Ganjil ' . date('Y') . '/' . (date('Y') + 1),
            'tilawah_membaca' => null,
            'menulis' => null,
            'hafalan' => null,
            'aqidah_akhlak' => null,
            'fiqih' => null,
            'ski' => null,
            'praktek_ibadah' => null,
            'didikan_subuh' => null,
            'makharijul_huruf' => null,
            'tajwid' => null,
            'kelancaran_tartil' => null,
            'hafalan_surat' => null,
            'adab_akhlak' => null,
            'capaian_hafalan' => null,
            'catatan_ustadz' => null,
            'is_published' => false,
            'kelakuan' => null,
            'kerajinan' => null,
            'kebersihan' => null,
            'wali_kelas' => null,
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'bulan' => Carbon::now()->translatedFormat('F Y'),
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
        ]);

        // 3. Create User account with role 'santri'
        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role' => 'santri',
            'student_id' => $student->id,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('santri.portal')
            ->with('success', 'Alhamdulillah! Pendaftaran santri baru atas nama ' . $student->name . ' (NIS: ' . $nis . ') berhasil. Selamat datang di portal santri!');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar (logout) dari portal TPQ.');
    }
}
