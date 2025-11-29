<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAbsence extends Model
{
    protected $fillable = ['student_id', 'date', 'is_present'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
