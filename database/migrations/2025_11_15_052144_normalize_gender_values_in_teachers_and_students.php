<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Normalizes all gender values in teachers and students tables:
     * - Converts "انثى" (without hamza) to "أنثى" (with hamza)
     * - Converts "انثي" (without hamza) to "أنثى" (with hamza)
     */
    public function up(): void
    {
        // Update teachers table
        DB::table('teachers')
            ->whereIn('gender', ['انثى', 'انثي'])
            ->update(['gender' => 'أنثى']);

        // Update students table
        DB::table('students')
            ->whereIn('gender', ['انثى', 'انثي'])
            ->update(['gender' => 'أنثى']);
    }

    /**
     * Reverse the migrations.
     * 
     * Note: This cannot be fully reversed as we don't know which records
     * originally had "انثى" vs "أنثى". We'll convert all "أنثى" back to "انثى".
     */
    public function down(): void
    {
        // Revert teachers table (approximate - may not be exact)
        DB::table('teachers')
            ->where('gender', 'أنثى')
            ->update(['gender' => 'انثى']);

        // Revert students table (approximate - may not be exact)
        DB::table('students')
            ->where('gender', 'أنثى')
            ->update(['gender' => 'انثى']);
    }
};
