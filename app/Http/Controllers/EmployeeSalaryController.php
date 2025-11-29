<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalary;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EmployeeSalaryController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);
        $activeTab = $request->input('duration', 'صباحي');
        $isPaid = $request->input('is_paid');

        $employees = Employee::with(['salaries' => function ($q) use ($year, $month, $isPaid) {
            $q->where('year', $year)->where('month', $month);
            if ($isPaid !== null && $isPaid !== '') {
                $q->where('is_paid', $isPaid);
            }
        }])
            ->where('duration', $activeTab)
            ->where('is_archived', false)
            // ✅ ترتيب أبجدي بالاسم + ترتيب احتياطي بالـ ID
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->whereDate('created_at', '<=', Carbon::create($year, $month)->endOfMonth())
            ->get();

        if ($isPaid !== null && $isPaid !== '') {
            $employees = $employees->filter(fn($e) => $e->salaries->isNotEmpty());
        }

        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return view('employee_salaries.index', compact('employees', 'months', 'year', 'month', 'activeTab', 'isPaid'));
    }

    public function create(Request $request)
    {
        // ✅ ترتيب أبجدي هنا أيضًا
        $employees = Employee::where('is_archived', false)
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $selectedEmployee = $request->filled('employee_id') ? Employee::find($request->employee_id) : null;

        return view('employee_salaries.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request)
    {
        $messages = [
            'employee_id.required' => 'يجب اختيار الموظف.',
            'year.required' => 'السنة مطلوبة.',
            'month.required' => 'الشهر مطلوب.',
            'is_paid.required' => 'يرجى تحديد حالة الدفع.',
            'items.*.title.required_with' => 'يرجى كتابة وصف البند عند إدخال قيمة.',
            'items.*.value.required_with' => 'يرجى كتابة قيمة البند عند إدخال وصف.',
        ];

        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'year' => 'required',
            'month' => 'required|min:1|max:12',
            'is_paid' => 'required|boolean',
            'paid_at' => 'nullable|date',
            'items' => 'nullable|array',
            'items.*.title' => 'required_with:items.*.value|nullable|string',
            'items.*.value' => 'required_with:items.*.title|nullable|numeric|min:0',
        ], $messages);

        $employee = Employee::findOrFail($data['employee_id']);
        $baseSalary = $employee->salary ?? 0;

        $existing = EmployeeSalary::where('employee_id', $employee->id)
            ->where('year', $data['year'])
            ->where('month', $data['month'])
            ->first();

        if ($existing) {
            return redirect()->route('employee-salaries.index')->with('salary_add_error', true);
        }

        $items = collect($data['items'] ?? [])->filter(fn($i) => !empty($i['title']) && isset($i['value']))->values()->toArray();

        EmployeeSalary::create([
            'employee_id' => $employee->id,
            'year' => $data['year'],
            'month' => $data['month'],
            'base_salary' => $baseSalary,
            'absence_deduction' => 0,
            'is_paid' => $data['is_paid'],
            'paid_at' => $data['paid_at'],
            'items' => $items,
        ]);

        return redirect()->route('employee-salaries.index')->with('salary_added', true);
    }

    public function edit(EmployeeSalary $salary)
    {
        return view('employee_salaries.edit', compact('salary'));
    }

    public function update(Request $request, EmployeeSalary $salary)
    {
        $data = $request->validate([
            'is_paid' => 'required|boolean',
            'paid_at' => 'nullable|date',
            'items' => 'nullable|array',
            'items.*.title' => 'required_with:items.*.value|nullable|string',
            'items.*.value' => 'required_with:items.*.title|nullable|numeric|min:0',
        ]);

        $items = collect($data['items'] ?? [])->filter(fn($i) => !empty($i['title']) && isset($i['value']))->values()->toArray();

        $salary->update([
            'is_paid' => $data['is_paid'],
            'paid_at' => $data['paid_at'],
            'items' => $items,
        ]);

        return redirect()->route('employee-salaries.index')->with('salary_updated', true);
    }

    public function destroy(EmployeeSalary $salary)
    {
        $salary->delete();
        return redirect()->route('employee-salaries.index')->with('salary_deleted', true);
    }
}
