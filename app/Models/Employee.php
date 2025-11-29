<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
            //     $table->string('name');
            // $table->string('job_title');
            // $table->string('duration');
            // $table->string('phone')->nullable();
            // $table->string('gender')->nullable();
            // $table->string('salary')->nullable();
            // // $table->date('hired_at')->nullable(); // Assuming you want to track when an employee was hired
            // $table->boolean('is_archived')->default(false);
            // $table->date('archived_at')->nullable();
            protected $fillable = [
                'name',
                'job_title',
                'duration',
                'phone',
                'gender',
                'salary',
                'is_archived',
                'archived_at',
            ];
    protected $casts = [
        'is_archived' => 'boolean',
        'archived_at' => 'date',
    ];

    public function salaries()
    {
        return $this->hasMany(\App\Models\EmployeeSalary::class);
    }
    public function absences()
    {
        return $this->hasMany(EmployeeAbsence::class);
    }

}
