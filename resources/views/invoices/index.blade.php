@php use Carbon\Carbon; @endphp
<x-layout>
    <x-slot:title>قائمة الفواتير</x-slot:title>
    <x-slot:heading>عرض فواتير الطلاب</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <x-tabs.duration :active="$activeTab" route="invoices.index" />
            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        <x-page-header title="قائمة الفواتير" :button="['text' => '+ إضافة فاتورة', 'route' => route('invoices.create')]" />

                        {{-- الفلاتر --}}
                        <x-filters.container action="{{ route('invoices.index') }}">
                            <input type="hidden" name="duration" value="{{ $activeTab }}">

                            <div class="col-md-3">
                                <input type="text" name="student_name" class="form-control form-control-sm"
                                       placeholder="اسم الطالب" value="{{ request('student_name') }}">
                            </div>
                            <div class="col-md-3">
                                <x-inputs.select name="is_paid" class="form-control-sm">
                                    <option value="">-- حالة الدفع --</option>
                                    <option value="1" {{ request('is_paid') === '1' ? 'selected' : '' }}>مدفوع</option>
                                    <option value="0" {{ request('is_paid') === '0' ? 'selected' : '' }}>غير مدفوع</option>
                                </x-inputs.select>
                            </div>

                            <div class="col-md-3">
                                <x-inputs.select name="kind" class="form-control-sm">
                                    <option value="">-- اختر نوع الفاتورة --</option>
                                    <option value="شهري" {{ request('kind') == 'شهري' ? 'selected' : '' }}>شهري</option>
                                    <option value="سنوي" {{ request('kind') == 'سنوي' ? 'selected' : '' }}>سنوي</option>
                                    <option value="الترم الاول" {{ request('kind') == 'الترم الاول' ? 'selected' : '' }}>الترم الأول</option>
                                    <option value="الترم الثاني" {{ request('kind') == 'الترم الثاني' ? 'selected' : '' }}>الترم الثاني</option>
                                </x-inputs.select>
                            </div>
                        </x-filters.container>

                        {{-- الجدول --}}
                        <div class="table-responsive text-nowrap">
                            @php
                                $totalAmount = $invoices->sum('amount');
                                $totalPaid = $invoices->sum('paid_amount');
                                $totalRemaining = $invoices->sum('remaining_amount');
                            @endphp

                            <x-tables.simple :rows="$invoices" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>نوع الفاتورة</th>
                                    <th>إجمالي الفاتورة</th>
                                    <th>المسدد</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>التفاصيل</th>
                                    <th>إجراءات</th>
                                </x-slot:thead>

                                {{-- صف الإجماليات --}}
                                <tr class="table-light fw-bold text-center">
                                    <td colspan="3">الإجماليات</td>
                                    <td>{{ number_format($totalAmount) }} ج</td>
                                    <td>{{ number_format($totalPaid) }} ج</td>
                                    <td>{{ number_format($totalRemaining) }} ج</td>
                                    <td colspan="3"></td>
                                </tr>

                                {{-- بيانات الفواتير --}}
                                @foreach ($invoices as $index => $invoice)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $invoice->student->name }}</td>
                                        <td>{{ $invoice->kind }}</td>
                                        <td>{{ $invoice->amount }} ج</td>
                                        <td>{{ $invoice->paid_amount }} ج</td>
                                        <td>{{ $invoice->remaining_amount }} ج</td>
                                        <td>
                                            @if ($invoice->remaining_amount <= 0)
                                                <span class="badge bg-label-success">مدفوع</span>
                                            @else
                                                <span class="badge bg-label-danger">غير مدفوع</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#items{{ $invoice->id }}">
                                                عرض
                                            </button>
                                            <div id="items{{ $invoice->id }}" class="collapse mt-2">
                                                <table class="table table-sm table-bordered text-center mb-0">
                                                    <thead class="table-light">
                                                    <tr>
                                                        <th>الوصف</th>
                                                        <th>القيمة</th>
                                                        <th>النوع</th>
                                                        <th>التاريخ</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($invoice->items as $item)
                                                        <tr>
                                                            <td>{{ $item['title'] }}</td>
                                                            <td>{{ $item['price'] }} ج</td>
                                                            <td>
                                                                    <span class="badge bg-label-{{ $item['type'] == 'add' ? 'success' : 'warning' }}">
                                                                        {{ $item['type'] == 'add' ? 'إضافة' : 'خصم' }}
                                                                    </span>
                                                            </td>
                                                            <td>{{ $item['date'] ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">

                                                {{-- زر الاتصال بولي الأمر --}}
                                                @if ($invoice->student->father_phone)
                                                    <a href="tel:{{ $invoice->student->father_phone }}"
                                                       class="btn btn-success btn-sm"
                                                       title="اتصال بولي الأمر ({{ $invoice->student->father_phone }})">
                                                        <i class="bx bx-phone"></i>
                                                    </a>
                                                @else
                                                    <button class="btn btn-secondary btn-sm" disabled title="لا يوجد رقم ولي أمر">
                                                        <i class="bx bx-phone-off"></i>
                                                    </button>
                                                @endif

                                                {{-- باقي الإجراءات --}}
                                                <div class="dropdown">
                                                    <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('invoices.edit', $invoice) }}">
                                                            <i class="bx bx-edit-alt me-1"></i> تعديل
                                                        </a>
                                                        <form method="POST" action="{{ route('invoices.destroy', $invoice) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="dropdown-item text-danger"
                                                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                                <i class="bx bx-trash me-1"></i> حذف
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </x-tables.simple>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- التنبيهات --}}
        <x-alert-modal name="invoice_created" message="تم إضافة الفاتورة بنجاح" />
        <x-alert-modal name="invoice_updated" message="تم تعديل بيانات الفاتورة بنجاح" />
        <x-alert-modal name="invoice_deleted" message="تم حذف الفاتورة بنجاح" />
    </div>
</x-layout>
