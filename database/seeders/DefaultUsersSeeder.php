<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1) Create default admin user (if not exists)
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'username' => 'admin',
                'password' => Hash::make('admin'),
            ]);
        }

        // 2) Get first school class (or create one if none exists)
        $schoolClass = SchoolClass::firstOrCreate(
            ['name' => 'فصل تجريبي'],
            [
                'number_of_seats' => 30,
                'taken_seats' => 0,
                'available_seats' => 30,
                'duration' => 'صباحي',
                'is_archived' => false,
            ]
        );

        // 3) Create default teacher record with credentials (if not exists)
        Teacher::firstOrCreate(
            ['username' => 'teacher'],
            [
                'name' => 'Default Teacher',
                'password' => 'teacher', // will be hashed by mutator
                'gender' => 'ذكر',
                'phone_number' => '0000000000',
                'subject' => 'Math',
                'duration' => 'صباحي',
                'school_class_id' => $schoolClass->id,
                'salary' => 5000,
                'permissions' => [
                    'quiz_create' => true,
                    'quiz_edit' => true,
                    'quiz_delete' => false,
                    'grade_edit' => false,
                    'grade_delete' => false,
                ],
            ]
        );
    }
}
