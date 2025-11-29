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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('img')->nullable();
            $table->string('name');
            $table->string('gender');
            $table->date('birthdate')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('education')->nullable();
            $table->string('address')->nullable();
            $table->date('hiring_date')->default(now());
            $table->string('subject')->nullable();
            $table->string('duration');
            $table->foreignId('school_class_id')->constrained('school_classes');
            $table->integer('salary');
            $table->boolean('is_archived')->default(false);
            $table->date('archived_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
