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
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('term'); // الاول أو الثاني
            $table->string('kind'); // شهري - سنوي - الترم الأول...
            $table->boolean('is_paid')->default(false); // حالة الدفع
            $table->date('paid_at')->nullable(); // تاريخ إنشاء الفاتورة

            $table->decimal('amount', 10, 2)->default(0);       // المبلغ الإجمالي
            $table->decimal('paid_amount', 10, 2)->default(0);  // المدفوع
            $table->decimal('remaining_amount', 10, 2)->default(0); // المتبقي

            $table->json('items'); // الحقول الديناميكية (الوصف والقيمة)
            // $table->boolean('is_archived')->default(false); // حالة الأرشفة
            // $table->date('archived_at')->nullable(); // تاريخ الأرشفة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_invoices');
    }
};
