<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Traits\HandlesFileUploads;

class StudentController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request)
    {
        $duration = $request->get('duration', 'صباحي');

        $query = Student::query();

        // فلترة حسب التاب (صباحي / مسائي / أرشيف)
        if ($duration === 'archive') {
            $query->where('is_archived', 1);
        } else {
            $query->where('is_archived', 0)->where('duration', $duration);
        }

        // الفلاتر
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('age')) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) = ?', [$request->age]);
        }

        if ($request->filled('father_phone')) {
            $query->where('father_phone', 'like', '%' . $request->father_phone . '%');
        }

        if ($request->filled('academy_class_id')) {
            $query->where('school_class_id', $request->academy_class_id);
        }

        if ($request->filled('is_eligible')) {
            $query->where('is_eligible', $request->boolean('is_eligible'));
        }

        // فلترة الباص
        if ($request->filled('bus_id')) {
            $query->where('bus_id', $request->bus_id);
        }

        // ✅ ترتيب أبجدي بالاسم + ID
        $students = $query->with(['schoolClass', 'bus'])
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // ✅ الحقول المحسوبة
        $students->transform(function ($student) {
            $targetDate = Carbon::create(now()->year, 10, 1);
            $age = $student->birthdate ? Carbon::parse($student->birthdate)->diffInYears($targetDate) : null;

            $student->age = is_null($age) ? null : (int) $age;
            $student->eligible = $age !== null && $age >= 6 && $age <= 9 ? 'مؤهل' : 'غير مؤهل';
            $student->school_class = $student->schoolClass->name ?? 'بدون فصل';

            return $student;
        });

        // ✅ ترتيب الفصول والباصات
        $classes = SchoolClass::orderBy('name', 'asc')->orderBy('id', 'asc')->get();
        $buses = Bus::select('id', 'driver_name')->orderBy('driver_name', 'asc')->orderBy('id', 'asc')->get();

        return view('students.index', [
            'students' => $students,
            'activeTab' => $duration,
            'classes' => $classes,
            'buses' => $buses,
        ]);
    }

    public function show(Student $student)
    {
        $grades = $student->grades()->with('quiz')->get();

        $monthlyAbsence = \App\Models\StudentAbsence::where('student_id', $student->id)->get();

        $startMonth = \Carbon\Carbon::parse($student->created_at)->startOfMonth();
        $endMonth = now()->startOfMonth();
        $months = [];

        while ($startMonth <= $endMonth) {
            $months[$startMonth->format('Y-m')] = $startMonth->locale('ar')->translatedFormat('F Y');
            $startMonth->addMonth();
        }

        return view('students.show', [
            'student' => $student,
            'grades' => $grades,
            'monthlyAbsence' => $monthlyAbsence,
            'months' => $months,
            'currentMonth' => now()->format('Y-m'),
        ]);
    }

    public function publicShow(Student $student)
    {
        $grades = $student->grades()->with('quiz')->get();

        $monthlyAbsence = \App\Models\StudentAbsence::where('student_id', $student->id)->get();

        $startMonth = \Carbon\Carbon::parse($student->created_at)->startOfMonth();
        $endMonth = now()->startOfMonth();
        $months = [];

        while ($startMonth <= $endMonth) {
            $months[$startMonth->format('Y-m')] = $startMonth->locale('ar')->translatedFormat('F Y');
            $startMonth->addMonth();
        }

        return view('students.public-show', [
            'student' => $student,
            'grades' => $grades,
            'monthlyAbsence' => $monthlyAbsence,
            'months' => $months,
            'currentMonth' => now()->format('Y-m'),
        ]);
    }

    public function create()
    {
        $classes = SchoolClass::where('is_archived', false)
            ->where('available_seats', '>', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $buses = Bus::where('is_archived', false)
            ->where('available_seats', '>', 0)
            ->orderBy('driver_name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('students.create', compact('classes', 'buses'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'              => 'required|string|max:255',
                'gender'            => 'required|in:ذكر,أنثى,انثى,انثي',
                'birthdate'         => [
                    'nullable', 'date', 'before:today',
                    function ($attribute, $value, $fail) {
                        if ($value && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                            $fail('صيغة تاريخ الميلاد غير صحيحة. استخدم الشكل: YYYY-MM-DD.');
                        }
                        if ($value && intval(substr($value, 0, 4)) > now()->year + 1) {
                            $fail('سنة الميلاد غير منطقية.');
                        }
                    }
                ],
                'father_phone'      => 'nullable|string|max:20',
                'alt_father_phone'  => 'nullable|string|max:20',
                'address'           => 'nullable|string|max:255',
                'duration'          => 'required|in:صباحي,مسائي',
                'school_class_id'   => 'nullable|exists:school_classes,id',
                'bus_id'            => 'nullable|exists:buses,id',
                'is_archived'       => 'required|boolean',
                'avatar'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'submission_date'   => 'nullable|date',
            ]);

            $class = null;
            if (!empty($validated['school_class_id'])) {
                $class = SchoolClass::findOrFail($validated['school_class_id']);
                if ($class->duration !== $validated['duration']) {
                    return back()->withErrors(['duration' => 'الفترة لا تتطابق مع الفصل المختار'])->withInput();
                }
                if ($class->available_seats <= 0) {
                    return back()->withErrors(['school_class_id' => 'الفصل المختار ليس به أماكن شاغرة'])->withInput();
                }
            }

            $bus = null;
            if (!empty($validated['bus_id'])) {
                $bus = Bus::findOrFail($validated['bus_id']);
                if ($bus->duration !== $validated['duration']) {
                    return back()->withErrors(['bus_id' => 'الفترة لا تتطابق مع الباص المختار'])->withInput();
                }
                if ($bus->available_seats <= 0) {
                    return back()->withErrors(['bus_id' => 'الباص المختار ليس به أماكن شاغرة'])->withInput();
                }
            }

            // Normalize gender before saving
            $validated['gender'] = normalizeGender($validated['gender']);
            if ($validated['gender'] === null) {
                return back()->withErrors(['gender' => 'قيمة النوع غير صحيحة. يجب أن تكون "ذكر" أو "أنثى"'])->withInput();
            }

            if ($request->hasFile('avatar')) {
                $validated['img'] = $this->uploadAndCopyToPublic(
                    $request->file('avatar'),
                    'students',
                    null
                );
            }

            $birthdate  = $validated['birthdate'] ?? null;
            $isEligible = false;
            if ($birthdate) {
                $targetDate = Carbon::create(now()->year, 10, 1);
                $age = Carbon::parse($birthdate)->diffInYears($targetDate);
                $isEligible = $age >= 6 && $age <= 9;
            }

            $validated['submission_date'] = $validated['submission_date'] ?? now();
            $validated['archived_at'] = $validated['is_archived'] ? now() : null;
            $validated['is_eligible'] = $isEligible;

            DB::transaction(function () use (&$validated, $class, $bus) {
                $student = Student::create($validated);

                if ($class) {
                    $class->increment('taken_seats');
                    $class->decrement('available_seats');
                }

                if ($bus) {
                    $bus->increment('taken_seats');
                    $bus->decrement('available_seats');
                }
            });

            return redirect()->route('students.index')->with('student_added', true);

        } catch (\Exception $e) {
            return back()
                ->withErrors(['general' => 'حدث خطأ أثناء الحفظ. تأكد من صحة البيانات وأعد المحاولة.'])
                ->withInput();
        }
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::where('is_archived', false)
            ->when($student->school_class_id, function ($q) use ($student) {
                $q->orWhere('id', $student->school_class_id);
            })
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $buses = Bus::where('is_archived', false)
            ->when($student->bus_id, function ($q) use ($student) {
                $q->orWhere('id', $student->bus_id);
            })
            ->orderBy('driver_name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('students.edit', compact('student', 'classes', 'buses'));
    }

    public function update(Request $request, Student $student)
    {
        try {
            $validated = $request->validate([
                'name'             => 'required|string|max:255',
                'gender'           => 'required|in:ذكر,أنثى,انثى,انثي',
                'birthdate'        => [
                    'nullable', 'date', 'before:today',
                    function ($attribute, $value, $fail) {
                        if ($value && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                            $fail('صيغة تاريخ الميلاد غير صحيحة. استخدم الشكل: YYYY-MM-DD.');
                        }
                        if ($value && intval(substr($value, 0, 4)) > now()->year + 1) {
                            $fail('سنة الميلاد غير منطقية.');
                        }
                    }
                ],
                'father_phone'     => 'nullable|string|max:20',
                'alt_father_phone' => 'nullable|string|max:20',
                'address'          => 'nullable|string|max:255',
                'duration'         => 'required|in:صباحي,مسائي',
                'school_class_id'  => 'nullable|exists:school_classes,id',
                'bus_id'           => 'nullable|exists:buses,id',
                'is_archived'      => 'required|boolean',
                'avatar'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'submission_date'  => 'nullable|date',
            ]);

            $newClass = null;
            if (!empty($validated['school_class_id'])) {
                $newClass = SchoolClass::findOrFail($validated['school_class_id']);
                if ($newClass->duration !== $validated['duration']) {
                    return back()->withErrors(['duration' => 'الفترة لا تتطابق مع الفصل المختار'])->withInput();
                }
                if ($student->school_class_id != $newClass->id && $newClass->available_seats <= 0) {
                    return back()->withErrors(['school_class_id' => 'الفصل المختار ليس به أماكن شاغرة'])->withInput();
                }
            }

            // Normalize gender before saving
            $validated['gender'] = normalizeGender($validated['gender']);
            if ($validated['gender'] === null) {
                return back()->withErrors(['gender' => 'قيمة النوع غير صحيحة. يجب أن تكون "ذكر" أو "أنثى"'])->withInput();
            }

            if ($request->hasFile('avatar')) {
                $validated['img'] = $this->uploadAndCopyToPublic(
                    $request->file('avatar'),
                    'students',
                    $student->img ?? null
                );
            }

            $birthdate  = $validated['birthdate'] ?? null;
            $isEligible = false;
            if ($birthdate) {
                $targetDate = Carbon::create(now()->year, 10, 1);
                $age = Carbon::parse($birthdate)->diffInYears($targetDate);
                $isEligible = $age >= 6 && $age <= 9;
            }
            $validated['is_eligible'] = $isEligible;

            if ($validated['is_archived']) {
                if ($student->school_class_id && $oldClass = SchoolClass::find($student->school_class_id)) {
                    $oldClass->decrement('taken_seats');
                    $oldClass->increment('available_seats');
                }
                if ($student->bus_id && $oldBus = Bus::find($student->bus_id)) {
                    $oldBus->decrement('taken_seats');
                    $oldBus->increment('available_seats');
                }
                $validated['school_class_id'] = null;
                $validated['bus_id'] = null;
                $validated['archived_at'] = now();
            } else {
                $validated['archived_at'] = null;
            }

            if (!array_key_exists('submission_date', $validated) || empty($validated['submission_date'])) {
                unset($validated['submission_date']);
            }

            $newBus = null;
            if (!empty($validated['bus_id'])) {
                $newBus = Bus::findOrFail($validated['bus_id']);
                if ($newBus->duration !== $validated['duration']) {
                    return back()->withErrors(['bus_id' => 'الفترة لا تتطابق مع الباص المختار'])->withInput();
                }
                if ($student->bus_id != $newBus->id && $newBus->available_seats <= 0) {
                    return back()->withErrors(['bus_id' => 'الباص المختار ليس به أماكن شاغرة'])->withInput();
                }
            }

            DB::transaction(function () use ($student, $validated, $newClass, $newBus) {
                if (!$validated['is_archived']) {
                    if ($student->school_class_id != ($newClass->id ?? null)) {
                        if ($oldClass = SchoolClass::find($student->school_class_id)) {
                            $oldClass->decrement('taken_seats');
                            $oldClass->increment('available_seats');
                        }
                        if ($newClass) {
                            $newClass->increment('taken_seats');
                            $newClass->decrement('available_seats');
                        }
                    }

                    if (array_key_exists('bus_id', $validated)) {
                        if ($student->bus_id && (!$newBus || $student->bus_id != $newBus->id)) {
                            if ($oldBus = Bus::find($student->bus_id)) {
                                $oldBus->decrement('taken_seats');
                                $oldBus->increment('available_seats');
                            }
                        }
                        if ($newBus && $student->bus_id != $newBus->id) {
                            $newBus->increment('taken_seats');
                            $newBus->decrement('available_seats');
                        }
                    }
                }

                $student->update($validated);
            });

            return redirect()->route('students.index')->with('student_updated', true);

        } catch (\Exception $e) {
            return back()->withErrors(['general' => 'حدث خطأ أثناء تحديث البيانات. يُرجى التأكد من المدخلات.'])->withInput();
        }
    }

    public function destroy(Student $student)
    {
        if ($student->img) {
            Storage::disk('public')->delete($student->img);
        }

        if ($student->school_class_id) {
            $class = SchoolClass::find($student->school_class_id);
            if ($class) {
                $class->decrement('taken_seats');
                $class->increment('available_seats');
            }
        }

        $student->delete();

        return redirect()->route('students.index')->with('student_deleted', true);
    }

    public function archive(Student $student)
    {
        if ($student->is_archived) {
            return back()->with('student_already_archived', true);
        }

        DB::transaction(function () use ($student) {
            if ($student->school_class_id) {
                if ($class = SchoolClass::find($student->school_class_id)) {
                    $class->decrement('taken_seats');
                    $class->increment('available_seats');
                }
            }

            if ($student->bus_id) {
                if ($bus = Bus::find($student->bus_id)) {
                    $bus->decrement('taken_seats');
                    $bus->increment('available_seats');
                }
            }

            $student->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        });

        return back()->with('student_archived', true);
    }
}
