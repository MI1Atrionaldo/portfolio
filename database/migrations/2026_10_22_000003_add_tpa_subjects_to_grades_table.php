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
            // 8 Mata Pelajaran Kurikulum TPA / Iqro' TPQ Mushalla Al-Muttaqin
            $table->integer('tilawah_membaca')->nullable()->default(85)->after('semester');
            $table->integer('menulis')->nullable()->default(85)->after('tilawah_membaca');
            $table->integer('hafalan')->nullable()->default(88)->after('menulis');
            $table->integer('aqidah_akhlak')->nullable()->default(90)->after('hafalan');
            $table->integer('fiqih')->nullable()->default(85)->after('aqidah_akhlak');
            $table->integer('ski')->nullable()->default(85)->after('fiqih'); // Sejarah Kebudayaan Islam
            $table->integer('praktek_ibadah')->nullable()->default(88)->after('ski');
            $table->integer('didikan_subuh')->nullable()->default(90)->after('praktek_ibadah');

            // Make previous specific columns nullable for flexible multi-program support
            $table->integer('makharijul_huruf')->nullable()->change();
            $table->integer('tajwid')->nullable()->change();
            $table->integer('kelancaran_tartil')->nullable()->change();
            $table->integer('hafalan_surat')->nullable()->change();
            $table->integer('adab_akhlak')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn([
                'tilawah_membaca',
                'menulis',
                'hafalan',
                'aqidah_akhlak',
                'fiqih',
                'ski',
                'praktek_ibadah',
                'didikan_subuh',
            ]);
        });
    }
};
