<x-layout>
    <x-slot:title>تعديل فاتورة</x-slot:title>
    <x-slot:heading>تعديل بيانات الفاتورة</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('invoices.update', $invoice) }}" method="POST" class="card" id="invoiceForm">
                    @csrf
                    @method('PUT')

                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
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
                                                    <option value="{{ $student->id }}" {{ $invoice->student_id == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="مسائي">
                                                @foreach ($students->where('duration', 'مسائي') as $student)
                                                    <option value="{{ $student->id }}" {{ $invoice->student_id == $student->id ? 'selected' : '' }}>
                                                        {{ $student->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        </x-inputs.search-select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="term">الفصل الدراسي</label>
                                        <x-inputs.select name="term" required>
                                            <option value="الاول" {{ $invoice->term == 'الاول' ? 'selected' : '' }}>الأول</option>
                                            <option value="الثاني" {{ $invoice->term == 'الثاني' ? 'selected' : '' }}>الثاني</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="kind">نوع الفاتورة</label>
                                        <x-inputs.select name="kind" required>
                                            <option value="شهري" {{ $invoice->kind == 'شهري' ? 'selected' : '' }}>شهري</option>
                                            <option value="سنوي" {{ $invoice->kind == 'سنوي' ? 'selected' : '' }}>سنوي</option>
                                            <option value="الترم الاول" {{ $invoice->kind == 'الترم الاول' ? 'selected' : '' }}>الترم الأول</option>
                                            <option value="الترم الثاني" {{ $invoice->kind == 'الترم الثاني' ? 'selected' : '' }}>الترم الثاني</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="is_paid">تم الدفع؟</label>
                                        <x-inputs.select name="is_paid" required>
                                            <option value="0" {{ !$invoice->is_paid ? 'selected' : '' }}>لا</option>
                                            <option value="1" {{ $invoice->is_paid ? 'selected' : '' }}>نعم</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="paid_at">تاريخ الدفع</label>
                                        <x-inputs.date name="paid_at" value="{{ old('paid_at', optional($invoice->paid_at)->format('Y-m-d')) }}" />
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold mb-3">تفاصيل الفاتورة</h6>

                                {{-- ✅ البنود --}}
                                <div id="dynamic-items">
                                    @foreach ($invoice->items as $index => $item)
                                        <div class="row g-3 invoice-item align-items-end">
                                            <div class="col-md-1 text-center">
                                                <span class="item-index fw-bold">{{ $loop->iteration }}</span>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">الوصف</label>
                                                <input type="text" name="items[{{ $index }}][title]" class="form-control" value="{{ $item['title'] }}" required>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">القيمة</label>
                                                <input type="number" name="items[{{ $index }}][price]" class="form-control" value="{{ $item['price'] }}" required min="0">
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">النوع</label>
                                                <x-inputs.select name="items[{{ $index }}][type]" required>
                                                    <option value="add" {{ $item['type'] === 'add' ? 'selected' : '' }}>إضافة</option>
                                                    <option value="deduct" {{ $item['type'] === 'deduct' ? 'selected' : '' }}>خصم</option>
                                                </x-inputs.select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">تاريخ البند</label>
                                                <x-inputs.date name="items[{{ $index }}][date]" value="{{ $item['date'] ?? now('Africa/Cairo')->toDateString() }}" />
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label d-block">&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-remove-item w-100">حذف</button>
                                            </div>
                                        </div>
                                    @endforeach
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
        let itemIndex = {{ count($invoice->items) }};
        const container = document.getElementById('dynamic-items');

        // 🔄 إعادة الترقيم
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
