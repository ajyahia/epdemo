<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherSalary extends Model
{
    protected $fillable = [
        'teacher_id',
        'year',
        'month',
        'base_salary',
        'absence_deduction',
        'is_paid',
        'paid_at',
        'items', // الحقول الديناميكية (الوصف والقيمة)
        'category',
        'source',
        'type',
    ];

    protected $casts = [
        'items' => 'array',
        'is_paid' => 'boolean',
        'paid_at' => 'date',
        'base_salary' => 'integer',
        'absence_deduction' => 'integer',
    ];

    /**
     * المعلم المرتبط بالراتب
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
