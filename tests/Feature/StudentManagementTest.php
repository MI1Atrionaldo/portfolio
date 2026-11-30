<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_student(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('tpq.students.store'), [
            'nis' => '1001',
            'name' => 'Amirullah',
            'gender' => 'Laki-laki',
            'birthdate' => '2015-03-10',
            'join_date' => '2024-01-01',
            'level' => 'Tahfidz',
            'class' => 'Kelas 1',
            'guardian_name' => 'Bapak Hasan',
            'phone' => '08123456789',
            'address' => 'Jl. Melati No. 12',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('tpq.students'));
        $this->assertDatabaseHas('students', [
            'nis' => '1001',
            'name' => 'Amirullah',
        ]);

        $student = Student::where('nis', '1001')->first();
        $grade = $student->latestGrade;
        $attendance = $student->latestAttendance;

        // Assert grades are automatically empty (null) for new students
        $this->assertNull($grade->tilawah_membaca);
        $this->assertNull($grade->menulis);
        $this->assertNull($grade->hafalan);
        $this->assertNull($grade->aqidah_akhlak);
        $this->assertNull($grade->fiqih);
        $this->assertNull($grade->ski);
        $this->assertNull($grade->praktek_ibadah);
        $this->assertNull($grade->didikan_subuh);

        // Assert attendance starts with 0
        $this->assertEquals(0, $attendance->hadir);
        $this->assertEquals(0, $attendance->sakit);
        $this->assertEquals(0, $attendance->izin);
        $this->assertEquals(0, $attendance->alpa);
    }

    public function test_user_can_create_and_update_student_with_quran_program(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('tpq.students.store'), [
            'nis' => '1002',
            'name' => 'Fatimah Az-Zahra',
            'gender' => 'Perempuan',
            'level' => 'Quran',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('tpq.students'));
        $this->assertDatabaseHas('students', [
            'nis' => '1002',
            'level' => 'Quran',
        ]);

        $student = Student::where('nis', '1002')->first();

        // Update program via modal route
        $updateResponse = $this->actingAs($admin)->post(route('tpq.students.program', $student), [
            'level' => 'Quran',
            'class' => 'Kelas Al-Qur\'an 1',
            'status' => 'Aktif',
        ]);

        $updateResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'level' => 'Quran',
            'class' => 'Kelas Al-Qur\'an 1',
        ]);
    }
}
