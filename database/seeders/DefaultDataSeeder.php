<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Bus;

class DefaultDataSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Admin user is created in DefaultUsersSeeder to avoid duplicates
        
        // ✅ Classes (عدد المقاعد 30)
        for ($i = 1; $i <= 4; $i++) {
            SchoolClass::firstOrCreate(
                ['name' => "فصل تجريبي $i"],
                [
                    'number_of_seats' => 30,
                    'taken_seats'     => 0,
                    'available_seats' => 30,
                    'duration'        => $i % 2 == 0 ? 'مسائي' : 'صباحي',
                    'is_archived'     => $i == 4,
                    'archived_at'     => $i == 4 ? now() : null,
                ]
            );
        }

        // ✅ Teachers (2 صباحي + 1 مسائي + 1 مؤرشف)
        Teacher::firstOrCreate(
            ['name' => 'أحمد محمد'],
            [
                'gender'          => 'ذكر',
                'duration'        => 'صباحي',
                'school_class_id' => 1,
                'salary'          => 5000,
            ]
        );
        Teacher::firstOrCreate(
            ['name' => 'محمود علي'],
            [
                'gender'          => 'ذكر',
                'duration'        => 'صباحي',
                'school_class_id' => 2,
                'salary'          => 4800,
            ]
        );
        Teacher::firstOrCreate(
            ['name' => 'سعيد حسن'],
            [
                'gender'          => 'ذكر',
                'duration'        => 'مسائي',
                'school_class_id' => 3,
                'salary'          => 4700,
            ]
        );
        Teacher::firstOrCreate(
            ['name' => 'جمال إبراهيم'],
            [
                'gender'          => 'ذكر',
                'duration'        => 'مسائي',
                'school_class_id' => 4,
                'salary'          => 4500,
                'is_archived'     => true,
                'archived_at'     => now(),
            ]
        );

        // ✅ Buses (4 باصات)
        for ($i = 1; $i <= 4; $i++) {
            Bus::firstOrCreate(
                ['driver_name' => "سائق $i"],
                [
                    'number_of_seats' => 20,
                    'taken_seats'     => 0,
                    'available_seats' => 20,
                    'duration'        => $i % 2 == 0 ? 'مسائي' : 'صباحي',
                ]
            );
        }

        // ✅ Students (مع تحديث مقاعد الفصول والباصات)
        $students = [
            ['name' => 'محمد أحمد',    'gender' => 'ذكر', 'duration' => 'صباحي', 'school_class_id' => 1, 'bus_id' => 1, 'is_eligible' => true],
            ['name' => 'علي محمود',    'gender' => 'ذكر', 'duration' => 'صباحي', 'school_class_id' => 2, 'bus_id' => 1, 'is_eligible' => true],
            ['name' => 'يوسف سعيد',    'gender' => 'ذكر', 'duration' => 'مسائي', 'school_class_id' => 3, 'bus_id' => 2, 'is_eligible' => true],
            ['name' => 'إبراهيم جمال', 'gender' => 'ذكر', 'duration' => 'مسائي', 'school_class_id' => 4, 'bus_id' => 2, 'is_eligible' => false, 'is_archived' => true, 'archived_at' => now()],
        ];

        foreach ($students as $data) {
            $name = $data['name'];
            unset($data['name']);
            
            $student = Student::firstOrCreate(
                ['name' => $name],
                $data
            );

            // 🔹 تحديث الفصل (فقط إذا كان الطالب جديد)
            if ($student->wasRecentlyCreated) {
                $class = SchoolClass::find($student->school_class_id);
                if ($class) {
                    $class->increment('taken_seats');
                    $class->decrement('available_seats');
                }

                // 🔹 تحديث الباص (فقط إذا كان الطالب جديد)
                $bus = Bus::find($student->bus_id);
                if ($bus) {
                    $bus->increment('taken_seats');
                    $bus->decrement('available_seats');
                }
            }
        }
    }
}
