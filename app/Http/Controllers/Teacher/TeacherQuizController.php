<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Student;
use App\Models\Grade;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\HandlesFileUploads;

class TeacherQuizController extends Controller
{
    use HandlesFileUploads;

    /**
     * Display a listing of quizzes created by the authenticated teacher.
     */
    public function index(Request $request)
    {
        $teacher = auth('teacher')->user();
        $activeTab = $request->input('duration', 'صباحي');

        $query = Quiz::where('teacher_id', $teacher->id);

        if (in_array($activeTab, ['صباحي', 'مسائي'])) {
            $query->where('duration', $activeTab);
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('kind')) {
            $query->where('kind', $request->kind);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }

        // Show all quizzes (pending, approved, rejected) - teachers can see their own
        $quizzes = $query
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'asc')
            ->paginate(20);

        return view('teacher.quizzes.index', [
            'quizzes' => $quizzes,
            'activeTab' => $activeTab,
            'date' => $request->date,
        ]);
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create()
    {
        $students = Student::where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $classes = SchoolClass::orderBy('name', 'asc')->get();

        return view('teacher.quizzes.create', compact('students', 'classes'));
    }

    /**
     * Store a newly created quiz.
     */
    public function store(Request $request)
    {
        $teacher = auth('teacher')->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'kind' => 'required|in:أسبوعي,شهري,نصف الترم,نهاية الترم,سنوي',
            'target_type' => 'required|in:student,group,class',
            'description' => 'nullable|string',
            'final_mark' => 'required|integer|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'date' => 'nullable|date',
            'img' => 'nullable|image',
            'student_ids' => 'array',
            'class_id' => 'nullable|exists:school_classes,id',
        ]);

        DB::transaction(function () use ($request, $validated, $teacher) {
            $path = null;
            if ($request->hasFile('img')) {
                $path = $this->uploadAndCopyToPublic(
                    $request->file('img'),
                    'quizzes',
                    null
                );
            }

            // تحديد قيمة class_name
            $className = null;

            if ($validated['target_type'] === 'class') {
                $class = SchoolClass::find($validated['class_id']);
                $className = $class ? $class->name : null;
            } elseif ($validated['target_type'] === 'student') {
                if (count($validated['student_ids']) > 1) {
                    $className = 'مجموعة';
                } else {
                    $student = Student::find($validated['student_ids'][0]);
                    $className = $student && $student->schoolClass ? $student->schoolClass->name : null;
                }
            } elseif ($validated['target_type'] === 'group') {
                $className = 'مجموعة';
            }

            // Validate target information
            if ($validated['target_type'] === 'class') {
                if (empty($validated['class_id'])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'class_id' => ['يجب اختيار فصل.'],
                    ]);
                }
            } elseif (in_array($validated['target_type'], ['group', 'student'])) {
                if (empty($validated['student_ids'])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'student_ids' => ['يجب اختيار طالب واحد على الأقل.'],
                    ]);
                }
            }

            // إنشاء الكويز مع teacher_id و status = pending
            // DO NOT attach students or create grades until approval
            $quiz = Quiz::create([
                'img' => $path,
                'title' => $validated['title'],
                'kind' => $validated['kind'],
                'description' => $validated['description'],
                'final_mark' => $validated['final_mark'],
                'duration' => $validated['duration'],
                'date' => $validated['date'],
                'class_name' => $className,
                'teacher_id' => $teacher->id,
                'status' => 'pending',
                'admin_seen' => false,
                'target_type' => $validated['target_type'],
                'target_class_id' => $validated['target_type'] === 'class' ? $validated['class_id'] : null,
                'target_student_ids' => in_array($validated['target_type'], ['group', 'student']) ? $validated['student_ids'] : null,
            ]);
        });

        return redirect()->route('teacher.quizzes.index')->with('quiz_created', true);
    }

    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $teacher = auth('teacher')->user();

        // Ensure teacher owns this quiz
        if ($quiz->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this quiz.');
        }

        // Prevent editing pending or rejected quizzes
        if ($quiz->status === 'pending' || $quiz->status === 'rejected') {
            abort(403, 'لا يمكن تعديل الكويز في هذه الحالة.');
        }

        $students = Student::where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $classes = SchoolClass::orderBy('name', 'asc')->get();

        return view('teacher.quizzes.edit', compact('quiz', 'students', 'classes'));
    }

    /**
     * Update the specified quiz.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $teacher = auth('teacher')->user();

        // Ensure teacher owns this quiz
        if ($quiz->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to update this quiz.');
        }

        // Prevent updating pending or rejected quizzes
        if ($quiz->status === 'pending' || $quiz->status === 'rejected') {
            abort(403, 'لا يمكن تعديل الكويز في هذه الحالة.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'kind' => 'required|in:أسبوعي,شهري,نصف الترم,نهاية الترم,سنوي',
            'description' => 'nullable|string',
            'final_mark' => 'required|integer|min:0',
            'duration' => 'required|in:صباحي,مسائي',
            'date' => 'nullable|date',
            'img' => 'nullable|image',
        ]);

        if ($request->hasFile('img')) {
            $validated['img'] = $this->uploadAndCopyToPublic(
                $request->file('img'),
                'quizzes',
                $quiz->img
            );
        } else {
            $validated['img'] = $quiz->img;
        }

        $quiz->update([
            'title' => $validated['title'],
            'kind' => $validated['kind'],
            'description' => $validated['description'],
            'final_mark' => $validated['final_mark'],
            'duration' => $validated['duration'],
            'date' => $validated['date'],
            'img' => $validated['img'],
        ]);

        return redirect()->route('teacher.quizzes.index')->with('quiz_updated', true);
    }

    /**
     * Remove the specified quiz.
     */
    public function destroy(Quiz $quiz)
    {
        $teacher = auth('teacher')->user();

        // Ensure teacher owns this quiz
        if ($quiz->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to delete this quiz.');
        }

        // Prevent deleting approved quizzes with grades
        if ($quiz->status === 'approved' && $quiz->grades()->count() > 0) {
            return redirect()->route('teacher.quizzes.index')->with('quiz_delete_error', true);
        }

        if ($quiz->grades()->count() > 0) {
            return redirect()->route('teacher.quizzes.index')->with('quiz_delete_error', true);
        }

        if ($quiz->img) {
            $this->deleteFile($quiz->img);
        }

        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')->with('quiz_deleted', true);
    }
}
