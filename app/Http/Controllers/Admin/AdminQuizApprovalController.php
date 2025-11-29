<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminQuizApprovalController extends Controller
{
    /**
     * Display all pending quizzes for approval.
     */
    public function indexPending()
    {
        // Mark all pending quizzes as seen when admin opens the page
        Quiz::where('status', 'pending')
            ->where('admin_seen', false)
            ->update(['admin_seen' => true]);

        $quizzes = Quiz::where('status', 'pending')
            ->with('teacher')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.quizzes.pending', compact('quizzes'));
    }

    /**
     * Show quiz details for review.
     */
    public function review(Quiz $quiz)
    {
        if ($quiz->status !== 'pending') {
            return redirect()->route('admin.quizzes.pending')
                ->with('error', 'هذا الكويز ليس في انتظار الموافقة.');
        }

        $quiz->load('teacher');

        return view('admin.quizzes.review', compact('quiz'));
    }

    /**
     * Approve a quiz.
     */
    public function approve(Request $request, Quiz $quiz)
    {
        if ($quiz->status !== 'pending') {
            return redirect()->route('admin.quizzes.pending')
                ->with('error', 'هذا الكويز ليس في انتظار الموافقة.');
        }

        DB::transaction(function () use ($quiz) {
            // Update quiz status
            $quiz->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Get students based on target information
            $students = collect();

            if ($quiz->target_type === 'class' && $quiz->target_class_id) {
                $students = Student::where('school_class_id', $quiz->target_class_id)
                    ->where('duration', $quiz->duration)
                    ->where('is_archived', 0)
                    ->orderBy('name', 'asc')
                    ->get();
            } elseif (in_array($quiz->target_type, ['group', 'student']) && $quiz->target_student_ids) {
                $students = Student::whereIn('id', $quiz->target_student_ids)
                    ->where('duration', $quiz->duration)
                    ->where('is_archived', 0)
                    ->orderBy('name', 'asc')
                    ->get();
            }

            // Attach students and create grade records
            foreach ($students as $student) {
                $quiz->students()->attach($student->id);
                Grade::create([
                    'quiz_id' => $quiz->id,
                    'student_id' => $student->id,
                    'mark' => 0,
                ]);
            }
        });

        return redirect()->route('admin.quizzes.pending')
            ->with('quiz_approved', true);
    }

    /**
     * Reject a quiz.
     */
    public function reject(Request $request, Quiz $quiz)
    {
        if ($quiz->status !== 'pending') {
            return redirect()->route('admin.quizzes.pending')
                ->with('error', 'هذا الكويز ليس في انتظار الموافقة.');
        }

        $quiz->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('admin.quizzes.pending')
            ->with('quiz_rejected', true);
    }
}
