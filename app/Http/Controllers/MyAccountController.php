<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class MyAccountController extends Controller
{
    /**
     * Display the authenticated user's account information.
     * If the user has a matching teacher record, show teacher details.
     */
    public function show()
    {
        $user = auth()->user();
        
        // Try to find teacher with matching username
        $teacher = Teacher::where('username', $user->username)->first();

        if ($teacher) {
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

            return view('my_account.show', [
                'user' => $user,
                'teacher' => $teacher,
                'monthlyAbsence' => $absences,
                'salaries' => $salaries,
                'months' => $months,
                'currentMonth' => now()->format('Y-m'),
            ]);
        }

        // If no teacher found, show user info only
        return view('my_account.show', compact('user'));
    }
}
