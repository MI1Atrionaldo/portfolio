<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('spp_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('invoice_number', 50)->unique();
            $table->unsignedTinyInteger('month'); // 1 - 12
            $table->unsignedSmallInteger('year'); // contoh 2026
            $table->integer('amount')->default(15000); // Rp 15.000 per anak / bulan
            $table->string('status', 20)->default('Lunas'); // Lunas, Belum Lunas, Gratis
            $table->date('payment_date')->nullable();
            $table->string('payment_method', 30)->default('Tunai'); // Tunai, Transfer Bank, QRIS
            $table->string('receiver_name', 100)->nullable(); // Nama admin / ustadz penerima
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'month', 'year']);
            $table->index(['year', 'month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spp_payments');
    }
};
