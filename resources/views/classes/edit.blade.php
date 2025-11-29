<x-layout>
    <x-slot:title>
        تعديل فصل - {{ $class->name }}
    </x-slot:title>
    <x-slot:heading>
        تعديل فصل - {{ $class->name }}
    </x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('classes.update', $class->id) }}" method="POST" class="card" id="classForm">
                    @csrf
                    @method('PUT')

                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">اسم الفصل</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $class->name) }}" required>
                                        <x-form-err name="name" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">عدد المقاعد</label>
                                        <input type="number" name="number_of_seats" class="form-control" min="0"
                                            value="{{ old('number_of_seats', $class->number_of_seats) }}" required>
                                        <x-form-err name="number_of_seats" />

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">المقاعد المشغولة</label>
                                        <input type="number" name="taken_seats" class="form-control" min="0"
                                            value="{{ old('taken_seats', $class->taken_seats) }}" required>
                                        <x-form-err name="taken_seats" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">المقاعد المتاحة (يُحسب تلقائيًا)</label>
                                        <input type="number" class="form-control"
                                            value="{{ $class->number_of_seats - $class->taken_seats }}" readonly>
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label">الفترة</label>
                                        <x-inputs.select name="duration" required>
                                            <option value="صباحي"
                                                {{ old('duration', $class->duration) == 'صباحي' ? 'selected' : '' }}>
                                                صباحي</option>
                                            <option value="مسائي"
                                                {{ old('duration', $class->duration) == 'مسائي' ? 'selected' : '' }}>
                                                مسائي</option>
                                        </x-inputs.select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">الحالة</label>
                                        <x-inputs.select name="is_archived" required>
                                            <option value="0"
                                                {{ old('is_archived', $class->is_archived) == 0 ? 'selected' : '' }}>
                                                يعمل</option>
                                            <option value="1"
                                                {{ old('is_archived', $class->is_archived) == 1 ? 'selected' : '' }}>لا
                                                يعمل</option>
                                        </x-inputs.select>
                                    </div>
                                </div>
                                <x-form-err name="is_archived" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
