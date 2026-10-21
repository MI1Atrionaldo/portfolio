<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('semester')->default('Semester Ganjil ' . date('Y'));
            $table->integer('makharijul_huruf')->default(85);
            $table->integer('tajwid')->default(85);
            $table->integer('kelancaran_tartil')->default(88);
            $table->integer('hafalan_surat')->default(90);
            $table->integer('adab_akhlak')->default(95);
            $table->string('capaian_hafalan')->default('Juz 30 (Surat An-Naba s/d An-Nas)');
            $table->text('catatan_ustadz')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('bulan')->default(date('F Y'));
            $table->integer('hadir')->default(22);
            $table->integer('sakit')->default(1);
            $table->integer('izin')->default(1);
            $table->integer('alpa')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('grades');
    }
};
