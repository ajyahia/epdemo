<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Quiz;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Quiz $quiz)
    {
        // ✅ ترتيب أبجدي باسم الطالب
        $grades = $quiz->grades()
            ->with('student')
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->orderBy('students.name', 'asc')
            ->orderBy('grades.id', 'asc')
            ->select('grades.*')
            ->get();

        return view('quizzes.grades.index', compact('quiz', 'grades'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*' => 'nullable|numeric|min:0|max:' . $quiz->final_mark,
        ]);

        foreach ($validated['grades'] as $studentId => $mark) {
            $quiz->grades()->where('student_id', $studentId)->update(['mark' => $mark]);
        }

        return redirect()->route('grades.index', $quiz)->with('success', 'تم تحديث الدرجات بنجاح.');
    }
}
