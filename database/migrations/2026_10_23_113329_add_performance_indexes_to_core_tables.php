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
        // 1. Indexes on students table for fast filtering and sorting
        Schema::table('students', function (Blueprint $table) {
            $table->index(['status', 'level'], 'students_status_level_idx');
            $table->index('name', 'students_name_idx');
        });

        // 2. Indexes on spp_payments table for instant status/month/year aggregation
        Schema::table('spp_payments', function (Blueprint $table) {
            $table->index(['status', 'year', 'month'], 'spp_status_year_month_idx');
            $table->index('payment_date', 'spp_payment_date_idx');
        });

        // 3. Indexes on cash_transactions table for category and type grouping
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->index(['type', 'category'], 'cash_type_category_idx');
        });

        // 4. Indexes on grades table for published rapor queries
        Schema::table('grades', function (Blueprint $table) {
            $table->index(['student_id', 'is_published'], 'grades_student_published_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_status_level_idx');
            $table->dropIndex('students_name_idx');
        });

        Schema::table('spp_payments', function (Blueprint $table) {
            $table->dropIndex('spp_status_year_month_idx');
            $table->dropIndex('spp_payment_date_idx');
        });

        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->dropIndex('cash_type_category_idx');
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropIndex('grades_student_published_idx');
        });
    }
};
