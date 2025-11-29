<x-layout>
    <x-slot:title>إضافة راتب</x-slot:title>
    <x-slot:heading>إضافة راتب جديد</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">

                {{-- اختيار الموظف + السنة + الشهر --}}
                <form method="GET" action="{{ route('employee-salaries.create') }}" class="card mb-4">
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <x-back-button href="{{ route('employee-salaries.index') }}">
                                رواتب الموظفين
                            </x-back-button>

                        </div>
                    </div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">الموظف</label>
                            <x-inputs.search-select name="employee_id" onchange="this.form.submit()" required>

                                <option value="">اختر موظفاً</option>

                                <optgroup label="صباحي">
                                    @foreach ($employees->where('duration', 'صباحي') as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="مسائي">
                                    @foreach ($employees->where('duration', 'مسائي') as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </x-inputs.search-select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">السنة</label>
                            <x-inputs.select name="year" onchange="this.form.submit()" required>
                                @for ($y = now()->year; $y >= now()->year - 3; $y--)
                                    <option value="{{ $y }}"
                                        {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </x-inputs.select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الشهر</label>
                            <x-inputs.select name="month" onchange="this.form.submit()" required>
                                @foreach (range(1, 12) as $m)
                                    <option value="{{ $m }}"
                                        {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                    </div>
                </form>

                {{-- النموذج الرئيسي --}}
                @if ($selectedEmployee)
                    @php
                        $year = request('year', now()->year);
                        $month = request('month', now()->month);
                        $daysInMonth = \Carbon\Carbon::create($year, $month)->daysInMonth;
                        $baseSalary = $selectedEmployee->salary ?? 0;
                        $absenceDeduction = 0; // تخصم حسب سياسة الشركة أو تفعيل future logic
                    @endphp

                    <form method="POST" action="{{ route('employee-salaries.store') }}" class="card">
                        @csrf
                        <div class="card-header d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>

                        <div class="card-body">
                            <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">
                            <input type="hidden" name="year" value="{{ $year }}">
                            <input type="hidden" name="month" value="{{ $month }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">الراتب الأساسي</label>
                                    <input type="number" name="base_salary" value="{{ $baseSalary }}"
                                        class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">خصومات</label>
                                    <input type="number" name="absence_deduction" value="{{ $absenceDeduction }}"
                                        class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تم الدفع؟</label>
                                    <x-inputs.select name="is_paid" required>
                                        <option value="0">لا</option>
                                        <option value="1">نعم</option>
                                    </x-inputs.select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تاريخ الدفع</label>
                                    <x-inputs.date name="paid_at" placeholder="YYYY-MM-DD" />
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="fw-bold">تفاصيل إضافية</h6>
                            <div id="dynamic-items">
                                <div class="row g-3 salary-item align-items-end">
                                    <div class="col-md-5">
                                        <input type="text" name="items[0][title]" class="form-control"
                                            placeholder="الوصف">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="number" name="items[0][value]" class="form-control"
                                            placeholder="القيمة">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <script>
        let itemIndex = 1;

        document.getElementById("add-item")?.addEventListener("click", () => {
            const container = document.createElement("div");
            container.className = "row g-3 salary-item align-items-end mt-2";
            container.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف">
                </div>
                <div class="col-md-5">
                    <input type="number" name="items[${itemIndex}][value]" class="form-control" placeholder="القيمة">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                </div>
            `;
            document.getElementById("dynamic-items").appendChild(container);
            itemIndex++;
        });

        document.addEventListener("click", (e) => {
            if (e.target.classList.contains("btn-remove-item")) {
                e.target.closest(".salary-item").remove();
            }
        });
    </script>
</x-layout>
