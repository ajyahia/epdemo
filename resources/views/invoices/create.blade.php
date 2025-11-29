<x-layout>
    <x-slot:title>
        اضافة فاتورة
    </x-slot:title>
    <x-slot:heading>
        اضافة فاتورة
    </x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('invoices.store') }}" method="POST" class="card" id="invoiceForm">
                    @csrf

                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="student_id">الطالب</label>
                                        <x-inputs.search-select name="student_id" required>
                                            <option value="">اختر طالب</option>
                                            <optgroup label="صباحي">
                                                @foreach ($students->where('duration', 'صباحي') as $student)
                                                    <option value="{{ $student->id }}" {{ $studentId == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="مسائي">
                                                @foreach ($students->where('duration', 'مسائي') as $student)
                                                    <option value="{{ $student->id }}" {{ $studentId == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        </x-inputs.search-select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="term">الفصل الدراسي</label>
                                        <x-inputs.select id="term" name="term" required>
                                            <option value="الاول" selected>الأول</option>
                                            <option value="الثاني">الثاني</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="kind">نوع الفاتورة</label>
                                        <x-inputs.select id="kind" name="kind" required>
                                            <option value="شهري" selected>شهري</option>
                                            <option value="سنوي">سنوي</option>
                                            <option value="الترم الاول">الترم الأول</option>
                                            <option value="الترم الثاني">الترم الثاني</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="is_paid">تم الدفع؟</label>
                                        <x-inputs.select id="is_paid" name="is_paid" required>
                                            <option value="0" selected>لا</option>
                                            <option value="1">نعم</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="paid_at">تاريخ الدفع</label>
                                        <x-inputs.date name="paid_at" />
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold mb-3">تفاصيل الفاتورة</h6>

                                {{-- ✅ البنود --}}
                                <div id="dynamic-items">
                                    <div class="row g-3 invoice-item align-items-end">
                                        <div class="col-md-1 text-center">
                                            <span class="item-index fw-bold">1</span>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">الوصف</label>
                                            <input type="text" name="items[0][title]" class="form-control" required placeholder="الوصف">
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label">القيمة</label>
                                            <input type="number" name="items[0][price]" class="form-control" required min="0" placeholder="القيمة">
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label">النوع</label>
                                            <x-inputs.select name="items[0][type]" required>
                                                <option value="add">إضافة</option>
                                                <option value="deduct">خصم</option>
                                            </x-inputs.select>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">تاريخ البند</label>
                                            <x-inputs.date name="items[0][date]" value="{{ now('Africa/Cairo')->toDateString() }}" />
                                        </div>

                                        <div class="col-md-1">
                                            <label class="form-label d-block">&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-remove-item w-100">حذف</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ✅ سكريبت البنود --}}
    <script>
        let itemIndex = 1;
        const container = document.getElementById('dynamic-items');

        // 🔄 دالة لإعادة الترقيم بعد كل إضافة أو حذف
        function refreshIndexes() {
            const items = container.querySelectorAll('.invoice-item');
            items.forEach((item, i) => {
                item.querySelector('.item-index').textContent = i + 1;
            });
        }

        // ➕ إضافة بند جديد
        document.getElementById('add-item').addEventListener('click', function () {
            const today = new Date().toISOString().split('T')[0];

            const html = `
                <div class="row g-3 invoice-item mt-2 align-items-end">
                    <div class="col-md-1 text-center">
                        <span class="item-index fw-bold">${itemIndex + 1}</span>
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف" required>
                    </div>

                    <div class="col-md-2">
                        <input type="number" name="items[${itemIndex}][price]" class="form-control" placeholder="القيمة" required min="0">
                    </div>

                    <div class="col-md-2">
                        <select name="items[${itemIndex}][type]" class="form-select" required>
                            <option value="add">إضافة</option>
                            <option value="deduct">خصم</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="items[${itemIndex}][date]" class="form-control" value="${today}">
                    </div>

                    <div class="col-md-1">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-remove-item w-100">حذف</button>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            itemIndex++;
            refreshIndexes();
        });

        // 🗑 حذف بند
        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-remove-item')) {
                e.target.closest('.invoice-item').remove();
                refreshIndexes();
            }
        });
    </script>
</x-layout>
