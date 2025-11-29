<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAbsence extends Model
{

    protected $fillable = ['teacher_id', 'date', 'is_present'];

    public function absences()
    {
        return $this->hasMany(TeacherAbsence::class);
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

}
