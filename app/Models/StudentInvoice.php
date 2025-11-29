<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentInvoice extends Model
{
    protected $fillable = [
        'student_id',
        'term',
        'kind',
        'amount',
        'paid_amount',
        'remaining_amount',
        'created_at',
        'is_paid',
        'paid_at',
        'items',
        'category',
        'source',
        'type',
    ];

    protected $casts = [
        'items' => 'array',
        'amount' => 'integer',
        'paid_amount' => 'integer',
        'remaining_amount' => 'integer',
        'paid_at' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
