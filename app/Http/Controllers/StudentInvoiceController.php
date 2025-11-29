<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->input('duration', 'صباحي');

        $query = StudentInvoice::with('student');

        $query->whereHas('student', function ($q) use ($activeTab) {
            if ($activeTab === 'archive') {
                $q->where('is_archived', 1);
            } else {
                $q->where('duration', $activeTab)->where('is_archived', 0);
            }
        });

        if ($request->filled('student_name')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->student_name . '%');
            });
        }

        if ($request->filled('kind')) {
            $query->where('kind', 'like', '%' . $request->kind . '%');
        }

        if ($request->filled('is_paid')) {
            $query->where('is_paid', $request->is_paid);
        }

        // ✅ ترتيب أبجدي حسب اسم الطالب، مع ترتيب احتياطي حسب ID الفاتورة
        $invoices = $query
            ->join('students', 'student_invoices.student_id', '=', 'students.id')
            ->orderBy('students.name', 'asc')
            ->orderBy('student_invoices.id', 'asc')
            ->select('student_invoices.*')
            ->paginate(20)
            ->withQueryString();

        return view('invoices.index', compact('invoices', 'activeTab'));
    }

    public function create($studentId = null)
    {
        // ✅ ترتيب أبجدي عند تحميل الطلاب في صفحة إنشاء الفاتورة
        $students = Student::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('invoices.create', compact('students', 'studentId'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'term'       => 'required|string|max:255',
            'kind'       => 'required|string|max:255',
            'created_at' => 'nullable|date',
            'is_paid'    => 'required|boolean',
            'paid_at'    => 'nullable|date|required_if:is_paid,1',
            'items' => 'required|array|min:1',
            'items.*.title' => 'required|string|max:255',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.type'  => 'required|in:add,deduct',
            'items.*.date'  => 'nullable|date',
        ]);

        $validated = $validator->validate();

        // ✅ لو البند ملهوش تاريخ نحطله تاريخ اليوم
        $items = collect($validated['items'])->map(function ($item) {
            if (empty($item['date'])) {
                $item['date'] = now()->toDateString();
            }
            return $item;
        })->toArray();

        // 🧮 الحسابات
        $total     = collect($items)->where('type', 'add')->sum('price');
        $paid      = collect($items)->where('type', 'deduct')->sum('price');
        $remaining = $total - $paid;

        // ⚡ حالة الدفع لو المتبقي = صفر
        $isPaid = $validated['is_paid'];
        $paidAt = $validated['paid_at'] ?? null;
        if ($remaining == 0 && $total > 0) {
            $isPaid = 1;
            $paidAt = now();
        }

        $data = [
            'student_id'       => $validated['student_id'],
            'term'             => $validated['term'],
            'kind'             => $validated['kind'],
            'items'            => $items,
            'amount'           => $total,
            'paid_amount'      => $paid,
            'remaining_amount' => $remaining,
            'is_paid'          => $isPaid,
            'paid_at'          => $paidAt,
        ];

        if (!empty($validated['created_at'])) {
            $data['created_at'] = $validated['created_at'];
        }

        StudentInvoice::create($data);

        return redirect()->route('invoices.index')->with('invoice_created', true);
    }

    public function edit(StudentInvoice $invoice)
    {
        // ✅ ترتيب أبجدي للطلاب في صفحة تعديل الفاتورة
        $students = Student::orderBy('name', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('invoices.edit', compact('invoice', 'students'));
    }

    public function update(Request $request, StudentInvoice $invoice)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'term'       => 'required|string|max:255',
            'kind'       => 'required|string|max:255',
            'created_at' => 'nullable|date',
            'is_paid'    => 'required|boolean',
            'paid_at'    => 'nullable|date|required_if:is_paid,1',
            'items' => 'required|array|min:1',
            'items.*.title' => 'required|string|max:255',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.type'  => 'required|in:add,deduct',
            'items.*.date'  => 'nullable|date',
        ]);

        $validated = $validator->validate();

        // ✅ لو البند ملهوش تاريخ نحطله تاريخ اليوم
        $items = collect($validated['items'])->map(function ($item) {
            if (empty($item['date'])) {
                $item['date'] = now()->toDateString();
            }
            return $item;
        })->values()->toArray();

        // 🧮 الحسابات
        $total     = collect($items)->where('type', 'add')->sum('price');
        $paid      = collect($items)->where('type', 'deduct')->sum('price');
        $remaining = $total - $paid;

        // ⚡ حالة الدفع لو المتبقي = صفر
        $isPaid = $validated['is_paid'];
        $paidAt = $validated['paid_at'] ?? null;
        if ($remaining == 0 && $total > 0) {
            $isPaid = 1;
            $paidAt = now();
        }

        $invoice->update([
            'student_id'       => $validated['student_id'],
            'term'             => $validated['term'],
            'kind'             => $validated['kind'],
            'items'            => $items,
            'amount'           => $total,
            'paid_amount'      => $paid,
            'remaining_amount' => $remaining,
            'is_paid'          => $isPaid,
            'paid_at'          => $paidAt,
            'created_at'       => $validated['created_at'] ?? $invoice->created_at,
        ]);

        return redirect()->route('invoices.index')->with('invoice_updated', true);
    }

    public function destroy(StudentInvoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('invoice_deleted', true);
    }
}
