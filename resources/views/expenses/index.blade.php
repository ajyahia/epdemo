<x-layout>
    <x-slot:title>الحسابات</x-slot:title>
    <x-slot:heading>ملخص الحسابات</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">
            <x-page-header title="الحسابات" :button="['text' => '+ إضافة', 'route' => route('expenses.create')]" />

            <x-filters.container :action="route('expenses.index')">
                <div class="col-md-3">
                    <x-inputs.date name="start_date" class="form-control-sm" value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                                   placeholder="من تاريخ" />
                </div>
                <div class="col-md-3">
                    <x-inputs.date name="end_date" class="form-control-sm" value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                                   placeholder="إلى تاريخ" id="end-date" />
                </div>
                <div class="col-md-2">
                    <x-inputs.select name="type" class="form-control-sm">
                        <option value="">-- النوع --</option>
                        <option value="income" @selected(request('type') == 'income')>دخل</option>
                        <option value="outcome" @selected(request('type') == 'outcome')>مصروف</option>
                    </x-inputs.select>
                </div>
                <div class="col-md-2">
                    <x-inputs.select name="source" class="form-control-sm">
                        <option value="">-- المصدر --</option>
                        @foreach($sources as $key => $label)
                            <option value="{{ $key }}" @selected(request('source') == $key)>{{ $label }}</option>
                        @endforeach
                    </x-inputs.select>
                </div>
                <div class="col-md-2">
                    <x-inputs.select name="category" class="form-control-sm">
                        <option value="">-- التصنيف --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') == $category)>{{ $category }}</option>
                        @endforeach
                    </x-inputs.select>
                </div>
            </x-filters.container>
        </div>

        <div class="card mb-4">
            <div class="card-body row text-center">
                <div class="col-md-4">
                    <h6>إجمالي الإيرادات</h6>
                    <h4 class="text-success">{{ number_format($totalIncome) }} ج.م</h4>
                </div>
                <div class="col-md-4">
                    <h6>إجمالي المصروفات</h6>
                    <h4 class="text-danger">{{ number_format($totalOutcome) }} ج.م</h4>
                </div>
                <div class="col-md-4">
                    <h6>الرصيد الصافي</h6>
                    <h4 class="text-primary">{{ number_format($balance) }} ج.م</h4>
                </div>
            </div>
        </div>

        <div class="card pt-3">
            <h6 class="px-4 fw-bold">تفاصيل الحسابات المدخلة يدويًا</h6>
            <x-tables.simple :rows="$manualExpenses->sortByDesc('date')" :pagination="false">
                <x-slot:thead>
                    <th>#</th>
                    <th>النوع</th>
                    <th>التصنيف</th>
                    <th>الوصف</th>
                    <th>المبلغ</th>
                    <th>التاريخ</th>
                    <th>أنشأ بواسطة</th>
                    <th>الإجراءات</th>
                </x-slot:thead>

                @foreach ($manualExpenses->sortByDesc('date') as $index => $expense)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <span class="badge bg-label-{{ $expense->type == 'income' ? 'success' : 'danger' }}">
                                {{ $expense->type == 'income' ? 'دخل' : 'مصروف' }}
                            </span>
                        </td>
                        <td>{{ $expense->category ?? '-' }}</td>
                        <td>{{ $expense->description ?? '-' }}</td>
                        <td>{{ number_format($expense->amount) }}</td>
                        <td>{{ $expense->date->format('Y-m-d') }}</td>
                        <td>{{ $expense->creator->username ?? '—' }}</td>
                        <td>
                            <div class="dropdown">
                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('expenses.edit', $expense->id) }}">
                                        <i class="bx bx-edit-alt me-1"></i> تعديل
                                    </a>
                                    <form method="POST" action="{{ route('expenses.destroy', $expense->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item text-danger"
                                                onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                            <i class="bx bx-trash me-1"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-tables.simple>
        </div>
    </div>

    <x-alert-modal name="success" message="تم تنفيذ العملية بنجاح" />
</x-layout>
