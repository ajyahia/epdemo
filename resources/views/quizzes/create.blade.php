<x-layout>
    <x-slot:title>إضافة كويز</x-slot:title>
    <x-slot:heading>إضافة كويز جديد</x-slot:heading>

    <div class="container-xxl container-p-y">
        <form method="POST" action="{{ route('quizzes.store') }}" class="card" enctype="multipart/form-data">
            @csrf

            <div class="card-header d-flex justify-content-end bg-label-secondary">
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    {{-- الصورة --}}
                    <div class="col-md-12">
                        <label class="form-label">صورة</label>
                        <input type="file" name="img" class="form-control" accept="image/*">
                        <x-form-err name="img" />
                    </div>

                    {{-- العنوان --}}
                    <div class="col-md-6">
                        <label class="form-label">عنوان الكويز</label>
                        <input type="text" name="title" class="form-control" required>
                        <x-form-err name="title" />
                    </div>

                    {{-- نوع الكويز (شهري - أسبوعي ...) --}}
                    <div class="col-md-6">
                        <label class="form-label">نوع الكويز</label>
                        <x-inputs.select name="kind" required>
                            <option value="">اختر نوع الكويز</option>
                            <option value="أسبوعي">أسبوعي</option>
                            <option value="شهري">شهري</option>
                            <option value="نصف الترم">نصف الترم</option>
                            <option value="نهاية الترم">نهاية الترم</option>
                            <option value="سنوي">سنوي</option>
                        </x-inputs.select>
                        <x-form-err name="kind" />
                    </div>

                    {{-- وصف --}}
                    <div class="col-md-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                        <x-form-err name="description" />
                    </div>

                    {{-- الدرجة النهائية --}}
                    <div class="col-md-6">
                        <label class="form-label">الدرجة النهائية</label>
                        <input type="number" name="final_mark" class="form-control" required>
                        <x-form-err name="final_mark" />
                    </div>

                    {{-- الفترة --}}
                    <div class="col-md-6">
                        <label class="form-label">الفترة</label>
                        <x-inputs.select name="duration" required>
                            <option value="صباحي" selected>صباحي</option>
                            <option value="مسائي">مسائي</option>
                        </x-inputs.select>
                        <x-form-err name="duration" />
                    </div>

                    {{-- التاريخ --}}
                    <div class="col-md-6">
                        <label class="form-label">تاريخ الكويز</label>
                        <x-inputs.date name="date" />
                        <x-form-err name="date" />
                    </div>

                    {{-- تحديد نوع الاستهداف --}}
                    <div class="col-md-6">
                        <label class="form-label">موجه إلى</label>
                        <x-inputs.select name="target_type" required onchange="toggleTarget(this.value)">
                            <option value="">اختر الفئة المستهدفة</option>
                            <option value="student">طالب</option>
                            <option value="group">مجموعة طلاب</option>
                            <option value="class">فصل</option>
                        </x-inputs.select>
                        <x-form-err name="target_type" />
                    </div>
                    {{-- اختيار الفصل --}}
                    <div class="col-md-6 d-none" id="class-section">
                        <label for="class_id" class="form-label">الفصل</label>
                        <x-inputs.search-select name="class_id">
                            <option value="">اختر الفصل الدراسي</option>

                            <optgroup label="صباحي">
                                @foreach ($classes->where('duration', 'صباحي') as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </optgroup>

                            <optgroup label="مسائي">
                                @foreach ($classes->where('duration', 'مسائي') as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        </x-inputs.search-select>
                        <x-form-err name="class_id" />
                    </div>


                    {{-- اختيار الطلاب --}}
                    <div class="col-md-12 d-none" id="student-section">
                        <label class="form-label">اختر الطلاب</label>
                        <x-tables.simple :rows="$students" :pagination="false">
                            <x-slot:thead>
                                <th></th>
                                <th>الاسم</th>
                                <th>النوع</th>
                                <th>الفصل</th>
                                <th>الفترة</th>
                            </x-slot:thead>

                            @foreach ($students as $student)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                                    </td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->gender }}</td>
                                    <td>{{ optional($student->schoolClass)->name }}</td>
                                    <td>{{ $student->duration }}</td>
                                </tr>
                            @endforeach
                        </x-tables.simple>

                        <x-form-err name="student_ids" />
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleTarget(value) {
            document.getElementById('class-section').classList.add('d-none');
            document.getElementById('student-section').classList.add('d-none');

            if (value === 'class') {
                document.getElementById('class-section').classList.remove('d-none');
            } else if (value === 'group' || value === 'student') {
                document.getElementById('student-section').classList.remove('d-none');
            }
        }
    </script>
</x-layout>
