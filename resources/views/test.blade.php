<x-layout>
    <x-slot:title>تسجيل الغياب</x-slot:title>
    <x-slot:heading>تسجيل غياب الطلاب</x-slot:heading>

    <div class="container-xxl container-p-y">
        <form method="POST" action="" class="card">
            @csrf

            <div class="card-header d-flex justify-content-between align-items-center">
                <a href="#" class="btn btn-label-secondary">رجوع</a>
                <button type="submit" class="btn btn-primary">تسجيل الغياب</button>
            </div>

            <div class="card-body row g-3">

                {{-- التاريخ --}}
                <div class="col-md-6">
                    <label class="form-label">التاريخ</label>
                    <input type="date" name="date" value="{{ now()->toDateString() }}" class="form-control"
                        required>
                </div>

                {{-- الفصل --}}
                <div class="col-md-6">
                    <label class="form-label">الفصل</label>
                    <select name="class_id" class="form-select" required>
                        <option value="1">فصل 1 (صباحي)</option>
                        <option value="2">فصل 2 (مسائي)</option>
                    </select>
                </div>

                {{-- الطلاب (هارد كود) --}}
                <div class="col-md-12">
                    <label class="form-label">حدد الطلاب الغائبين</label>
                    <x-tables.simple :rows="[['name' => 'أحمد علي', 'gender' => 'ذكر'], ['name' => 'سارة حسن', 'gender' => 'أنثى']]" :pagination="false">
                        <x-slot:thead>
                            <th></th>
                            <th>الاسم</th>
                            <th>النوع</th>
                        </x-slot:thead>

                        <tr>
                            <td><input type="checkbox" name="absent_students[]" value="1"></td>
                            <td>أحمد علي</td>
                            <td>ذكر</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" name="absent_students[]" value="2"></td>
                            <td>سارة حسن</td>
                            <td>أنثى</td>
                        </tr>
                    </x-tables.simple>
                </div>

            </div>
        </form>
    </div>
</x-layout>
