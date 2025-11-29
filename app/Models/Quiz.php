<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'img', 'title', 'kind', 'class_name', 'description', 'final_mark', 'duration', 'date', 'teacher_id',
        'status', 'approved_by', 'approved_at', 'admin_seen', 'target_type', 'target_class_id', 'target_student_ids',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'target_student_ids' => 'array',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'quiz_student')->withTimestamps();
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

}
