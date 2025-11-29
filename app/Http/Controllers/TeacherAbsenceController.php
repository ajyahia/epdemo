<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherAbsence;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TeacherAbsenceController extends Controller
{
    // عرض واجهة تسجيل الغياب
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $activeTab = $request->input('duration', 'صباحي');

        $carbonDate = Carbon::parse($date);
        if ($carbonDate->isFriday()) {
            return view('teacher-absence.index', [
                'teachers' => collect(),
                'date' => $date,
                'activeTab' => $activeTab,
                'alreadyTaken' => false,
            ]);
        }

        // ✅ ترتيب أبجدي ثابت بالاسم ثم ID
        $teachers = Teacher::where('duration', $activeTab)
            ->where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $alreadyTaken = TeacherAbsence::whereIn('teacher_id', $teachers->pluck('id'))
            ->whereDate('date', $date)
            ->exists();

        return view('teacher-absence.index', [
            'teachers' => $teachers,
            'date' => $date,
            'activeTab' => $activeTab,
            'alreadyTaken' => $alreadyTaken,
        ]);
    }

    // حفظ الغياب
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'teachers' => 'required|array',
        ]);

        $date = $request->date;
        $carbonDate = Carbon::parse($date);

        // ✅ لا تسجل بيانات في يوم الجمعة
        if ($carbonDate->isFriday()) {
            return redirect()->route('teacher-absence.index', [
                'duration' => $request->query('duration'),
                'date' => $date,
            ])->with('no_changes', true);
        }

        $updated = false;

        foreach ($request->teachers as $teacherId => $data) {
            $isPresent = filter_var($data['is_present'], FILTER_VALIDATE_BOOLEAN);

            $existing = TeacherAbsence::where('teacher_id', $teacherId)
                ->whereDate('date', $date)
                ->first();

            if ($existing) {
                if ((bool)$existing->is_present !== $isPresent) {
                    $existing->update(['is_present' => $isPresent]);
                    $updated = true;
                }
            } else {
                TeacherAbsence::create([
                    'teacher_id' => $teacherId,
                    'date' => $date,
                    'is_present' => $isPresent,
                ]);
                $updated = true;
            }
        }

        $message = $updated ? 'absence_stored' : 'no_changes';

        return redirect()->route('teacher-absence.index', [
            'duration' => $request->query('duration'),
            'date' => $date,
        ])->with($message, true);
    }

    // عرض سجل الغياب الشهري
    public function monthly(Request $request)
    {
        $year = $request->input('year', now()->year);
        $duration = $request->input('duration', 'صباحي');

        // ✅ ترتيب أبجدي ثابت بالاسم ثم ID
        $teachers = Teacher::where('duration', $duration)
            ->where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->with(['absences' => function ($q) use ($year) {
                $q->whereYear('date', $year);
            }])
            ->get();

        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return view('teacher-absence.monthly', [
            'teachers' => $teachers,
            'year' => $year,
            'months' => $months,
            'currentMonth' => now()->month,
            'duration' => $duration,
            'activeTab' => $duration,
        ]);
    }
}
