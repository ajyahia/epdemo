<x-layout>
    <x-slot:title>تعديل بيانات الباص</x-slot:title>
    <x-slot:heading>تعديل بيانات الباص</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('buses.update', $bus->id) }}" method="POST" class="card">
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
                                        <label class="form-label" for="driver_name">اسم السائق</label>
                                        <input required type="text" id="driver_name" name="driver_name"
                                            class="form-control" value="{{ old('driver_name', $bus->driver_name) }}">
                                        <x-form-err name="driver_name" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="number_of_seats">عدد المقاعد</label>
                                        <input type="number" min="0" id="number_of_seats" name="number_of_seats"
                                            class="form-control"
                                            value="{{ old('number_of_seats', $bus->number_of_seats) }}">
                                        <x-form-err name="number_of_seats" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="taken_seats">المقاعد المشغولة</label>
                                        <input type="number" min="0" id="taken_seats" name="taken_seats"
                                            class="form-control" value="{{ old('taken_seats', $bus->taken_seats) }}">
                                        <x-form-err name="taken_seats" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="duration">الفترة</label>
                                        <x-inputs.select name="duration" required>
                                            <option value="صباحي" {{ $bus->duration == 'صباحي' ? 'selected' : '' }}>
                                                صباحي</option>
                                            <option value="مسائي" {{ $bus->duration == 'مسائي' ? 'selected' : '' }}>
                                                مسائي</option>
                                        </x-inputs.select>
                                        <x-form-err name="duration" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="is_archived">الحالة</label>
                                        <x-inputs.select name="is_archived" required>
                                            <option value="0" {{ $bus->is_archived == 0 ? 'selected' : '' }}>يعمل
                                            </option>
                                            <option value="1" {{ $bus->is_archived == 1 ? 'selected' : '' }}>مؤرشف
                                            </option>
                                        </x-inputs.select>
                                        <x-form-err name="is_archived" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
