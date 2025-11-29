<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\StudentInvoice;
use App\Models\TeacherSalary;
use App\Models\EmployeeSalary;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    /**
     * Display a listing of expenses with financial summary.
     */
    public function index(Request $request)
    {
        // Get date range (with automatic defaults if not provided)
        [$startDate, $endDate] = $this->parseDateRange($request);

        // Build unified transactions collection
        $transactions = $this->buildUnifiedTransactions($startDate, $endDate);

        // Apply filters
        $transactions = $this->applyFilters($transactions, $request);

        // Get unique categories and sources for filter dropdowns
        $categories = $this->getUniqueCategories($transactions);
        $sources = [
            'invoice' => 'فواتير الطلاب',
            'teacher_salary' => 'رواتب المعلمين',
            'employee_salary' => 'رواتب الموظفين',
            'manual_expense' => 'مصاريف يدوية',
        ];

        // Calculate totals from filtered transactions
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalOutcome = $transactions->where('type', 'outcome')->sum('amount');
        $balance = $totalIncome - $totalOutcome;

        // Separate manual expenses for the table (backward compatibility)
        $manualExpenses = Expense::betweenDates($startDate, $endDate)
            ->with('creator')
            ->orderBy('date', 'desc')
            ->orderBy('category', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->filter(function ($expense) use ($request) {
                // Apply same filters as transactions
                if ($request->filled('type') && $expense->type !== $request->type) {
                    return false;
                }
                if ($request->filled('category') && $expense->category !== $request->category) {
                    return false;
                }
                return true;
            });

        return view('expenses.index', compact(
            'transactions',
            'manualExpenses',
            'totalIncome',
            'totalOutcome',
            'balance',
            'startDate',
            'endDate',
            'categories',
            'sources'
        ));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create()
    {
        return view('expenses.create');
    }

    /**
     * Store a newly created expense.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:income,outcome',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        // Add created_by and source
        $data['created_by'] = auth()->id();
        $data['source'] = 'manual_expense';

        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'تم حفظ العملية بنجاح');
    }

    /**
     * Show the specified expense.
     */
    public function show(Expense $expense)
    {
        $expense->load('creator');
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    /**
     * Update the specified expense.
     */
    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'type' => 'required|in:income,outcome',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        // Do NOT update created_by or source on edit
        $expense->update($data);

        return redirect()->route('expenses.index')->with('success', 'تم تعديل العملية بنجاح');
    }

    /**
     * Remove the specified expense (soft delete).
     */
    public function destroy(Expense $expense)
    {
        $expense->delete(); // Soft delete

        return redirect()->route('expenses.index')->with('success', 'تم حذف العملية بنجاح');
    }

    /**
     * Build unified transactions collection from all financial sources.
     */
    private function buildUnifiedTransactions(Carbon $startDate, Carbon $endDate)
    {
        $transactions = collect();

        // 1. Student Invoices (income)
        $invoices = StudentInvoice::whereBetween('created_at', [$startDate, $endDate])->get();
        $transactions = $transactions->merge($invoices->map(function ($invoice) {
            return [
                'id' => $invoice->id,
                'type' => $invoice->type ?? 'income',
                'source' => $invoice->source ?? 'invoice',
                'category' => $invoice->category,
                'amount' => (int) $invoice->amount,
                'date' => Carbon::parse($invoice->created_at),
                'description' => null,
                'model' => $invoice,
                'model_type' => 'StudentInvoice',
            ];
        }));

        // 2. Teacher Salaries (outcome)
        $teacherSalaries = TeacherSalary::whereBetween('paid_at', [$startDate, $endDate])
            ->where('is_paid', true)
            ->get();
        $transactions = $transactions->merge($teacherSalaries->map(function ($salary) {
            $itemsTotal = collect($salary->items ?? [])->sum('value');
            $netSalary = $salary->base_salary - $salary->absence_deduction + $itemsTotal;

            return [
                'id' => $salary->id,
                'type' => $salary->type ?? 'outcome',
                'source' => $salary->source ?? 'teacher_salary',
                'category' => $salary->category ?? 'teacher_salary',
                'amount' => (int) $netSalary,
                'date' => Carbon::parse($salary->paid_at),
                'description' => null,
                'model' => $salary,
                'model_type' => 'TeacherSalary',
            ];
        }));

        // 3. Employee Salaries (outcome)
        $employeeSalaries = EmployeeSalary::whereBetween('paid_at', [$startDate, $endDate])
            ->where('is_paid', true)
            ->get();
        $transactions = $transactions->merge($employeeSalaries->map(function ($salary) {
            $itemsTotal = collect($salary->items ?? [])->sum('value');
            $computedAmount = $salary->base_salary - $salary->absence_deduction + $itemsTotal;

            return [
                'id' => $salary->id,
                'type' => $salary->type ?? 'outcome',
                'source' => $salary->source ?? 'employee_salary',
                'category' => $salary->category ?? 'employee_salary',
                'amount' => (int) $computedAmount,
                'date' => Carbon::parse($salary->paid_at),
                'description' => null,
                'model' => $salary,
                'model_type' => 'EmployeeSalary',
            ];
        }));

        // 4. Manual Expenses (income/outcome)
        $expenses = Expense::betweenDates($startDate, $endDate)->get();
        $transactions = $transactions->merge($expenses->map(function ($expense) {
            return [
                'id' => $expense->id,
                'type' => $expense->type,
                'source' => $expense->source ?? 'manual_expense',
                'category' => $expense->category,
                'amount' => (int) $expense->amount,
                'date' => Carbon::parse($expense->date),
                'description' => $expense->description,
                'model' => $expense,
                'model_type' => 'Expense',
            ];
        }));

        // Sort by date descending
        return $transactions->sortByDesc('date')->values();
    }

    /**
     * Apply filters to transactions collection.
     */
    private function applyFilters($transactions, Request $request)
    {
        // Filter by type
        if ($request->filled('type')) {
            $transactions = $transactions->where('type', $request->type);
        }

        // Filter by source
        if ($request->filled('source')) {
            $transactions = $transactions->where('source', $request->source);
        }

        // Filter by category
        if ($request->filled('category')) {
            $transactions = $transactions->where('category', $request->category);
        }

        return $transactions;
    }

    /**
     * Get unique categories from transactions.
     */
    private function getUniqueCategories($transactions)
    {
        return $transactions
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    /**
     * Parse and validate date range from request.
     * Returns [startDate, endDate] as Carbon instances.
     */
    private function parseDateRange(Request $request): array
    {
        // If dates are provided, use them
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();

            // Swap if start > end
            if ($startDate->gt($endDate)) {
                [$startDate, $endDate] = [$endDate, $startDate];
                $startDate->startOfDay();
                $endDate->endOfDay();
            }

            return [$startDate, $endDate];
        }

        // Otherwise, use automatic defaults
        return $this->getDefaultDateRange();
    }

    /**
     * Get default date range:
     * - start_date = January 1, 2025
     * - end_date = today
     */
    private function getDefaultDateRange(): array
    {
        $startDate = Carbon::parse('2025-01-01')->startOfDay();
        $endDate = now()->endOfDay();

        return [$startDate, $endDate];
    }
}
