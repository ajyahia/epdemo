<x-layout>
    <x-slot:title>إضافة راتب</x-slot:title>
    <x-slot:heading>إضافة راتب جديد</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">

                {{-- اختيار المعلم + السنة + الشهر --}}
                <form method="GET" action="{{ route('teacher-salaries.create') }}" class="card mb-4">
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <x-back-button href="{{ route('teacher-salaries.index') }}">
                                رواتب المعلمين
                            </x-back-button>
                        </div>
                    </div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">المعلم</label>
                            <x-inputs.search-select name="teacher_id" onchange="this.form.submit()" required>
                                <option value="">اختر معلماً</option>
                                <optgroup label="صباحي">
                                    @foreach ($teachers->where('duration', 'صباحي') as $teacher)
                                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="مسائي">
                                    @foreach ($teachers->where('duration', 'مسائي') as $teacher)
                                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </x-inputs.search-select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">السنة</label>
                            <x-inputs.select name="year" onchange="this.form.submit()" required>
                                @for ($y = now()->year; $y >= now()->year - 3; $y--)
                                    <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </x-inputs.select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الشهر</label>
                            <x-inputs.search-select name="month" onchange="this.form.submit()" required>
                                @foreach (range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </x-inputs.search-select>
                        </div>
                    </div>
                </form>

                {{-- النموذج الرئيسي --}}
                @if ($selectedTeacher)
                    @php
                        $year = request('year', now()->year);
                        $month = request('month', now()->month);
                        $absenceDays = $selectedTeacher->absenceDaysForMonth($year, $month);
                        $absenceDeduction = $selectedTeacher->absenceDeduction($year, $month);
                    @endphp

                    <form method="POST" action="{{ route('teacher-salaries.store') }}" class="card">
                        @csrf
                        <div class="card-header d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>

                        <div class="card-body">
                            <input type="hidden" name="teacher_id" value="{{ $selectedTeacher->id }}">
                            <input type="hidden" name="year" value="{{ $year }}">
                            <input type="hidden" name="month" value="{{ $month }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">الراتب الأساسي</label>
                                    <input type="number" id="base-salary" name="base_salary"
                                           value="{{ $selectedTeacher->salary }}" class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">عدد أيام الغياب</label>
                                    <input type="number" id="absence-days" name="absence_days"
                                           value="{{ $absenceDays }}" class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">خصم الغياب</label>
                                    <input type="number" id="absence-deduction" name="absence_deduction"
                                           value="{{ $absenceDeduction }}" class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">الصافي بعد الخصم/الإضافي</label>
                                    <input type="number" id="net-salary" class="form-control bg-light fw-bold" value="0" readonly>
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
                                    <div class="col-md-3">
                                        <input type="text" name="items[0][title]" class="form-control" placeholder="الوصف">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="items[0][value]" class="form-control" placeholder="القيمة">
                                    </div>
                                    <div class="col-md-2">
                                        <x-inputs.select name="items[0][type]">
                                            <option value="add">إضافة</option>
                                            <option value="deduct">خصم</option>
                                        </x-inputs.select>
                                    </div>
                                    <div class="col-md-3">
                                        <x-inputs.date name="items[0][date]" placeholder="YYYY-MM-DD" />
                                    </div>
                                    <div class="col-md-1">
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

        function calculateNetSalary() {
            const baseSalary = parseFloat(document.getElementById("base-salary")?.value) || 0;
            const absenceDeduction = parseFloat(document.getElementById("absence-deduction")?.value) || 0;

            let itemsTotal = 0;
            document.querySelectorAll('#dynamic-items .salary-item').forEach(item => {
                const value = parseFloat(item.querySelector('input[name*="[value]"]')?.value) || 0;
                const type = item.querySelector('select[name*="[type]"]')?.value;
                if (type === "deduct") {
                    itemsTotal -= value;
                } else {
                    itemsTotal += value;
                }
            });

            const net = baseSalary - absenceDeduction + itemsTotal;
            document.getElementById("net-salary").value = net;
        }

        document.addEventListener("DOMContentLoaded", () => {
            calculateNetSalary();

            document.addEventListener("input", (e) => {
                if (e.target.matches('#dynamic-items input[name*="[value]"], #absence-deduction, #dynamic-items select[name*="[type]"]')) {
                    calculateNetSalary();
                }
            });

            document.getElementById("add-item")?.addEventListener("click", () => {
                const container = document.createElement("div");
                container.className = "row g-3 salary-item align-items-end mt-2";
                container.innerHTML = `
                    <div class="col-md-3">
                        <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="items[${itemIndex}][value]" class="form-control" placeholder="القيمة">
                    </div>
                    <div class="col-md-2">
                        <select name="items[${itemIndex}][type]" class="form-select">
                            <option value="add">إضافة</option>
                            <option value="deduct">خصم</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="items[${itemIndex}][date]" class="form-control" placeholder="YYYY-MM-DD">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                    </div>
                `;
                document.getElementById("dynamic-items").appendChild(container);
                itemIndex++;
            });

            document.addEventListener("click", (e) => {
                if (e.target.classList.contains("btn-remove-item")) {
                    e.target.closest(".salary-item").remove();
                    calculateNetSalary();
                }
            });
        });
    </script>
</x-layout>
