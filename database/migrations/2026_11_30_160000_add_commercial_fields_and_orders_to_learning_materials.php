<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah field e-commerce & modul PDF ke tabel learning_materials
        Schema::table('learning_materials', function (Blueprint $table) {
            $table->unsignedInteger('price')->default(0)->after('color_theme');
            $table->unsignedInteger('promo_price')->nullable()->after('price');
            $table->boolean('is_for_sale')->default(false)->after('promo_price');
            $table->boolean('is_free_for_santri')->default(true)->after('is_for_sale');
            $table->string('cover_image')->nullable()->after('is_free_for_santri');
            $table->unsignedInteger('total_pages')->nullable()->after('cover_image');
            $table->unsignedInteger('download_count')->default(0)->after('total_pages');
        });

        // 2. Buat tabel pesanan modul/soal PDF untuk pengunjung umum
        Schema::create('material_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('learning_material_id')->constrained('learning_materials')->onDelete('cascade');
            $table->string('buyer_name');
            $table->string('buyer_phone', 30);
            $table->string('buyer_email')->nullable();
            $table->unsignedInteger('amount')->default(0);
            $table->string('payment_status', 20)->default('pending'); // 'pending', 'paid', 'rejected'
            $table->string('access_token', 64)->unique();
            $table->string('proof_payment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['payment_status', 'access_token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_orders');

        Schema::table('learning_materials', function (Blueprint $table) {
            $table->dropColumn([
                'price',
                'promo_price',
                'is_for_sale',
                'is_free_for_santri',
                'cover_image',
                'total_pages',
                'download_count',
            ]);
        });
    }
};
