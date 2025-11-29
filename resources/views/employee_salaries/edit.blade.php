<x-layout>
    <x-slot:title>تعديل الراتب</x-slot:title>
    <x-slot:heading>تعديل بيانات الراتب</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('employee-salaries.update', $salary) }}" class="card">
                    @csrf
                    @method('PUT')
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <button type="submit" class="btn btn-primary">تحديث</button>

                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">الموظف</label>
                                <input type="text" class="form-control" value="{{ $salary->employee->name }}"
                                    disabled>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">السنة</label>
                                <input type="text" class="form-control" value="{{ $salary->year }}" disabled>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">الشهر</label>
                                <input type="text" class="form-control" value="{{ $salary->month }}" disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">الراتب الأساسي</label>
                                <input type="number" class="form-control" value="{{ $salary->base_salary }}" disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">خصم</label>
                                <input type="number" class="form-control" value="{{ $salary->absence_deduction }}"
                                    disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">تم الدفع؟</label>
                                <x-inputs.select name="is_paid">
                                    <option value="0" @selected(old('is_paid', $salary->is_paid) == 0)>لا</option>
                                    <option value="1" @selected(old('is_paid', $salary->is_paid) == 1)>نعم</option>
                                </x-inputs.select>
                                <x-form-err name="is_paid" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">تاريخ الدفع</label>
                                <x-inputs.date name="paid_at"
                                    value="{{ old('paid_at', optional($salary->paid_at)->format('Y-m-d')) }}" />
                                <x-form-err name="paid_at" />
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold">تفاصيل إضافية</h6>
                        <div id="dynamic-items">
                            @php $itemIndex = 0; @endphp
                            @foreach (old('items', $salary->items ?? []) as $item)
                                <div class="row g-3 salary-item align-items-end mb-2">
                                    <div class="col-md-5">
                                        <input type="text" name="items[{{ $itemIndex }}][title]"
                                            class="form-control" value="{{ $item['title'] ?? '' }}" placeholder="الوصف">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="number" name="items[{{ $itemIndex }}][value]"
                                            class="form-control" value="{{ $item['value'] ?? '' }}"
                                            placeholder="القيمة">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                                    </div>
                                </div>
                                @php $itemIndex++; @endphp
                            @endforeach
                        </div>

                        <div class="mt-3">
                            <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = {{ $itemIndex ?? 1 }};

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
