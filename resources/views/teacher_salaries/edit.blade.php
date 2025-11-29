<x-layout>
    <x-slot:title>تعديل الراتب</x-slot:title>
    <x-slot:heading>تعديل بيانات راتب المعلم</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <form method="POST" action="{{ route('teacher-salaries.update', $salary->id) }}" class="card">
            @csrf
            @method('PUT')

            <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                <div class="action-btn">
                    <button type="submit" class="btn btn-primary">تحديث</button>
                </div>
            </div>

            <div class="card-body">
                <input type="hidden" name="teacher_id" value="{{ $salary->teacher_id }}">
                <input type="hidden" name="year" value="{{ $salary->year }}">
                <input type="hidden" name="month" value="{{ $salary->month }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">اسم المعلم</label>
                        <input type="text" class="form-control" value="{{ $salary->teacher->name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الراتب الأساسي</label>
                        <input type="number" id="base-salary" name="base_salary" class="form-control"
                               value="{{ $salary->base_salary }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">خصم الغياب</label>
                        <input type="number" id="absence-deduction" name="absence_deduction" class="form-control"
                               value="{{ $salary->absence_deduction }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الصافي بعد الخصم/الإضافي</label>
                        <input type="number" id="net-salary" class="form-control bg-light fw-bold" value="0" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">تم الدفع؟</label>
                        <x-inputs.select name="is_paid" required>
                            <option value="0" {{ !$salary->is_paid ? 'selected' : '' }}>لا</option>
                            <option value="1" {{ $salary->is_paid ? 'selected' : '' }}>نعم</option>
                        </x-inputs.select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">تاريخ الدفع</label>
                        <x-inputs.date name="paid_at" :value="$salary->paid_at" placeholder="YYYY-MM-DD" />
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold">تفاصيل إضافية</h6>

                <div id="dynamic-items">
                    @forelse ($salary->items ?? [] as $i => $item)
                        @php
                            $type = $item['type'] ?? ($item['value'] < 0 ? 'deduct' : 'add');
                        @endphp
                        <div class="row g-3 salary-item align-items-end mt-2">
                            <div class="col-md-3">
                                <input type="text" name="items[{{ $i }}][title]" class="form-control"
                                       value="{{ $item['title'] }}" placeholder="الوصف">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="items[{{ $i }}][value]" class="form-control"
                                       value="{{ abs($item['value']) }}" placeholder="القيمة">
                            </div>
                            <div class="col-md-2">
                                <x-inputs.select name="items[{{ $i }}][type]">
                                    <option value="add" {{ $type === 'add' ? 'selected' : '' }}>إضافة</option>
                                    <option value="deduct" {{ $type === 'deduct' ? 'selected' : '' }}>خصم</option>
                                </x-inputs.select>
                            </div>
                            <div class="col-md-3">
                                <x-inputs.date name="items[{{ $i }}][date]"
                                               :value="$item['date'] ?? null"
                                               placeholder="YYYY-MM-DD" />
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                            </div>
                        </div>
                    @empty
                        <div class="row g-3 salary-item align-items-end mt-2">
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
                    @endforelse
                </div>

                <div class="mt-3">
                    <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let itemIndex = {{ count($salary->items ?? []) }};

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
            document.getElementById("net-salary").value = net.toFixed(2);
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
