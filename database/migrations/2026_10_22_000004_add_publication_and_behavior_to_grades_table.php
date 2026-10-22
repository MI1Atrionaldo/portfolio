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
        Schema::table('grades', function (Blueprint $table) {
            $table->boolean('is_published')->default(false)->after('catatan_ustadz');
            $table->timestamp('published_at')->nullable()->after('is_published');
            $table->string('kelakuan')->nullable()->default('Baik')->after('published_at');
            $table->string('kerajinan')->nullable()->default('Baik')->after('kelakuan');
            $table->string('kebersihan')->nullable()->default('Baik')->after('kerajinan');
            $table->string('wali_kelas')->nullable()->default('TRIO NALDO, A.Md.Kom')->after('kebersihan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn([
                'is_published',
                'published_at',
                'kelakuan',
                'kerajinan',
                'kebersihan',
                'wali_kelas',
            ]);
        });
    }
};
