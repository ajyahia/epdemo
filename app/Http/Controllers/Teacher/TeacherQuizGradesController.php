<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Grade;
use Illuminate\Http\Request;

class TeacherQuizGradesController extends Controller
{
    /**
     * Display grades for a specific quiz.
     */
    public function index(Quiz $quiz)
    {
        $teacher = auth('teacher')->user();

        // Ensure teacher owns this quiz
        if ($quiz->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this quiz.');
        }

        // Only allow viewing grades for approved quizzes
        if ($quiz->status !== 'approved') {
            abort(403, 'لا يمكن عرض درجات الكويز إلا بعد الموافقة عليه.');
        }

        // ترتيب أبجدي باسم الطالب
        $grades = $quiz->grades()
            ->with('student')
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->orderBy('students.name', 'asc')
            ->orderBy('grades.id', 'asc')
            ->select('grades.*')
            ->get();

        return view('teacher.quizzes.grades', compact('quiz', 'grades'));
    }

    /**
     * Update grades for a quiz.
     */
    public function update(Request $request, Quiz $quiz, $id = null)
    {
        $teacher = auth('teacher')->user();

        // Ensure teacher owns this quiz
        if ($quiz->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to update grades for this quiz.');
        }

        // If single grade update (via AJAX)
        if ($id) {
            $validated = $request->validate([
                'mark' => 'required|numeric|min:0|max:' . $quiz->final_mark,
            ]);

            $grade = Grade::where('id', $id)
                ->where('quiz_id', $quiz->id)
                ->firstOrFail();

            $grade->update(['mark' => $validated['mark']]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'تم تحديث الدرجة بنجاح.']);
            }

            return redirect()->route('teacher.quizzes.grades', $quiz)->with('success', 'تم تحديث الدرجة بنجاح.');
        }

        // Bulk update (all grades at once)
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*' => 'nullable|numeric|min:0|max:' . $quiz->final_mark,
        ]);

        foreach ($validated['grades'] as $gradeId => $mark) {
            $grade = Grade::where('id', $gradeId)
                ->where('quiz_id', $quiz->id)
                ->first();

            if ($grade) {
                $grade->update(['mark' => $mark ?? 0]);
            }
        }

        return redirect()->route('teacher.quizzes.grades', $quiz)->with('success', 'تم تحديث الدرجات بنجاح.');
    }
}
