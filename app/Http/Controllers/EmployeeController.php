<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $duration = $request->get('duration', 'صباحي');

        $query = Employee::query();

        // فلترة حسب التاب
        if ($duration === 'archive') {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false)
                ->where('duration', $duration);
        }

        // فلترة عامة بالاسم أو الهاتف أو العنوان أو الراتب
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('job_title', 'like', '%' . $request->q . '%')
                    ->orWhere('phone', 'like', '%' . $request->q . '%')
                    ->orWhere('salary', 'like', '%' . $request->q . '%');
            });
        }

        // فلترة النوع
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // فلترة المسمى الوظيفي
        if ($request->filled('job_title')) {
            $query->where('job_title', 'like', '%' . $request->job_title . '%');
        }

        // ✅ ترتيب أبجدي بالاسم + ترتيب احتياطي بالـ ID
        $employees = $query
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(20)
            ->withQueryString();

        $allEmployees = Employee::select('name', 'job_title', 'phone', 'salary')->get();
        $jobTitles = Employee::select('job_title')->distinct()->pluck('job_title');

        return view('employees.index', [
            'employees' => $employees,
            'allEmployees' => $allEmployees,
            'jobTitles' => $jobTitles,
            'activeTab' => $duration,
        ]);
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job_title' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'in:صباحي,مسائي'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:ذكر,أنثى'],
            'salary' => ['nullable', 'numeric'],
            'is_archived' => ['required', 'in:0,1'],
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.string' => 'الاسم يجب أن يكون نصًا',
            'job_title.required' => 'المسمى الوظيفي مطلوب',
            'duration.required' => 'الفترة مطلوبة',
            'duration.in' => 'الفترة يجب أن تكون صباحي أو مسائي',
            'phone.max' => 'رقم الهاتف لا يجب أن يتجاوز 20 رقمًا',
            'gender.in' => 'النوع يجب أن يكون ذكر أو أنثى',
            'salary.numeric' => 'الراتب يجب أن يكون رقمًا',
            'is_archived.required' => 'حقل الأرشفة مطلوب',
            'is_archived.in' => 'قيمة الأرشفة غير صالحة',
        ]);

        $validated['archived_at'] = $validated['is_archived'] ? now() : null;

        Employee::create($validated);

        return redirect()->route('employees.index')->with('employee_added', true);
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job_title' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'in:صباحي,مسائي'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:ذكر,أنثى'],
            'salary' => ['nullable', 'numeric'],
            'is_archived' => ['required', 'in:0,1'],
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.string' => 'الاسم يجب أن يكون نصًا',
            'job_title.required' => 'المسمى الوظيفي مطلوب',
            'duration.required' => 'الفترة مطلوبة',
            'duration.in' => 'الفترة يجب أن تكون صباحي أو مسائي',
            'phone.max' => 'رقم الهاتف لا يجب أن يتجاوز 20 رقمًا',
            'gender.in' => 'النوع يجب أن يكون ذكر أو أنثى',
            'salary.numeric' => 'الراتب يجب أن يكون رقمًا',
            'is_archived.required' => 'حقل الأرشفة مطلوب',
            'is_archived.in' => 'قيمة الأرشفة غير صالحة',
        ]);

        $validated['archived_at'] = $validated['is_archived'] ? now() : null;

        $employee->update($validated);

        return redirect()->route('employees.index')->with('employee_updated', true);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('employee_deleted', true);
    }

    public function show(Employee $employee)
    {
        //
    }
}
