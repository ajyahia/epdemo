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
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('driver_name');
            $table->integer('number_of_seats');
            $table->integer('taken_seats')->nullable();
            $table->integer('available_seats')->nullable();
            $table->string('duration');
            $table->boolean('is_archived')->default(false);
            $table->date('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
