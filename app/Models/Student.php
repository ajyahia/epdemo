<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
        protected $fillable = [
        'name',
        'img',
        'gender',
        'birthdate',
        'father_phone',
        'alt_father_phone',
        'address',
        'submission_date',
        'duration',
        'school_class_id',
        'bus_id',
        'is_eligible',
        'is_archived',
        'archived_at',
    ];
    protected $casts = [
        'birthdate' => 'date:Y-m-d',
        'submission_date' => 'date:Y-m-d',
    ];

    /**
     * Set the gender attribute, normalizing it before saving.
     *
     * @param  string  $value
     * @return void
     */
    public function setGenderAttribute($value)
    {
        if (function_exists('normalizeGender')) {
            $this->attributes['gender'] = normalizeGender($value) ?? $value;
        } else {
            // Fallback if helper function is not loaded
            $this->attributes['gender'] = $value;
        }
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_student')->withTimestamps();
    }
    public function absences()
    {
        return $this->hasMany(StudentAbsence::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
    public function studentInvoices()
    {
        return $this->hasMany(StudentInvoice::class);
    }

}
