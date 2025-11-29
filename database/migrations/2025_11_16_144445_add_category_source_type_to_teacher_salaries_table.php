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
        Schema::table('teacher_salaries', function (Blueprint $table) {
            $table->string('category')->nullable()->default('teacher_salary')->after('items');
            $table->string('source')->default('teacher_salary')->after('category');
            $table->string('type')->default('outcome')->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_salaries', function (Blueprint $table) {
            $table->dropColumn(['category', 'source', 'type']);
        });
    }
};
