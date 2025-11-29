<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherAbsence;
use App\Models\TeacherSalary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherSalaryController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);
        $activeTab = $request->input('duration', 'صباحي');
        $isPaid = $request->input('is_paid');

        $teachers = Teacher::with(['salaries' => function ($query) use ($year, $month, $isPaid) {
            $query->where('year', $year)->where('month', $month);
            if ($isPaid !== null && $isPaid !== '') {
                $query->where('is_paid', $isPaid);
            }
        }])
            ->where('duration', $activeTab)
            ->where('is_archived', 0)
            ->whereDate('created_at', '<=', Carbon::create($year, $month, 1)->endOfMonth())
            // ✅ ترتيب أبجدي حسب الاسم + ID لضمان الثبات
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // تصفية المعلمين الذين ليس لديهم بيانات راتب إذا تم تحديد فلتر الدفع
        if ($isPaid !== null && $isPaid !== '') {
            $teachers = $teachers->filter(function ($teacher) {
                return $teacher->salaries->isNotEmpty();
            });
        }

        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return view('teacher_salaries.index', compact('teachers', 'months', 'year', 'month', 'activeTab', 'isPaid'));
    }

    public function create(Request $request)
    {
        // ✅ ترتيب أبجدي للمعلمين في صفحة الإضافة
        $teachers = Teacher::where('is_archived', 0)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $selectedTeacher = $request->filled('teacher_id')
            ? Teacher::with('absences')->find($request->teacher_id)
            : null;

        return view('teacher_salaries.create', compact('teachers', 'selectedTeacher'));
    }

    public function store(Request $request)
    {
        $messages = [
            'teacher_id.required' => 'يجب اختيار المعلم.',
            'teacher_id.exists' => 'المعلم المحدد غير موجود.',
            'year.required' => 'يجب اختيار السنة.',
            'month.required' => 'يجب اختيار الشهر.',
            'month.min' => 'رقم الشهر لا يمكن أن يكون أقل من 1.',
            'month.max' => 'رقم الشهر لا يمكن أن يكون أكبر من 12.',
            'is_paid.required' => 'يرجى تحديد هل تم الدفع أم لا.',
            'is_paid.boolean' => 'قيمة الدفع غير صحيحة.',
            'paid_at.date' => 'صيغة تاريخ الدفع غير صحيحة.',
            'items.*.date.date' => 'صيغة التاريخ غير صحيحة.',
        ];

        $data = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'year' => 'required',
            'month' => 'required|min:1|max:12',
            'is_paid' => 'required|boolean',
            'paid_at' => 'nullable|date',
            'items' => 'nullable|array',
            'items.*.title' => 'nullable|string',
            'items.*.value' => 'nullable|numeric|min:0',
            'items.*.type'  => 'nullable|in:add,deduct',
            'items.*.date'  => 'nullable|date',
        ], $messages);

        $teacher = Teacher::findOrFail($data['teacher_id']);
        $year = $data['year'];
        $month = $data['month'];
        $baseSalary = $teacher->salary ?? 0;
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;

        $absenceDays = $teacher->absences()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();

        $absenceDeduction = round(($baseSalary / $daysInMonth) * $absenceDays);

        // البنود
        $items = collect($data['items'] ?? [])->filter(function ($item) {
            return !empty($item['title']) && isset($item['value']);
        })->map(function ($item) {
            $value = (float) $item['value'];
            if (($item['type'] ?? 'add') === 'deduct') {
                $value = -abs($value);
            } else {
                $value = abs($value);
            }

            return [
                'title' => $item['title'],
                'value' => $value,
                'type'  => $item['type'] ?? 'add',
                'date'  => !empty($item['date']) ? $item['date'] : now()->format('Y-m-d'),
            ];
        })->values()->toArray();

        TeacherSalary::create([
            'teacher_id' => $teacher->id,
            'year' => $year,
            'month' => $month,
            'base_salary' => $baseSalary,
            'absence_deduction' => $absenceDeduction,
            'is_paid' => $data['is_paid'],
            'paid_at' => $data['paid_at'],
            'items' => $items,
        ]);

        return redirect()
            ->route('teacher-salaries.index')
            ->with('salary_added', true);
    }

    public function edit(TeacherSalary $salary)
    {
        return view('teacher_salaries.edit', compact('salary'));
    }

    public function update(Request $request, TeacherSalary $salary)
    {
        $messages = [
            'is_paid.required' => 'يرجى تحديد هل تم الدفع.',
            'is_paid.boolean' => 'قيمة الدفع غير صحيحة.',
            'paid_at.date' => 'صيغة تاريخ الدفع غير صحيحة.',
            'items.*.date.date' => 'صيغة التاريخ غير صحيحة.',
        ];

        $data = $request->validate([
            'is_paid' => 'required|boolean',
            'paid_at' => 'nullable|date',
            'items' => 'nullable|array',
            'items.*.title' => 'nullable|string',
            'items.*.value' => 'nullable|numeric|min:0',
            'items.*.type'  => 'nullable|in:add,deduct',
            'items.*.date'  => 'nullable|date',
        ], $messages);

        $items = collect($data['items'] ?? [])->filter(function ($item) {
            return !empty($item['title']) && isset($item['value']);
        })->map(function ($item) {
            $value = (float) $item['value'];
            if (($item['type'] ?? 'add') === 'deduct') {
                $value = -abs($value);
            } else {
                $value = abs($value);
            }

            return [
                'title' => $item['title'],
                'value' => $value,
                'type'  => $item['type'] ?? 'add',
                'date'  => !empty($item['date']) ? $item['date'] : now()->format('Y-m-d'),
            ];
        })->values()->toArray();

        $salary->update([
            'is_paid' => $data['is_paid'],
            'paid_at' => $data['paid_at'],
            'items' => $items,
        ]);

        return redirect()->route('teacher-salaries.index')->with('salary_updated', true);
    }

    public function destroy(TeacherSalary $salary)
    {
        $salary->delete();

        return redirect()
            ->route('teacher-salaries.index')
            ->with('salary_deleted', true);
    }
}
