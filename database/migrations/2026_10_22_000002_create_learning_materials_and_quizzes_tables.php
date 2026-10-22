<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Learning Materials Table (Materi & Media Pembelajaran)
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // 'Tahsin/Tajwid', 'Tahfidz/Juz Amma', 'Fiqih/Ibadah', 'Kisah Islami', 'Adab & Doa'
            $table->string('level')->default('Semua'); // 'Semua', 'TPA', 'Tahsin', 'Tahfidz'
            $table->text('summary');
            $table->longText('content')->nullable();
            $table->string('media_type')->default('article'); // 'article', 'document', 'image', 'video_link', 'audio'
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->string('badge_icon')->default('bx-book-open');
            $table->string('color_theme')->default('emerald'); // 'emerald', 'gold', 'sky', 'rose', 'purple'
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Quizzes Table (Latihan Soal & Kuis Ceria Santri)
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->nullable()->constrained('learning_materials')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('level')->default('Semua');
            $table->unsignedInteger('reward_stars')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Quiz Questions Table (Daftar Pertanyaan Pilihan Ganda)
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
            $table->text('question');
            $table->text('arabic_text')->nullable();
            $table->text('explanation')->nullable();
            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d')->nullable();
            $table->string('correct_answer', 2); // 'A', 'B', 'C', 'D'
            $table->unsignedInteger('points')->default(25);
            $table->unsignedInteger('order_num')->default(1);
            $table->timestamps();
        });

        // 4. Student Quiz Attempts Table (Riwayat Nilai & Bintang Santri)
        Schema::create('student_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
            $table->unsignedInteger('score')->default(0); // 0 - 100
            $table->unsignedTinyInteger('stars_earned')->default(0); // 1, 2, or 3
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_quiz_attempts');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('learning_materials');
    }
};
