<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAbsence;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeAbsenceController extends Controller
{
    // عرض واجهة تسجيل الغياب
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $activeTab = $request->input('duration', 'صباحي');

        $carbonDate = Carbon::parse($date);
        if ($carbonDate->isFriday()) {
            return view('employee-absence.index', [
                'employees' => collect(),
                'date' => $date,
                'activeTab' => $activeTab,
                'alreadyTaken' => false,
            ]);
        }

        $employees = Employee::where('duration', $activeTab)
            ->where('is_archived', 0)
            // ✅ ترتيب أبجدي باسم الموظف مع ترتيب احتياطي بالـ ID
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $alreadyTaken = EmployeeAbsence::whereIn('employee_id', $employees->pluck('id'))
            ->whereDate('date', $date)
            ->exists();

        return view('employee-absence.index', [
            'employees' => $employees,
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
            'employees' => 'required|array',
        ]);

        $date = $request->date;
        $carbonDate = Carbon::parse($date);

        if ($carbonDate->isFriday()) {
            return redirect()->route('employee-absence.index', [
                'duration' => $request->query('duration'),
                'date' => $date,
            ])->with('no_changes', true);
        }

        $updated = false;

        foreach ($request->employees as $employeeId => $data) {
            $isPresent = filter_var($data['is_present'], FILTER_VALIDATE_BOOLEAN);

            $existing = EmployeeAbsence::where('employee_id', $employeeId)
                ->whereDate('date', $date)
                ->first();

            if ($existing) {
                if ((bool)$existing->is_present !== $isPresent) {
                    $existing->update(['is_present' => $isPresent]);
                    $updated = true;
                }
            } else {
                EmployeeAbsence::create([
                    'employee_id' => $employeeId,
                    'date' => $date,
                    'is_present' => $isPresent,
                ]);
                $updated = true;
            }
        }

        $message = $updated ? 'absence_stored' : 'no_changes';

        return redirect()->route('employee-absence.index', [
            'duration' => $request->query('duration'),
            'date' => $date,
        ])->with($message, true);
    }

    // عرض السجل الشهري
    public function monthly(Request $request)
    {
        $year = $request->input('year', now()->year);
        $duration = $request->input('duration', 'صباحي');

        $employees = Employee::where('duration', $duration)
            ->where('is_archived', 0)
            // ✅ ترتيب أبجدي باسم الموظف مع ترتيب احتياطي بالـ ID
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

        return view('employee-absence.monthly', [
            'employees' => $employees,
            'year' => $year,
            'months' => $months,
            'currentMonth' => now()->month,
            'duration' => $duration,
            'activeTab' => $duration,
        ]);
    }
}
