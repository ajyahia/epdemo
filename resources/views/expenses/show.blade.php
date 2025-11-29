<x-layout>
    <x-slot:title>تفاصيل العملية</x-slot:title>
    <x-slot:heading>تفاصيل العملية المالية</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-label-secondary">
                        <h5 class="card-title mb-0">تفاصيل العملية</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">النوع</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-label-{{ $expense->type == 'income' ? 'success' : 'danger' }}">
                                        {{ $expense->type == 'income' ? 'دخل' : 'مصروف' }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">التصنيف</label>
                                <div class="form-control-plaintext">{{ $expense->category ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">المبلغ</label>
                                <div class="form-control-plaintext">{{ number_format($expense->amount) }} ج.م</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">التاريخ</label>
                                <div class="form-control-plaintext">{{ $expense->date->format('Y-m-d') }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">أنشأ بواسطة</label>
                                <div class="form-control-plaintext">{{ $expense->creator->username ?? '—' }}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الإنشاء</label>
                                <div class="form-control-plaintext">{{ $expense->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">الوصف</label>
                                <div class="form-control-plaintext">{{ $expense->description ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">رجوع</a>
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-primary">تعديل</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

