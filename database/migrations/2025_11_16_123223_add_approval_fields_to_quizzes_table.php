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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('teacher_id');
            $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            // Store target information for approval
            $table->string('target_type')->nullable()->after('approved_at'); // 'student', 'group', 'class'
            $table->foreignId('target_class_id')->nullable()->after('target_type')->constrained('school_classes')->onDelete('set null');
            $table->json('target_student_ids')->nullable()->after('target_class_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropForeign(['target_class_id']);
            $table->dropColumn(['status', 'approved_by', 'approved_at', 'target_type', 'target_class_id', 'target_student_ids']);
        });
    }
};
