<x-layout>
    <x-slot:title>حسابي{{ isset($teacher) ? ' - ' . $teacher->name : '' }}</x-slot:title>
    <x-slot:heading>حسابي</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        @if(isset($teacher))
            {{-- Teacher Profile Layout --}}
            <div class="row">
                <!-- الكارد -->
                <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="user-avatar-section">
                                <div class="d-flex align-items-center flex-column">
                                    <img class="img-fluid rounded my-4" src="{{ $teacher->img ? asset('storage/' . $teacher->img) : asset('../assets/img/academy/community.png') }}"
                                         height="110" width="110" alt="User avatar" />
                                    <div class="user-info text-center">
                                        <h4 class="mb-2">{{ $teacher->name }}</h4>
                                    </div>
                                </div>
                            </div>

                            <h5 class="pb-2 border-bottom mb-4 mt-4">التفاصيل</h5>
                            <ul class="list-unstyled">
                                <li class="mb-3"><span class="fw-medium me-2">اسم المستخدم:</span> {{ $user->username }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">رقم الهاتف:</span> {{ $teacher->phone_number ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">الحالة:</span>
                                    <span class="badge bg-label-{{ $teacher->is_archived ? 'danger' : 'success' }}">
                                        {{ $teacher->is_archived ? 'مؤرشف' : 'مفعل' }}
                                    </span>
                                </li>
                                @if($teacher->birthdate)
                                <li class="mb-3"><span class="fw-medium me-2">العمر:</span>
                                    @php
                                        $birthdate = \Carbon\Carbon::parse($teacher->birthdate);
                                        $now = \Carbon\Carbon::now();
                                        $age = $birthdate->diff($now);
                                        echo $age->y . ' سنوات, ' . $age->m . ' أشهر, ' . $age->d . ' أيام';
                                    @endphp
                                </li>
                                <li class="mb-3"><span class="fw-medium me-2">تاريخ الميلاد:</span> {{ $teacher->birthdate }}</li>
                                @endif
                                <li class="mb-3"><span class="fw-medium me-2">محل الإقامة:</span> {{ $teacher->address ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">التخصص:</span> {{ $teacher->subject ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">المؤهل العلمي:</span> {{ $teacher->education ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">تاريخ التعيين:</span> {{ $teacher->hiring_date ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">الراتب الأساسي:</span> {{ $teacher->salary ?? '—' }} ج</li>
                                <li class="mb-3"><span class="fw-medium me-2">الفترة:</span> {{ $teacher->duration ?? '—' }}</li>
                                <li class="mb-3"><span class="fw-medium me-2">الفصل:</span> {{ $teacher->schoolClass?->name ?? '—' }}</li>
                            </ul>

                            <!-- رابط البروفايل العام -->
                            <div class="mt-3">
                                <label class="form-label fw-bold">رابط البروفايل العام</label>
                                <div class="input-group">
                                    <input type="text" class="form-control public-link-input"
                                           value="{{ route('teachers.public-show', $teacher) }}" readonly>
                                    <button class="btn btn-outline-secondary copy-btn" type="button">
                                        نسخ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- التابات -->
                <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
                    <div class="nav-align-top mb-4">
                        <ul class="nav nav-pills mb-3">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#salaries">الرواتب</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#absence">الغياب الشهري</a></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane table-responsive fade show active" id="salaries">
                                <x-tables.simple :rows="$salaries" :pagination="false">
                                    <x-slot:thead>
                                        <th>السنة</th><th>الشهر</th><th>الراتب الأساسي</th>
                                        <th>خصم الغياب</th><th>الإجمالي</th><th>الحالة</th><th>تاريخ الدفع</th>
                                    </x-slot:thead>
                                    @forelse ($salaries as $salary)
                                        <tr>
                                            <td>{{ $salary->year }}</td>
                                            <td>{{ $salary->month }}</td>
                                            <td>{{ $salary->base_salary }} ج</td>
                                            <td>{{ $salary->absence_deduction ?? 0 }} ج</td>
                                            <td>{{ $salary->base_salary - ($salary->absence_deduction ?? 0) }} ج</td>
                                            <td><span class="badge bg-label-{{ $salary->is_paid ? 'success' : 'danger' }}">{{ $salary->is_paid ? 'مدفوع' : 'غير مدفوع' }}</span></td>
                                            <td>{{ $salary->paid_at ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">لا توجد رواتب مسجلة</td>
                                        </tr>
                                    @endforelse
                                </x-tables.simple>
                            </div>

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

            @push('scripts')
                <script>
                    document.querySelectorAll('.copy-btn').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const input = btn.closest('.input-group').querySelector('.public-link-input');
                            input.select();
                            input.setSelectionRange(0, 99999);
                            document.execCommand("copy");
                            btn.textContent = "✅ تم النسخ";
                            setTimeout(() => { btn.textContent = "نسخ"; }, 1000);
                        });
                    });
                </script>
            @endpush
        @else
            {{-- Fallback: User Info Only --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">معلومات الحساب</h5>
                        </div>

                        <div class="card-body">
                            <div class="row g-3 col-lg-8 mx-auto">
                                <div class="col-12">
                                    <h5 class="mb-3">البيانات الأساسية</h5>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">اسم المستخدم</label>
                                        <div class="form-control-plaintext">
                                            {{ $user->username }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">تاريخ الإنشاء</label>
                                        <div class="form-control-plaintext">
                                            {{ $user->created_at->format('Y-m-d H:i:s') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">آخر تحديث</label>
                                        <div class="form-control-plaintext">
                                            {{ $user->updated_at->format('Y-m-d H:i:s') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <i class="bx bx-info-circle"></i> لا يوجد ملف معلم مرتبط بهذا الحساب.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layout>

