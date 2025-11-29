<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = ['driver_name', 'number_of_seats', 'taken_seats', 'available_seats', 'duration', 'is_archived', 'archived_at'];

    public function students() {
        return $this->hasMany(Student::class);
    }
}
