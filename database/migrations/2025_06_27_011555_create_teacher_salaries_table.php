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
        Schema::create('teacher_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->year('year');
            $table->string('month'); // 1 to 12
            $table->string('base_salary');
            $table->string('absence_deduction')->nullable()->default(0);
            $table->boolean('is_paid')->default(false);
            $table->date('paid_at')->nullable();
            $table->json('items'); // الحقول الديناميكية (الوصف والقيمة)

            $table->timestamps();

            $table->unique(['teacher_id', 'year', 'month']);
        }); // ← هنا كان ناقص القوس ده
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_salaries');
    }
};
