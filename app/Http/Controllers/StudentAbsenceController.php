<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentAbsence;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentAbsenceController extends Controller
{
    // عرض واجهة تسجيل الغياب
    public function index(Request $request)
    {
        $classId   = $request->input('class_id');
        $date      = $request->input('date', now()->toDateString());
        $activeTab = $request->input('duration', 'صباحي');

        $students = collect();
        $alreadyTaken = false;

        // ✅ حالة: عرض كل الحاضرين / الغائبين في اليوم المحدد
        if ($classId === '__present__' || $classId === '__absent__') {
            $students = Student::where('duration', $activeTab)
                ->where('is_archived', 0)
                ->with(['absences' => function ($q) use ($date) {
                    $q->whereDate('date', $date);
                }])
                ->orderBy('name', 'asc')
                ->orderBy('id', 'asc') // ✅ ترتيب ثابت إضافي
                ->get();

            $students = $students->filter(function ($student) use ($classId) {
                $absence = $student->absences->first();
                if (!$absence) {
                    return false;
                }
                return $classId === '__present__'
                    ? (bool) $absence->is_present
                    : !(bool) $absence->is_present;
            })->values();

            $alreadyTaken = false;

        } elseif ($classId) {
            // 🟢 حالة: اختيار فصل + تاريخ
            $students = Student::where('school_class_id', $classId)
                ->where('duration', $activeTab)
                ->where('is_archived', 0)
                ->with(['absences' => function ($q) use ($date) {
                    $q->whereDate('date', $date);
                }])
                ->orderBy('name', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $alreadyTaken = StudentAbsence::whereIn('student_id', $students->pluck('id'))
                ->whereDate('date', $date)
                ->exists();

        } elseif ($request->filled('date')) {
            // 🟡 حالة: اختيار تاريخ فقط
            $students = Student::where('duration', $activeTab)
                ->where('is_archived', 0)
                ->with(['absences' => function ($q) use ($date) {
                    $q->whereDate('date', $date);
                }])
                ->orderBy('school_class_id', 'asc')
                ->orderBy('name', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $alreadyTaken = false;
        }

        // ✅ ترتيب الفصول أبجديًا أيضًا
        $classes = SchoolClass::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('duration');

        $classesWithAttendance = StudentAbsence::whereDate('date', $date)
            ->whereHas('student', function ($q) use ($activeTab) {
                $q->where('duration', $activeTab)
                    ->where('is_archived', 0);
            })
            ->with(['student:id,school_class_id'])
            ->get()
            ->pluck('student.school_class_id')
            ->unique()
            ->values();

        return view('student-absence.index', [
            'classes'               => $classes,
            'students'              => $students,
            'selectedClassId'       => $classId,
            'date'                  => $date,
            'activeTab'             => $activeTab,
            'alreadyTaken'          => $alreadyTaken,
            'classesWithAttendance' => $classesWithAttendance,
        ]);
    }

    // حفظ الغياب اليومي
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'students' => 'required|array',
        ]);

        $date = $request->date;
        $updated = false;

        foreach ($request->students as $studentId => $data) {
            $isPresent = filter_var($data['is_present'], FILTER_VALIDATE_BOOLEAN);

            $existing = StudentAbsence::where('student_id', $studentId)
                ->whereDate('date', $date)
                ->first();

            if ($existing) {
                if ((bool)$existing->is_present !== $isPresent) {
                    $existing->update(['is_present' => $isPresent]);
                    $updated = true;
                }
            } else {
                StudentAbsence::create([
                    'student_id' => $studentId,
                    'date' => $date,
                    'is_present' => $isPresent,
                ]);
                $updated = true;
            }
        }

        $message = $updated ? 'absence_stored' : 'no_changes';
        return redirect()->route('student-absence.index', [
            'class_id' => $request->query('class_id'),
            'duration' => $request->query('duration'),
            'date' => $date,
        ])->with($message, true);
    }

    // عرض الغياب الشهري
    public function monthly(Request $request)
    {
        $year = $request->input('year', now()->year);
        $classId = $request->input('class_id');
        $students = collect();

        if ($classId) {
            $students = Student::where('school_class_id', $classId)
                ->where('is_archived', 0)
                ->orderBy('name', 'asc')
                ->orderBy('id', 'asc')
                ->with([
                    'absences' => function ($q) use ($year) {
                        $q->whereYear('date', $year);
                    }
                ])
                ->get();
        }

        // ✅ ترتيب الفصول أبجديًا
        $classes = SchoolClass::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $selectedClass = $classId ? SchoolClass::find($classId) : null;

        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return view('student-absence.monthly', [
            'students' => $students,
            'classes' => $classes,
            'selectedClassId' => $classId,
            'selectedClass' => $selectedClass,
            'year' => $year,
            'months' => $months,
            'currentMonth' => now()->month,
        ]);
    }
}
