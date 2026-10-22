<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        User::updateOrCreate(
            ['email' => 'admin@tpq-bks.sch.id'],
            [
                'name' => 'Ustadz Admin TPQ',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'student_id' => null,
            ]
        );

        // 2. Demo Santri Account linked to first student (Muhammad Al-Fatih Pratama)
        $firstStudent = Student::first();
        if ($firstStudent) {
            User::updateOrCreate(
                ['email' => 'santri@tpq-bks.sch.id'],
                [
                    'name' => $firstStudent->name,
                    'password' => Hash::make('santri123'),
                    'role' => 'santri',
                    'student_id' => $firstStudent->id,
                ]
            );
        }

        // 3. Seed Grades and Attendance for existing students if not already present
        $students = Student::all();
        foreach ($students as $student) {
            Grade::updateOrCreate(
                ['student_id' => $student->id],
                [
                    'semester' => 'Semester Ganjil 2026/2027',
                    // 8 Mata Pelajaran TPA / Iqro'
                    'tilawah_membaca' => rand(82, 96),
                    'menulis' => rand(80, 94),
                    'hafalan' => rand(85, 98),
                    'aqidah_akhlak' => rand(88, 98),
                    'fiqih' => rand(82, 95),
                    'ski' => rand(80, 94),
                    'praktek_ibadah' => rand(85, 96),
                    'didikan_subuh' => rand(85, 98),
                    // Pelajaran Lanjutan
                    'makharijul_huruf' => rand(82, 95),
                    'tajwid' => rand(80, 94),
                    'kelancaran_tartil' => rand(85, 96),
                    'hafalan_surat' => rand(85, 98),
                    'adab_akhlak' => rand(90, 98),
                    'capaian_hafalan' => $student->level === 'Tahfidz' 
                        ? 'Juz 30 (Surat An-Naba s/d Al-Infitar mutqin)' 
                        : ($student->level === 'Tahsin' ? 'Surat Ad-Dhuha s/d An-Nas & Kaidah Mad' : 'Iqro Jilid 4 & Surat Al-Fatihah, An-Nas'),
                    'catatan_ustadz' => 'Alhamdulillah perkembangan bacaan tartil dan adab santri menunjukkan semangat yang luar biasa.',
                ]
            );

            Attendance::firstOrCreate(
                ['student_id' => $student->id],
                [
                    'bulan' => 'Oktober 2026',
                    'hadir' => rand(20, 24),
                    'sakit' => rand(0, 2),
                    'izin' => rand(0, 1),
                    'alpa' => 0,
                ]
            );
        }
    }
}
