<x-layout>
    <x-slot:title>تعديل كويز</x-slot:title>
    <x-slot:heading>تعديل بيانات الكويز</x-slot:heading>

    <div class="container-xxl container-p-y">
        <form method="POST" action="{{ route('quizzes.update', $quiz) }}" class="card" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-header d-flex justify-content-end bg-label-secondary">
                <button type="submit" class="btn btn-primary">تحديث</button>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    {{-- الصورة --}}
                    <div class="col-md-12">
                        <label class="form-label">صورة حالية</label><br>
                        @if ($quiz->img)
                            <img src="{{ Storage::url($quiz->img) }}" width="100" class="mb-2 rounded">
                        @else
                            <p class="text-muted">لا توجد صورة</p>
                        @endif
                        <input type="file" name="img" class="form-control" accept="image/*">
                        <x-form-err name="img" />
                    </div>

                    {{-- العنوان --}}
                    <div class="col-md-6">
                        <label class="form-label">عنوان الكويز</label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $quiz->title) }}" required>
                        <x-form-err name="title" />
                    </div>

                    {{-- نوع الكويز --}}
                    <div class="col-md-6">
                        <label class="form-label">نوع الكويز</label>
                        <x-inputs.select name="kind" required>
                            @foreach (['أسبوعي', 'شهري', 'نصف الترم', 'نهاية الترم', 'سنوي'] as $kind)
                                <option value="{{ $kind }}" @selected($quiz->kind === $kind)>{{ $kind }}
                                </option>
                            @endforeach
                        </x-inputs.select>

                        <x-form-err name="kind" />
                    </div>

                    {{-- وصف --}}
                    <div class="col-md-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $quiz->description) }}</textarea>
                        <x-form-err name="description" />
                    </div>

                    {{-- الدرجة النهائية --}}
                    <div class="col-md-6">
                        <label class="form-label">الدرجة النهائية</label>
                        <input type="number" name="final_mark" class="form-control"
                            value="{{ old('final_mark', $quiz->final_mark) }}" required>
                        <x-form-err name="final_mark" />
                    </div>

                    {{-- الفترة --}}
                    <div class="col-md-6">
                        <label class="form-label">الفترة</label>
                        <x-inputs.select name="duration" required>
                            <option value="صباحي" @selected($quiz->duration === 'صباحي')>صباحي</option>
                            <option value="مسائي" @selected($quiz->duration === 'مسائي')>مسائي</option>
                        </x-inputs.select>
                        <x-form-err name="duration" />
                    </div>

                    {{-- التاريخ --}}
                    <div class="col-md-6">
                        <label class="form-label">تاريخ الكويز</label>
                        <x-inputs.date name="date" value="{{ old('date', $quiz->date) }}" />
                        <x-form-err name="date" />
                    </div>
                    {{-- عرض الفئة المستهدفة (فصل أو طلاب) --}}
                    @if ($quiz->students->count())
                        @php
                            $firstStudent = $quiz->students->first();
                            $isClass =
                                $quiz->students->pluck('school_class_id')->unique()->count() === 1 &&
                                $quiz->students->count() ===
                                    $firstStudent->schoolClass->students()->where('duration', $quiz->duration)->count();
                        @endphp

                        @if ($isClass)
                            {{-- الكويز موجه لفصل --}}
                            <div class="col-md-6">
                                <label class="form-label">الفصل المستهدف</label>
                                <input type="text" class="form-control"
                                    value="{{ $firstStudent->schoolClass->name }}" disabled>
                            </div>
                        @else
                            {{-- الكويز موجه لمجموعة طلاب --}}
                            <div class="col-md-12">
                                <label class="form-label">الطلاب المستهدفون</label>
                                <x-tables.simple :rows="$quiz->students" :pagination="false">
                                    <x-slot:thead>
                                        <th>الاسم</th>
                                        <th>النوع</th>
                                        <th>الفصل</th>
                                    </x-slot:thead>

                                    @foreach ($quiz->students as $student)
                                        <tr>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->gender }}</td>
                                            <td>{{ optional($student->schoolClass)->name }}</td>
                                        </tr>
                                    @endforeach
                                </x-tables.simple>
                            </div>
                        @endif
                    @endif


                    {{-- ملاحظة: تعديل الطلاب والفصل مستبعد في edit حالياً لأن الطلاب ارتبطوا بالفعل --}}
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            لا يمكن تعديل الفئة المستهدفة أو الطلاب بعد إنشاء الكويز.
                            <br>
                            إذا كنت بحاجة لتغييرهم، قم بحذف الكويز وإعادة إنشائه.
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</x-layout>
