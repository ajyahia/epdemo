<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeSalary extends Model
{
    protected $fillable = [
        'employee_id',
        'year',
        'month',
        'base_salary',
        'absence_deduction',
        'is_paid',
        'paid_at',
        'items',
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

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
