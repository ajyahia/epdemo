<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Traits\HandlesFileUploads;

class TeacherController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request)
    {
        $duration = $request->get('duration', 'صباحي');

        $query = Teacher::query();

        // فلترة حسب التاب
        if ($duration === 'archive') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false)
                ->where('duration', $duration);
        }

        // بحث موحد
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('phone_number', 'like', '%' . $request->q . '%')
                    ->orWhere('address', 'like', '%' . $request->q . '%')
                    ->orWhere('salary', 'like', '%' . $request->q . '%');
            });
        }

        // فلترة النوع
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // فلترة المادة
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        // ✅ ترتيب أبجدي بالاسم + ID
        $teachers = $query->orderBy('name', 'asc')->orderBy('id', 'asc')->get();

        // ✅ بيانات إضافية مرتبة أبجديًا
        $allTeachers = Teacher::select('name', 'phone_number', 'address', 'salary')
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $subjects = Teacher::select('subject')->distinct()->orderBy('subject', 'asc')->pluck('subject');

        return view('teachers.index', [
            'teachers' => $teachers,
            'allTeachers' => $allTeachers,
            'subjects' => $subjects,
            'activeTab' => $duration,
        ]);
    }

    public function show(Teacher $teacher)
    {
        $absences = $teacher->absences()->get()->keyBy('date');
        $salaries = $teacher->salaries()->orderBy('year')->orderBy('month')->get();

        $startMonth = $teacher->created_at->startOfMonth();
        $endMonth = now()->startOfMonth();
        $months = [];

        while ($startMonth <= $endMonth) {
            $months[$startMonth->format('Y-m')] = $startMonth->locale('ar')->translatedFormat('F Y');
            $startMonth->addMonth();
        }

        return view('teachers.show', [
            'teacher' => $teacher,
            'monthlyAbsence' => $absences,
            'salaries' => $salaries,
            'months' => $months,
            'currentMonth' => now()->format('Y-m'),
        ]);
    }

    public function publicShow(Teacher $teacher)
    {
        $absences = $teacher->absences()->get()->keyBy('date');
        $salaries = $teacher->salaries()->orderBy('year')->orderBy('month')->get();

        $startMonth = $teacher->created_at->startOfMonth();
        $endMonth = now()->startOfMonth();
        $months = [];

        while ($startMonth <= $endMonth) {
            $months[$startMonth->format('Y-m')] = $startMonth->locale('ar')->translatedFormat('F Y');
            $startMonth->addMonth();
        }

        return view('teachers.public-show', [
            'teacher' => $teacher,
            'monthlyAbsence' => $absences,
            'salaries' => $salaries,
            'months' => $months,
            'currentMonth' => now()->format('Y-m'),
        ]);
    }

    public function create()
    {
        // ✅ ترتيب الفصول أبجديًا بالاسم + ID
        $activeClasses = SchoolClass::where('is_archived', false)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('teachers.create', compact('activeClasses'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:ذكر,أنثى,انثى,انثي'],
            'birthdate' => ['nullable', 'date'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'education' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'hiring_date' => ['required', 'date'],
            'subject' => ['nullable', 'string', 'max:255'],
            'duration' => ['required', 'in:صباحي,مسائي'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'salary' => ['required', 'integer', 'min:0'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_archived' => ['required', 'in:0,1'],
        ]);

        // Normalize gender before saving
        $validatedData['gender'] = normalizeGender($validatedData['gender']);
        if ($validatedData['gender'] === null) {
            return back()->withErrors(['gender' => 'قيمة النوع غير صحيحة. يجب أن تكون "ذكر" أو "أنثى"'])->withInput();
        }

        $class = SchoolClass::find($validatedData['school_class_id']);
        if ($class->duration !== $validatedData['duration']) {
            return back()->withErrors(['duration' => 'الفترة الدراسية لا تتطابق مع الفصل الدراسي المختار'])->withInput();
        }

        if ($request->hasFile('avatar')) {
            $validatedData['img'] = $this->uploadAndCopyToPublic(
                $request->file('avatar'),
                'teachers',
                null
            );
        }

        $teacher = Teacher::create([
            'img' => $validatedData['img'] ?? null,
            'name' => $validatedData['name'],
            'gender' => $validatedData['gender'],
            'birthdate' => $validatedData['birthdate'] ?? null,
            'phone_number' => $validatedData['phone_number'] ?? null,
            'education' => $validatedData['education'] ?? null,
            'address' => $validatedData['address'] ?? null,
            'hiring_date' => $validatedData['hiring_date'],
            'subject' => $validatedData['subject'] ?? null,
            'duration' => $validatedData['duration'],
            'school_class_id' => $validatedData['school_class_id'],
            'salary' => $validatedData['salary'],
            'is_archived' => $validatedData['is_archived'],
            'archived_at' => $validatedData['is_archived'] ? now() : null,
        ]);

        return redirect()->route('teachers.index')->with('teacher_added', true);
    }

    public function edit(Teacher $teacher)
    {
        // ✅ ترتيب الفصول أبجديًا
        $activeClasses = SchoolClass::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('teachers.edit', compact('teacher', 'activeClasses'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:ذكر,أنثى,انثى,انثي'],
            'birthdate' => ['nullable', 'date'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'education' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'hiring_date' => ['required', 'date'],
            'subject' => ['nullable', 'string', 'max:255'],
            'duration' => ['required', 'in:صباحي,مسائي'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'salary' => ['required', 'integer', 'min:0'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_archived' => ['required', 'in:0,1'],
        ]);

        // Normalize gender before saving
        $validatedData['gender'] = normalizeGender($validatedData['gender']);
        if ($validatedData['gender'] === null) {
            return back()->withErrors(['gender' => 'قيمة النوع غير صحيحة. يجب أن تكون "ذكر" أو "أنثى"'])->withInput();
        }

        $class = SchoolClass::find($validatedData['school_class_id']);
        if ($class->duration !== $validatedData['duration']) {
            return back()->withErrors(['duration' => 'الفترة الدراسية لا تتطابق مع الفصل الدراسي المختار'])->withInput();
        }

        if ($request->hasFile('avatar')) {
            $validatedData['img'] = $this->uploadAndCopyToPublic(
                $request->file('avatar'),
                'teachers',
                $teacher->img ?? null
            );
        }

        $teacher->update([
            'img' => $validatedData['img'] ?? $teacher->img,
            'name' => $validatedData['name'],
            'gender' => $validatedData['gender'],
            'birthdate' => $validatedData['birthdate'],
            'phone_number' => $validatedData['phone_number'],
            'education' => $validatedData['education'],
            'address' => $validatedData['address'],
            'hiring_date' => $validatedData['hiring_date'],
            'subject' => $validatedData['subject'],
            'duration' => $validatedData['duration'],
            'school_class_id' => $validatedData['school_class_id'],
            'salary' => $validatedData['salary'],
            'is_archived' => $validatedData['is_archived'],
            'archived_at' => $validatedData['is_archived'] ? now() : null,
        ]);

        return redirect()->route('teachers.index')->with('teacher_updated', true);
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('teacher_deleted', true);
    }
}
