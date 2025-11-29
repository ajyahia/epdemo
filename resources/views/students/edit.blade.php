@php
    use Illuminate\Support\Facades\Storage;
@endphp

<x-layout>
    <x-slot:title>تعديل طالب</x-slot:title>
    <x-slot:heading>تعديل طالب</x-slot:heading>

    <div class="container-xxl container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('students.update', $student->id) }}" class="card"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @if ($errors->has('general'))
                        <div class="alert alert-danger">
                            {{ $errors->first('general') }}
                        </div>
                    @endif

                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <h5 class="mb-4">1. البيانات الشخصية</h5>
                                <div class="row g-3">

                                    {{-- الصورة --}}
                                    <div class="card-body">
                                        <div class="d-flex align-items-start gap-4">
                                            <img src="{{ $student->img ? Storage::url($student->img) : asset('assets/img/academy/community.png') }}"
                                                alt="Avatar" class="d-block rounded" height="100" width="100"
                                                id="uploadedAvatar" />

                                            <div class="button-wrapper">
                                                <label for="upload" class="btn btn-primary me-2">
                                                    <span>تغيير الصورة</span>
                                                    <input type="file" id="upload" name="avatar" hidden
                                                        accept="image/*" />
                                                </label>
{{--                                                <button type="button" class="btn btn-outline-secondary"--}}
{{--                                                    onclick="resetImage()">مسح</button>--}}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- الاسم --}}
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">الاسم</label>
                                        <input type="text" id="name" name="name" class="form-control"
                                            value="{{ old('name', $student->name) }}" required />
                                        <x-form-err name="name" />
                                    </div>

                                    {{-- النوع --}}
                                    <div class="col-md-6">
                                        <label for="gender" class="form-label">النوع</label>
                                        <x-inputs.select name="gender" required>
                                            <option value="ذكر" @selected($student->gender === 'ذكر')>ذكر</option>
                                            <option value="أنثى" @selected($student->gender === 'أنثى' || $student->gender === 'انثى' || $student->gender === 'انثي')>أنثى</option>
                                        </x-inputs.select>
                                        <x-form-err name="gender" />
                                    </div>

                                    {{-- تاريخ الميلاد --}}
                                    <div class="col-md-6">
                                        <label for="birthdate" class="form-label">تاريخ الميلاد</label>
                                        <x-inputs.date name="birthdate" :value="$student->birthdate" />
                                        <x-form-err name="birthdate" />
                                    </div>

                                    {{-- رقم ولي الأمر --}}
                                    <div class="col-md-6">
                                        <label for="father_phone" class="form-label">رقم ولي الأمر</label>
                                        <input type="text" id="father_phone" name="father_phone" class="form-control"
                                            value="{{ old('father_phone', $student->father_phone) }}" />
                                        <x-form-err name="father_phone" />
                                    </div>

                                    {{-- رقم إضافي --}}
                                    <div class="col-md-6">
                                        <label for="alt_father_phone" class="form-label">رقم إضافي</label>
                                        <input type="text" id="alt_father_phone" name="alt_father_phone"
                                            class="form-control"
                                            value="{{ old('alt_father_phone', $student->alt_father_phone) }}" />
                                        <x-form-err name="alt_father_phone" />
                                    </div>

                                    {{-- محل الإقامة --}}
                                    <div class="col-md-6">
                                        <label for="address" class="form-label">محل الإقامة</label>
                                        <input type="text" id="address" name="address" class="form-control"
                                            value="{{ old('address', $student->address) }}" />
                                        <x-form-err name="address" />
                                    </div>
                                </div>

                                <hr />
                                <h5 class="my-4">2. بيانات أكاديمية</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="submission_date" class="form-label">تاريخ الالتحاق</label>
                                        <x-inputs.date
                                            name="submission_date"
                                            :value="optional($student->submission_date)->format('Y-m-d')" />
                                        <x-form-err name="submission_date" />
                                    </div>


                                    {{-- الفترة --}}
                                    <div class="col-md-6">
                                        <label for="duration" class="form-label">الفترة</label>
                                        <x-inputs.select name="duration" required>
                                            <option value="صباحي" @selected($student->duration === 'صباحي')>صباحي</option>
                                            <option value="مسائي" @selected($student->duration === 'مسائي')>مسائي</option>
                                        </x-inputs.select>
                                        <x-form-err name="duration" />
                                    </div>

                                    {{-- الفصل --}}
                                    <div class="col-md-6">
                                        <label for="school_class_id" class="form-label">الفصل</label>
                                        <x-inputs.search-select name="school_class_id" required>
                                            <option value="">اختر الفصل الدراسي</option>
                                            <optgroup label="صباحي">
                                                @foreach ($classes->where('duration', 'صباحي') as $class)
                                                    <option value="{{ $class->id }}" @selected($student->school_class_id == $class->id)>
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="مسائي">
                                                @foreach ($classes->where('duration', 'مسائي') as $class)
                                                    <option value="{{ $class->id }}" @selected($student->school_class_id == $class->id)>
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        </x-inputs.search-select>
                                        <x-form-err name="school_class_id" />
                                    </div>
                                    {{-- الباص --}}
                                    <div class="col-md-6">
                                        <label for="bus_id" class="form-label">الباص</label>
                                        <x-inputs.search-select name="bus_id">
                                            <option value="">بدون باص</option>

                                            <optgroup label="صباحي">
                                                @foreach ($buses->where('duration', 'صباحي') as $bus)
                                                    <option value="{{ $bus->id }}"
                                                        @selected(old('bus_id', $student->bus_id) == $bus->id)>
                                                        {{ $bus->driver_name }} ({{ $bus->available_seats }} متاح)
                                                    </option>
                                                @endforeach
                                            </optgroup>

                                            <optgroup label="مسائي">
                                                @foreach ($buses->where('duration', 'مسائي') as $bus)
                                                    <option value="{{ $bus->id }}"
                                                        @selected(old('bus_id', $student->bus_id) == $bus->id)>
                                                        {{ $bus->driver_name }} ({{ $bus->available_seats }} متاح)
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        </x-inputs.search-select>
                                        <x-form-err name="bus_id" />
                                    </div>

                                    {{-- مؤرشف؟ --}}
                                    <div class="col-md-6">
                                        <label for="is_archived" class="form-label">هل مؤرشف؟</label>
                                        <x-inputs.select name="is_archived">
                                            <option value="0" @selected(!$student->is_archived)>لا</option>
                                            <option value="1" @selected($student->is_archived)>نعم</option>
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
