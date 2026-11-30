<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\DailyAttendance;
use App\Models\Grade;
use App\Models\Student;
use App\Services\StudentPhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TPQController extends Controller
{
    public function dashboard()
    {
        // Consolidated student counts in a single query for maximum speed
        $studentCounts = Student::selectRaw("
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'Aktif' THEN 1 END) as active,
            COUNT(CASE WHEN level = 'Tahfidz' THEN 1 END) as tahfidz,
            COUNT(CASE WHEN level = 'Tahsin' THEN 1 END) as tahsin,
            COUNT(CASE WHEN level = 'TPA' THEN 1 END) as tpa,
            COUNT(CASE WHEN level = 'Quran' OR level LIKE 'Al-Qur%' THEN 1 END) as quran,
            COUNT(CASE WHEN gender = 'Laki-laki' THEN 1 END) as male,
            COUNT(CASE WHEN gender = 'Perempuan' THEN 1 END) as female
        ")->first();

        $totalStudents = (int) ($studentCounts->total ?? 0);
        $activeStudents = (int) ($studentCounts->active ?? 0);
        $tahfidzStudents = (int) ($studentCounts->tahfidz ?? 0);
        $tahsinStudents = (int) ($studentCounts->tahsin ?? 0);
        $tpaStudents = (int) ($studentCounts->tpa ?? 0);
        $quranStudents = (int) ($studentCounts->quran ?? 0);
        $maleStudents = (int) ($studentCounts->male ?? 0);
        $femaleStudents = (int) ($studentCounts->female ?? 0);
        
        $newStudents = Student::orderByDesc('id')->take(6)->get();
        
        $levels = Student::selectRaw('level, count(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level')
            ->toArray();

        // Ensure default levels exist
        foreach (['TPA', 'Quran', 'Tahsin', 'Tahfidz'] as $lvl) {
            if (!isset($levels[$lvl])) {
                $levels[$lvl] = 0;
            }
        }

        $classes = Student::selectRaw('class, count(*) as total')
            ->whereNotNull('class')
            ->groupBy('class')
            ->pluck('total', 'class')
            ->toArray();

        $currentMonth = now('Asia/Jakarta')->month;
        $currentYear = now('Asia/Jakarta')->year;

        // Single query for SPP this month
        $sppStatsThisMonth = \App\Models\SppPayment::where('year', $currentYear)
            ->where('month', $currentMonth)
            ->where('status', 'Lunas')
            ->selectRaw('COUNT(*) as paid_count, COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        $sppPaidThisMonth = (int) ($sppStatsThisMonth->paid_count ?? 0);
        $sppCollectedThisMonth = (int) ($sppStatsThisMonth->total_amount ?? 0);
        $sppTargetThisMonth = $activeStudents * 15000;
        $generalCashBalance = \App\Models\CashTransaction::currentBalance();

        return view('tpq.dashboard', compact(
            'totalStudents', 
            'activeStudents', 
            'tahfidzStudents', 
            'tahsinStudents', 
            'tpaStudents',
            'quranStudents',
            'maleStudents',
            'femaleStudents',
            'newStudents', 
            'levels',
            'classes',
            'sppPaidThisMonth',
            'sppCollectedThisMonth',
            'sppTargetThisMonth',
            'generalCashBalance',
            'currentMonth',
            'currentYear'
        ));
    }

    public function students(Request $request)
    {
        $query = Student::query();

        if ($search = $request->input('search')) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('guardian_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%");
            });
        }

        if ($level = $request->input('level')) {
            if ($level === 'Quran' || $level === "Al-Qur'an") {
                $query->whereIn('level', ['Quran', "Al-Qur'an"]);
            } else {
                $query->where('level', $level);
            }
        }

        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $students = $query->orderBy('name')->paginate(10)->withQueryString();
        $totalCount = Student::count();
        $activeCount = Student::where('status', 'Aktif')->count();
        $allLevels = ['TPA', 'Quran', 'Tahsin', 'Tahfidz'];

        return view('tpq.students', compact('students', 'totalCount', 'activeCount', 'allLevels'));
    }

    public function create()
    {
        return view('tpq.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateStudent($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = StudentPhotoService::processAndStore($request->file('photo'));
        } else {
            unset($data['photo']);
        }

        $student = Student::create($data);

        // Data nilai otomatis dikosongkan (null) dan kehadiran 0 untuk santri baru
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
            'bulan' => now()->translatedFormat('F Y'),
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
        ]);

        return redirect()->route('tpq.students')->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load(['latestGrade', 'latestAttendance', 'grades', 'attendances']);
        $grade = $student->latestGrade;
        $attendance = $student->latestAttendance;

        $currentYear = now('Asia/Jakarta')->year;
        $studentSppPayments = $student->sppPayments()->where('year', $currentYear)->get()->keyBy('month');
        $sppPaidCount = $studentSppPayments->where('status', 'Lunas')->count();
        $recentSppHistory = $student->sppPayments()->orderByDesc('payment_date')->orderByDesc('id')->take(6)->get();

        return view('tpq.show', compact('student', 'grade', 'attendance', 'currentYear', 'studentSppPayments', 'sppPaidCount', 'recentSppHistory'));
    }

    public function edit(Student $student)
    {
        return view('tpq.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validateStudent($request, $student->id);

        if ($request->hasFile('photo')) {
            // Remove old photo if exists
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = StudentPhotoService::processAndStore($request->file('photo'));
        } else {
            // Jangan hapus foto lama jika user tidak memilih foto baru saat edit
            unset($data['photo']);
        }

        $student->update($data);

        return redirect()->route('tpq.students')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Admin: Update or upload student profile photo directly.
     */
    public function updatePhoto(Request $request, Student $student)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih file foto terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $photoPath = StudentPhotoService::processAndStore($request->file('photo'));
        $student->update(['photo' => $photoPath]);

        return back()->with('success', 'Foto profil santri ' . $student->name . ' berhasil diperbarui dengan latar biru resmi.');
    }

    public function destroy(Student $student)
    {
        try {
            $name = $student->name;
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }

            $student->delete();

            return redirect()->route('tpq.students')->with('success', "Data santri {$name} berhasil dihapus.");
        } catch (\Throwable $e) {
            return redirect()->route('tpq.students')->withErrors(['Gagal menghapus data santri: ' . $e->getMessage()]);
        }
    }

    /**
     * Fallback jika request DELETE dikirim ke /tpq/students tanpa parameter ID pada URL.
     */
    public function destroyFallback(Request $request)
    {
        $studentId = $request->input('student_id');
        if ($studentId) {
            $student = Student::find($studentId);
            if ($student) {
                return $this->destroy($student);
            }
        }
        return redirect()->route('tpq.students')->withErrors(['Pilih santri yang ingin dihapus terlebih dahulu.']);
    }

    /**
     * Admin: Update student grade / rapor.
     */
    public function updateGrade(Request $request, Student $student)
    {
        $validated = $request->validate([
            'semester' => ['required', 'string', 'max:100'],
            // 8 Mata Pelajaran TPA / Iqro'
            'tilawah_membaca' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'menulis' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'hafalan' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'aqidah_akhlak' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fiqih' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'ski' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'praktek_ibadah' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'didikan_subuh' => ['nullable', 'numeric', 'min:0', 'max:100'],
            // Subjek Lanjutan
            'makharijul_huruf' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tajwid' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'kelancaran_tartil' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'hafalan_surat' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'adab_akhlak' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'capaian_hafalan' => ['nullable', 'string', 'max:255'],
            'catatan_ustadz' => ['nullable', 'string', 'max:1000'],
            // Penilaian Sikap & Wali Kelas
            'kelakuan' => ['nullable', 'string', 'max:50'],
            'kerajinan' => ['nullable', 'string', 'max:50'],
            'kebersihan' => ['nullable', 'string', 'max:50'],
            'wali_kelas' => ['nullable', 'string', 'max:150'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Grade::updateOrCreate(
            ['student_id' => $student->id, 'semester' => $validated['semester']],
            $validated
        );

        return back()->with('success', 'Data nilai santri ' . $student->name . ' berhasil diperbarui.');
    }

    /**
     * Admin: Preview & Cetak Lapor Hasil Belajar (Rapor Santri).
     */
    public function rapor(Student $student)
    {
        $student->load(['latestGrade', 'latestAttendance']);
        $grade = $student->latestGrade;
        $attendance = $student->latestAttendance;

        return view('tpq.rapor_print', [
            'student' => $student,
            'grade' => $grade,
            'attendance' => $attendance,
            'isAdmin' => true,
        ]);
    }

    /**
     * Admin: Terbitkan / Tarik Publikasi Rapor untuk Santri.
     */
    public function togglePublishRapor(Request $request, Student $student)
    {
        $grade = $student->latestGrade;
        if (!$grade) {
            return back()->with('error', 'Nilai santri belum pernah diinput. Silakan input nilai terlebih dahulu sebelum menerbitkan.');
        }

        $newState = !$grade->is_published;
        $grade->update([
            'is_published' => $newState,
            'published_at' => $newState ? now() : null,
        ]);

        $message = $newState 
            ? 'Alhamdulillah, Rapor santri ' . $student->name . ' berhasil DITERBITKAN! Santri & orang tua sekarang dapat melihat serta mengunduh rapor.' 
            : 'Penerbitan rapor santri ' . $student->name . ' telah ditarik kembali (status: Draft). Santri belum bisa melihat rapor.';

        return back()->with('success', $message);
    }

    /**
     * Admin: Update student attendance recap.
     */
    public function updateAttendance(Request $request, Student $student)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'string', 'max:100'],
            'hadir' => ['required', 'integer', 'min:0'],
            'sakit' => ['required', 'integer', 'min:0'],
            'izin' => ['required', 'integer', 'min:0'],
            'alpa' => ['required', 'integer', 'min:0'],
        ]);

        Attendance::updateOrCreate(
            ['student_id' => $student->id, 'bulan' => $validated['bulan']],
            $validated
        );

        return back()->with('success', 'Rekap kehadiran santri ' . $student->name . ' berhasil diperbarui.');
    }

    /**
     * Admin: Update student program / level & class.
     */
    public function updateProgram(Request $request, Student $student)
    {
        $validated = $request->validate([
            'level' => ['required', 'string', 'in:TPA,Quran,Al-Qur\'an,Tahsin,Tahfidz'],
            'class' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'in:Aktif,Tidak Aktif,Lulus'],
        ]);

        $student->update($validated);

        return back()->with('success', 'Program bimbingan & status santri ' . $student->name . ' berhasil diperbarui.');
    }

    protected function validateStudent(Request $request, ?int $studentId = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:students,nis' . ($studentId ? ",$studentId" : '')],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:20'],
            'birthdate' => ['nullable', 'date'],
            'join_date' => ['nullable', 'date'],
            'level' => ['required', 'string', 'max:50'],
            'class' => ['nullable', 'string', 'max:50'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);
    }

    /**
     * Admin: Tampilkan Kartu Tanda Santri & QR Kehadiran untuk 1 santri.
     */
    public function studentCard(Student $student)
    {
        return view('tpq.attendance.card', [
            'students' => collect([$student]),
            'single' => true,
            'title' => 'Kartu Santri & QR Kehadiran • ' . $student->name,
        ]);
    }

    /**
     * Admin: Cetak Massal Seluruh Kartu Santri & QR Kehadiran.
     */
    public function allCards(Request $request)
    {
        $query = Student::where('status', 'Aktif');
        if ($level = $request->input('level')) {
            $query->where('level', $level);
        }
        $students = $query->orderBy('name')->get();

        return view('tpq.attendance.card', [
            'students' => $students,
            'single' => false,
            'title' => 'Cetak Seluruh Kartu Santri & QR Kehadiran',
        ]);
    }

    /**
     * Admin: Halaman Scanner Kamera QR Code Kehadiran Santri.
     */
    public function attendanceScanner()
    {
        $today = now('Asia/Jakarta')->toDateString();
        $totalStudents = Student::where('status', 'Aktif')->count();
        $todayAttendances = DailyAttendance::with('student')
            ->whereDate('attendance_date', $today)
            ->orderByDesc('scanned_at')
            ->get();
        $attendedCount = $todayAttendances->count();

        return view('tpq.attendance.scanner', compact('totalStudents', 'todayAttendances', 'attendedCount'));
    }

    /**
     * Admin: Proses AJAX Scan QR Code / Input NIS Kehadiran Santri.
     */
    public function processScan(Request $request)
    {
        $raw = trim($request->input('qr_code') ?? $request->input('nis') ?? '');
        if (!$raw) {
            return response()->json([
                'success' => false,
                'message' => 'Kode QR atau NIS santri tidak boleh kosong.'
            ], 422);
        }

        // Parse token if format is TPQ-SANTRI:NIS or raw NIS
        $nis = $raw;
        if (str_starts_with($raw, 'TPQ-SANTRI:')) {
            $nis = substr($raw, strlen('TPQ-SANTRI:'));
        } elseif (str_starts_with($raw, 'TPQ:NIS:')) {
            $nis = substr($raw, strlen('TPQ:NIS:'));
        }

        $student = Student::where('nis', $nis)
            ->orWhere('id', is_numeric($raw) ? (int)$raw : 0)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Santri dengan QR Code / NIS "' . htmlspecialchars($raw) . '" tidak ditemukan.'
            ], 404);
        }

        $today = now('Asia/Jakarta')->toDateString();
        $existing = DailyAttendance::where('student_id', $student->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existing) {
            $formattedExistingTime = $existing->scanned_at ? $existing->scanned_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-';
            return response()->json([
                'success' => false,
                'already_scanned' => true,
                'message' => 'Ananda ' . $student->name . ' SUDAH tercatat hadir hari ini pada pukul ' . $formattedExistingTime . '.',
                'student' => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nis' => $student->nis,
                    'level' => $student->level,
                    'class' => $student->class ?? 'Kelas 1',
                    'photo' => $student->photo_url ?? asset('assets/images/avatars/avatar-1.png'),
                    'time' => $formattedExistingTime,
                ]
            ]);
        }

        // Record Daily Attendance
        $currentTime = now('Asia/Jakarta');
        $attendance = DailyAttendance::create([
            'student_id' => $student->id,
            'attendance_date' => $today,
            'scanned_at' => $currentTime,
            'status' => 'hadir',
            'method' => $request->input('method', 'qr_scan'),
            'notes' => $request->input('notes'),
        ]);

        // Automatically increment monthly attendance
        $currentMonth = $currentTime->translatedFormat('F Y');
        $monthlyRecap = Attendance::firstOrCreate(
            ['student_id' => $student->id, 'bulan' => $currentMonth],
            ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0]
        );
        $monthlyRecap->increment('hadir');

        $formattedTime = $attendance->scanned_at ? $attendance->scanned_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-';

        return response()->json([
            'success' => true,
            'message' => 'Alhamdulillah, kehadiran ananda ' . $student->name . ' berhasil dicatat!',
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'nis' => $student->nis,
                'level' => $student->level,
                'class' => $student->class ?? 'Kelas 1',
                'photo' => $student->photo_url ?? asset('assets/images/avatars/avatar-1.png'),
                'time' => $formattedTime,
            ],
            'total_today' => DailyAttendance::whereDate('attendance_date', $today)->count(),
        ]);
    }

    /**
     * Admin: API Ambil Log Kehadiran Hari Ini (JSON).
     */
    public function todayLogs()
    {
        $today = now('Asia/Jakarta')->toDateString();
        $logs = DailyAttendance::with('student')
            ->whereDate('attendance_date', $today)
            ->orderByDesc('scanned_at')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'name' => $log->student?->name ?? 'Santri',
                    'nis' => $log->student?->nis ?? '-',
                    'level' => $log->student?->level ?? '-',
                    'class' => $log->student?->class ?? 'Kelas 1',
                    'photo' => $log->student?->photo_url ?? asset('assets/images/avatars/avatar-1.png'),
                    'time' => $log->scanned_at ? $log->scanned_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-',
                    'status' => $log->status,
                ];
            });

        return response()->json([
            'success' => true,
            'logs' => $logs,
            'count' => $logs->count(),
        ]);
    }
}
