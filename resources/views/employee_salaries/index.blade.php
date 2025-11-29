@php use Carbon\Carbon; @endphp

<x-layout>
    <x-slot:title>سجل الرواتب</x-slot:title>
    <x-slot:heading>سجل الرواتب الشهرية للموظفين</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">

            {{-- رأس الصفحة --}}
            <x-page-header title="سجل الرواتب" :button="['text' => '+ إضافة راتب', 'route' => route('employee-salaries.create')]" />

            {{-- الفلاتر --}}
            <x-filters.container action="{{ route('employee-salaries.index') }}">
                <input type="hidden" name="duration" value="{{ $activeTab }}">

                <div class="col-md-4">
                    <x-inputs.select name="year" id="year" class="selectpicker w-100 form-control-sm"
                                     data-style="btn-default">
                        @for ($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </x-inputs.select>
                </div>

                <div class="col-md-4">
                    <x-inputs.select name="is_paid" id="is_paid" class="selectpicker w-100 form-control-sm"
                                     data-style="btn-default">
                        <option value="">الكل</option>
                        <option value="1" {{ request('is_paid') == '1' ? 'selected' : '' }}>تم الدفع</option>
                        <option value="0" {{ request('is_paid') === '0' ? 'selected' : '' }}>لم يتم الدفع</option>
                    </x-inputs.select>
                </div>

            </x-filters.container>
        </div>

        <div class="card nav-align-top mb-4 pt-3">
            {{-- tabs --}}
            <x-tabs.duration :active="$activeTab" route="employee-salaries.index" :tabs="['صباحي', 'مسائي']" />

            {{-- الشهور --}}
            <ul class="nav nav-pills mb-3" role="tablist">
                @foreach ($months as $monthNum => $monthName)
                    <li class="nav-item">
                        <a class="nav-link {{ $monthNum == $month ? 'active' : '' }}"
                           href="{{ route('employee-salaries.index', ['year' => $year, 'month' => $monthNum, 'duration' => $activeTab, 'is_paid' => request('is_paid')]) }}">
                            {{ $monthName }}
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- الجدول --}}
            <div class="card">
                @php
                    // حساب الإجماليات
                    $totalBase = 0;
                    $totalDeduction = 0;
                    $totalNet = 0;

                    foreach ($employees as $employee) {
                        $salary = $employee->salaries->first();
                        if ($salary) {
                            $base = $salary->base_salary ?? 0;
                            $deduction = $salary->absence_deduction ?? 0;
                            $items = collect($salary->items ?? []);
                            $itemsSum = $items->sum('value');
                            $net = $base - $deduction + $itemsSum;

                            $totalBase += $base;
                            $totalDeduction += $deduction;
                            $totalNet += $net;
                        }
                    }
                @endphp

                <x-tables.simple :rows="$employees" :pagination="false">
                    <x-slot:thead>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الراتب الأساسي</th>
                        <th>خصم الغياب</th>
                        <th>تفاصيل إضافية</th>
                        <th>الصافي</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </x-slot:thead>

                    {{-- صف الإجماليات --}}
                    <tr class="table-light fw-bold">
                        <td colspan="2" class="text-center">الإجماليات</td>
                        <td>{{ number_format($totalBase) }}</td>
                        <td>{{ number_format($totalDeduction) }}</td>
                        <td>-</td>
                        <td>{{ number_format($totalNet) }}</td>
                        <td colspan="2"></td>
                    </tr>

                    {{-- بيانات الموظفين --}}
                    @foreach ($employees as $index => $employee)
                        @php
                            $salary = $employee->salaries->first();
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $employee->name }}</td>

                            @if ($salary)
                                @php
                                    $base = $salary->base_salary;
                                    $deduction = $salary->absence_deduction;
                                    $items = collect($salary->items ?? []);
                                    $itemsSum = $items->sum('value');
                                    $net = $base - $deduction + $itemsSum;
                                @endphp

                                <td>{{ number_format($base) }}</td>
                                <td>{{ number_format($deduction) }}</td>

                                {{-- تفاصيل إضافية بنفس أسلوب المعلمين --}}
                                <td>
                                    @if ($items->isNotEmpty())
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($items as $item)
                                                <li>
                                                    <strong>{{ $item['title'] ?? '-' }}:</strong>
                                                    {{ number_format($item['value'] ?? 0) }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>{{ number_format($net) }}</td>

                                <td>
                                    @if ($salary->is_paid)
                                        <span class="badge bg-label-success">تم الدفع</span>
                                    @else
                                        <span class="badge bg-label-danger">لم يُدفع</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="dropdown">
                                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item"
                                               href="{{ route('employee-salaries.edit', $salary->id) }}">
                                                <i class="bx bx-edit-alt me-1"></i> تعديل
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('employee-salaries.destroy', $salary->id) }}">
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
                            @else
                                <td colspan="5" class="text-center text-muted">لا يوجد بيانات</td>
                                <td>-</td>
                                <td>-</td>
                            @endif
                        </tr>
                    @endforeach
                </x-tables.simple>
            </div>
        </div>
    </div>

    {{-- Modals --}}
    <x-alert-modal name="salary_added" message="تم إضافة الراتب بنجاح" />
    <x-alert-modal name="salary_updated" message="تم تعديل بيانات الراتب بنجاح" />
    <x-alert-modal name="salary_deleted" message="تم حذف الراتب بنجاح" />
    <x-alert-modal name="salary_add_error" type="danger" message="لم يتم إضافة الراتب"
                   details="حدث خطأ أثناء حفظ البيانات أو الراتب مضاف مسبقاً." />
</x-layout>
