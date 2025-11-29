<x-layout>
    <x-slot:title>بيانات الطالب - {{ $student->name }}</x-slot:title>
    <x-slot:heading>معلومات الطالب</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-5">
                <!-- Student Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="user-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded my-4"
                                     src="{{ asset('storage/' . $student->img) }}"
                                     height="110" width="110" alt="Student avatar" />
                                <div class="user-info text-center">
                                    <h4 class="mb-2">{{ $student->name }}</h4>
                                </div>
                            </div>
                        </div>

                        <h5 class="pb-2 border-bottom mb-4 mt-4">التفاصيل</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ الالتحاق:</span> {{ $student->submission_date }}</li>
                            <li class="mb-3"><span class="fw-medium me-2">رقم ولي الامر:</span> {{ $student->father_phone }}</li>
                            @if ($student->alt_father_phone)
                                <li class="mb-3"><span class="fw-medium me-2">رقم إضافي:</span> {{ $student->alt_father_phone }}</li>
                            @endif
                            <li class="mb-3"><span class="fw-medium me-2">حالة الطالب:</span>
                                <span class="badge bg-label-{{ $student->is_archived ? 'danger' : 'success' }}">
                                    {{ $student->is_archived ? 'مؤرشف' : 'مفعل' }}
                                </span>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">التسجيل الدراسي:</span>
                                <span class="badge bg-label-{{ $student->is_eligible ? 'success' : 'danger' }}">
                                    {{ $student->is_eligible ? 'مؤهل' : 'غير مؤهل' }}
                                </span>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">العمر:</span>
                                @php
                                    $birthdate = \Carbon\Carbon::parse($student->birthdate);
                                    $now = \Carbon\Carbon::now();
                                    $age = $birthdate->diff($now);
                                    echo $age->y . ' سنوات, ' . $age->m . ' أشهر, ' . $age->d . ' أيام';
                                @endphp
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ الميلاد:</span> {{ $student->birthdate }}</li>
                            <li class="mb-3"><span class="fw-medium me-2">محل الإقامة:</span> {{ $student->address }}</li>
                            <li class="mb-3"><span class="fw-medium me-2">الفترة:</span> {{ $student->duration }}</li>
                            <li class="mb-3"><span class="fw-medium me-2">الفصل:</span> {{ $student->schoolClass?->name ?? 'بدون فصل' }}</li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">الباص:</span>
                                {{ $student->bus ? $student->bus->driver_name : 'بدون باص' }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="col-xl-8 col-lg-7 col-md-7">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#invoices">الفواتير</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#grades">الاختبارات</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#absence">الغياب الشهري</a></li>
                    </ul>

                    <div class="tab-content">
                        {{-- فواتير --}}
                        <div class="tab-pane fade show active" id="invoices">
                            <x-tables.simple :rows="$student->studentInvoices" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>نوع الفاتورة</th>
                                    <th>الفصل</th>
                                    <th>إجمالي الفاتورة</th>
                                    <th>المسدد</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>التفاصيل</th>
                                </x-slot:thead>

                                @foreach ($student->studentInvoices as $i => $invoice)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ $invoice->kind }}</td>
                                        <td>{{ $invoice->term }}</td>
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
                                                <table class="table table-sm table-striped text-center">
                                                    <thead>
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
                                                            <td>{{ $item['type'] == 'add' ? 'إضافة' : 'خصم' }}</td>
                                                            <td>{{ $item['date'] ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </x-tables.simple>
                        </div>

                        {{-- درجات --}}
                        <div class="tab-pane fade" id="grades">
                            <x-tables.simple :rows="$grades" :pagination="false">
                                <x-slot:thead>
                                    <th>#</th>
                                    <th>الاختبار</th>
                                    <th>الوصف</th>
                                    <th>تاريخ الاختبار</th>
                                    <th>نوع الاختبار</th>
                                    <th>درجة الطالب</th>
                                    <th>الدرجة النهائية</th>
                                    <th>التقدير</th>
                                    <th>صورة الامتحان</th>
                                </x-slot:thead>

                                @foreach ($grades as $index => $grade)
                                    @php
                                        $percent = ($grade->mark / $grade->quiz->final_mark) * 100;
                                        $badge = match (true) {
                                            $percent >= 81 => ['success', 'ممتاز'],
                                            $percent >= 71 => ['primary', 'جيد جداً'],
                                            $percent >= 61 => ['info', 'جيد'],
                                            $percent >= 50 => ['warning', 'مقبول'],
                                            default => ['danger', 'راسب'],
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $grade->quiz->title }}</td>
                                        <td>{{ $grade->quiz->description ?? '-' }}</td>
                                        <td>{{ $grade->quiz->date }}</td>
                                        <td>{{ $grade->quiz->kind }}</td>
                                        <td>{{ $grade->mark }}</td>
                                        <td>{{ $grade->quiz->final_mark }}</td>
                                        <td>
                                            <span class="badge bg-label-{{ $badge[0] }}">{{ $badge[1] }}</span>
                                        </td>
                                        <td>
                                            @if($grade->quiz->img)
                                                <a href="{{ asset('storage/'.$grade->quiz->img) }}"
                                                   class="btn btn-sm btn-outline-info" download>
                                                    <i class="bx bx-download"></i> تحميل
                                                </a>
                                            @else
                                                <span class="text-muted">لا يوجد</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </x-tables.simple>

                        </div>

                        {{-- الغياب --}}
                        <div class="tab-pane fade" id="absence">
                            <div class="card">
                                <div class="card-body p-0">
                                    <x-absence-calendar :months="$months" :currentMonth="$currentMonth" :absences="$monthlyAbsence" :weeklyOffs="[5, 6]" offLabel="عطلة" />

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
