<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Teacher extends Authenticatable
{

    protected $fillable = [
        'name',
        'username',
        'password',
        'permissions',
        'img',
        'gender',
        'birthdate',
        'phone_number',
        'education',
        'address',
        'hiring_date',
        'subject',
        'duration',
        'school_class_id',
        'salary',
        'is_archived',
        'archived_at'
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    protected $hidden = [
        'password',
        'remember_token',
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

    /**
     * Set the password attribute, hashing it before saving.
     *
     * @param  string  $value
     * @return void
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
    public function academyClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
    public function absences()
    {
        return $this->hasMany(\App\Models\TeacherAbsence::class);
    }
    public function salaries()
    {
        return $this->hasMany(TeacherSalary::class);
    }


    // حساب عدد أيام الغياب لشهر وسنة محددة
    public function absenceDaysForMonth($year, $month)
    {
        return $this->absences()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();
    }

    // حساب الخصم بناءً على الراتب وعدد أيام الغياب
    public function absenceDeduction($year, $month)
    {
        $daysInMonth = now()->setDate($year, $month, 1)->daysInMonth;
        $absences = $this->absenceDaysForMonth($year, $month);
        return round(($this->salary / $daysInMonth) * $absences);
    }
}
