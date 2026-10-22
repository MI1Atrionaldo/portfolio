<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TPQController extends Controller
{
    public function dashboard()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'Aktif')->count();
        $tahfidzStudents = Student::where('level', 'Tahfidz')->count();
        $tahsinStudents = Student::where('level', 'Tahsin')->count();
        $tpaStudents = Student::where('level', 'TPA')->count();
        $maleStudents = Student::where('gender', 'Laki-laki')->count();
        $femaleStudents = Student::where('gender', 'Perempuan')->count();
        
        $newStudents = Student::orderByDesc('id')->take(6)->get();
        
        $levels = Student::selectRaw('level, count(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level')
            ->toArray();

        // Ensure default levels exist
        foreach (['TPA', 'Tahsin', 'Tahfidz'] as $lvl) {
            if (!isset($levels[$lvl])) {
                $levels[$lvl] = 0;
            }
        }

        $classes = Student::selectRaw('class, count(*) as total')
            ->whereNotNull('class')
            ->groupBy('class')
            ->pluck('total', 'class')
            ->toArray();

        return view('tpq.dashboard', compact(
            'totalStudents', 
            'activeStudents', 
            'tahfidzStudents', 
            'tahsinStudents', 
            'tpaStudents',
            'maleStudents',
            'femaleStudents',
            'newStudents', 
            'levels',
            'classes'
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
            $query->where('level', $level);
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
        $allLevels = ['TPA', 'Tahsin', 'Tahfidz'];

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
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student = Student::create($data);

        // Seed initial grade and attendance for new student
        Grade::create([
            'student_id' => $student->id,
            'semester' => 'Semester Ganjil ' . date('Y') . '/' . (date('Y') + 1),
            'tilawah_membaca' => 85,
            'menulis' => 85,
            'hafalan' => 88,
            'aqidah_akhlak' => 90,
            'fiqih' => 85,
            'ski' => 85,
            'praktek_ibadah' => 88,
            'didikan_subuh' => 90,
            'makharijul_huruf' => 85,
            'tajwid' => 85,
            'kelancaran_tartil' => 85,
            'hafalan_surat' => 88,
            'adab_akhlak' => 90,
            'capaian_hafalan' => 'Santri Baru Terdaftar',
            'catatan_ustadz' => 'Alhamdulillah telah terdaftar di TPQ Mushalla Al-Muttaqin.',
        ]);

        Attendance::create([
            'student_id' => $student->id,
            'bulan' => now()->translatedFormat('F Y'),
            'hadir' => 1,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
        ]);

        return redirect()->route('tpq.students')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load(['latestGrade', 'latestAttendance', 'grades', 'attendances']);
        $grade = $student->latestGrade;
        $attendance = $student->latestAttendance;

        return view('tpq.show', compact('student', 'grade', 'attendance'));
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
            $data['photo'] = $request->file('photo')->store('students', 'public');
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

        $photoPath = $request->file('photo')->store('students', 'public');
        $student->update(['photo' => $photoPath]);

        return back()->with('success', 'Foto profil santri ' . $student->name . ' berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('tpq.students')->with('success', 'Data siswa berhasil dihapus.');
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
            'level' => ['required', 'string', 'in:TPA,Tahsin,Tahfidz'],
            'class' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'in:Aktif,Tidak Aktif,Lulus'],
        ]);

        $student->update($validated);

        return back()->with('success', 'Program bimbingan & status santri ' . $student->name . ' berhasil diperbarui.');
    }

    protected function validateStudent(Request $request, int $studentId = null): array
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
}
