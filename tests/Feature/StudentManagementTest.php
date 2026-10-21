<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_student(): void
    {
        $response = $this->post(route('tpq.students.store'), [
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
    }
}
