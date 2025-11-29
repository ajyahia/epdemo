<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeacherAccountController extends Controller
{
    /**
     * Display the authenticated teacher's account information.
     */
    public function show()
    {
        $teacher = auth('teacher')->user();
        
        // Get teacher's absences and salaries
        $absences = $teacher->absences()->get()->keyBy('date');
        $salaries = $teacher->salaries()->orderBy('year')->orderBy('month')->get();

        $startMonth = $teacher->created_at->startOfMonth();
        $endMonth = now()->startOfMonth();
        $months = [];

        while ($startMonth <= $endMonth) {
            $months[$startMonth->format('Y-m')] = $startMonth->locale('ar')->translatedFormat('F Y');
            $startMonth->addMonth();
        }

        return view('teacher.my_account', [
            'teacher' => $teacher,
            'monthlyAbsence' => $absences,
            'salaries' => $salaries,
            'months' => $months,
            'currentMonth' => now()->format('Y-m'),
        ]);
    }
}
