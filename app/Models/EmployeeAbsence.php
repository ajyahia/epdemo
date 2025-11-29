<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAbsence extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'is_present',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
