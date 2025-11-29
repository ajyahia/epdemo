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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('img')->nullable();
            $table->string('title');
            $table->string('kind'); // individual | group | class
            $table->string('class_name')->nullable();
            $table->text('description')->nullable();
            $table->string('final_mark');
            $table->string('duration'); // e.g., 'صباحي' | 'مسائي'
            $table->date('date')->nullable(); // The date of the quiz
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
