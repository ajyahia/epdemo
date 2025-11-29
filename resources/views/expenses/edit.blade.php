<x-layout>
    <x-slot:title>تعديل العملية</x-slot:title>
    <x-slot:heading>تعديل دخل أو مصروف</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('expenses.update', $expense->id) }}" class="card">
                    @csrf
                    @method('PUT')
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <div class="action-btn">
                            <button type="submit" class="btn btn-primary">تحديث</button>

                        </div>
                    </div>


                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">النوع</label>
                            <x-inputs.select name="type" required>
                                <option value="income" {{ $expense->type == 'income' ? 'selected' : '' }}>دخل</option>
                                <option value="outcome" {{ $expense->type == 'outcome' ? 'selected' : '' }}>مصروف
                                </option>
                            </x-inputs.select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التصنيف</label>
                            <input type="text" name="category" class="form-control"
                                value="{{ old('category', $expense->category) }}" placeholder="مثلًا: صيانة، تبرع...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description', $expense->description) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">المبلغ</label>
                            <input type="number" name="amount" class="form-control"
                                value="{{ old('amount', $expense->amount) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التاريخ</label>
                            <x-inputs.date name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}"
                                required />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
