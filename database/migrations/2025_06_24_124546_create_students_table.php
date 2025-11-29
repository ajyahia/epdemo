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
        Schema::create('students', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('name');
            $table->string('img')->nullable();
            $table->string('gender');
            $table->date('birthdate')->nullable();
            $table->string('father_phone')->nullable();
            $table->string('alt_father_phone')->nullable();
            $table->string('address')->nullable();
            $table->date('submission_date')->default(now());
            $table->string('duration');
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes');
            $table->foreignId('bus_id')->nullable()->constrained('buses')->onDelete('set null');
            $table->boolean('is_eligible');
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
        Schema::dropIfExists('students');
    }
};
