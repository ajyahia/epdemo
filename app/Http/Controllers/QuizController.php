<?php
namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Student;
use App\Models\Grade;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\HandlesFileUploads;

class QuizController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request)
    {
        $activeTab = $request->input('duration', 'صباحي');

        $query = Quiz::query();

        if (in_array($activeTab, ['صباحي', 'مسائي'])) {
            $query->where('duration', $activeTab);
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('kind')) {
            $query->where('kind', $request->kind);
        }

        // فلتر التاريخ
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        // فلتر حسب الفصل أو "مجموعة"
        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }

        // ✅ ترتيب أبجدي بعنوان الكويز + ID احتياطي
        $quizzes = $query
            ->orderBy('title', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20);

        return view('quizzes.index', [
            'quizzes'   => $quizzes,
            'activeTab' => $activeTab,
            'date'      => $request->date,
        ]);
    }

    public function create()
    {
        // ✅ ترتيب أبجدي باسم الطالب والفصل
        $students = Student::where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $classes = SchoolClass::orderBy('name', 'asc')->get();

        return view('quizzes.create', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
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

        DB::transaction(function () use ($request, $validated) {
            $path = null;
            if ($request->hasFile('img')) {
                $validated['img'] = $this->uploadAndCopyToPublic(
                    $request->file('img'),
                    'quizzes',
                    $quiz->img ?? null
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

            // إنشاء الكويز
            $quiz = Quiz::create([
                'img'         => $path,
                'title'       => $validated['title'],
                'kind'        => $validated['kind'],
                'description' => $validated['description'],
                'final_mark'  => $validated['final_mark'],
                'duration'    => $validated['duration'],
                'date'        => $validated['date'],
                'class_name'  => $className,
            ]);

            // تحديد الطلاب بناءً على نوع الاستهداف
            $students = collect();

            if ($validated['target_type'] === 'class') {
                $students = Student::where('school_class_id', $validated['class_id'])
                    ->where('duration', $validated['duration'])
                    ->orderBy('name', 'asc') // ✅ ترتيب أبجدي داخل الفصل
                    ->get();

                if ($students->isEmpty()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'class_id' => ['لا يوجد طلاب في هذا الفصل يتبعون نفس الفترة المختارة.'],
                    ]);
                }
            } elseif (in_array($validated['target_type'], ['group', 'student'])) {
                if (empty($validated['student_ids'])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'student_ids' => ['يجب اختيار طالب واحد على الأقل.'],
                    ]);
                }

                $students = Student::whereIn('id', $validated['student_ids'])
                    ->where('duration', $validated['duration'])
                    ->orderBy('name', 'asc') // ✅ ترتيب أبجدي
                    ->get();

                if ($students->count() != count($validated['student_ids'])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'student_ids' => ['بعض الطلاب المختارين لا يتبعون نفس الفترة.'],
                    ]);
                }
            }

            // ربط الطلاب وتسجيل درجاتهم
            foreach ($students as $student) {
                $quiz->students()->attach($student->id);
                Grade::create([
                    'quiz_id'    => $quiz->id,
                    'student_id' => $student->id,
                    'mark'       => 0,
                ]);
            }
        });

        return redirect()->route('quizzes.index')->with('quiz_created', true);
    }

    public function edit(Quiz $quiz)
    {
        // ✅ ترتيب أبجدي هنا أيضًا
        $students = Student::where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $classes = SchoolClass::orderBy('name', 'asc')->get();

        return view('quizzes.edit', compact('quiz', 'students', 'classes'));
    }

    public function update(Request $request, Quiz $quiz)
    {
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
            'title'       => $validated['title'],
            'kind'        => $validated['kind'],
            'description' => $validated['description'],
            'final_mark'  => $validated['final_mark'],
            'duration'    => $validated['duration'],
            'date'        => $validated['date'],
            'img'         => $validated['img'],
        ]);

        return redirect()->route('quizzes.index')->with('quiz_updated', true);
    }

    public function destroy(Quiz $quiz)
    {
        if ($quiz->grades()->count() > 0) {
            return redirect()->route('quizzes.index')->with('quiz_delete_error', true);
        }

        if ($quiz->img) {
            $this->deleteFile($quiz->img);
        }

        $quiz->delete();

        return redirect()->route('quizzes.index')->with('quiz_deleted', true);
    }
}
