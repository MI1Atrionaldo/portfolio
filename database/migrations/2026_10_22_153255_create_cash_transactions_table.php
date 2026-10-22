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
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 50)->unique();
            $table->string('type', 20); // 'masuk' (pemasukan/saldo awal) atau 'keluar' (pengeluaran/beli barang)
            $table->string('category', 100); // Saldo Awal, Infaq, Pengadaan Buku, ATK, Honor, dll
            $table->unsignedBigInteger('amount'); // Nominal uang dalam Rupiah
            $table->date('transaction_date');
            $table->text('description'); // Keterangan transaksi
            $table->string('receipt_photo', 255)->nullable(); // Foto nota/struk belanja (opsional)
            $table->string('pic_name', 150)->nullable(); // Penanggung jawab / Toko / Donatur
            $table->string('recorded_by', 150)->nullable(); // Admin pencatat
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'transaction_date']);
            $table->index('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
