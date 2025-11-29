<x-layout>
    <x-slot:title>إضافة مصروف / دخل</x-slot:title>
    <x-slot:heading>إضافة عملية مالية جديدة</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('expenses.store') }}" class="card">
                    @csrf
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </div>

                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">النوع</label>
                            <x-inputs.select name="type" required>
                                <option value="income">دخل</option>
                                <option value="outcome">مصروف</option>
                            </x-inputs.select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التصنيف</label>
                            <input type="text" name="category" class="form-control"
                                placeholder="مثلًا: صيانة، تبرع، إيجار...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="وصف العملية (اختياري)"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">المبلغ</label>
                            <input type="number" name="amount" class="form-control" required placeholder="جنيه مصري">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التاريخ</label>
                            <x-inputs.date name="date" required placeholder="YYYY-MM-DD" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
