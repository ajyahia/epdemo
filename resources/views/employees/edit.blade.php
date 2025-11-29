<x-layout>
    <x-slot:title>تعديل بيانات الموظف</x-slot:title>
    <x-slot:heading>تعديل بيانات الموظف</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('employees.update', $employee) }}" class="card">
                    @csrf
                    @method('PUT')
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <button class="btn btn-primary">حفظ التعديلات</button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 col-lg-8 mx-auto">

                            <h5 class="mb-3">1. البيانات الأساسية</h5>

                            <div class="col-md-6">
                                <label class="form-label" for="name">الاسم</label>
                                <input type="text" id="name" name="name" class="form-control"
                                    value="{{ old('name', $employee->name) }}" required>
                                <x-form-err name="name" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="gender">النوع</label>
                                <x-inputs.select name="gender">
                                    <option value="ذكر" @selected(old('gender', $employee->gender) == 'ذكر')>ذكر</option>
                                    <option value="أنثى" @selected(old('gender', $employee->gender) == 'أنثى')>أنثى</option>
                                </x-inputs.select>
                                <x-form-err name="gender" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="phone">رقم الهاتف</label>
                                <input type="text" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone', $employee->phone) }}">
                                <x-form-err name="phone" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="job_title">المسمى الوظيفي</label>
                                <input type="text" id="job_title" name="job_title" class="form-control"
                                    value="{{ old('job_title', $employee->job_title) }}">
                                <x-form-err name="job_title" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="duration">الفترة</label>
                                <x-inputs.select name="duration">
                                    <option value="صباحي" @selected(old('duration', $employee->duration) == 'صباحي')>صباحي</option>
                                    <option value="مسائي" @selected(old('duration', $employee->duration) == 'مسائي')>مسائي</option>
                                </x-inputs.select>
                                <x-form-err name="duration" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="salary">الراتب</label>
                                <input type="number" id="salary" name="salary" class="form-control"
                                    value="{{ old('salary', $employee->salary) }}">
                                <x-form-err name="salary" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="is_archived">هل الموظف مؤرشف؟</label>
                                <x-inputs.select name="is_archived">
                                    <option value="0" @selected(old('is_archived', $employee->is_archived) == 0)>لا</option>
                                    <option value="1" @selected(old('is_archived', $employee->is_archived) == 1)>نعم</option>
                                </x-inputs.select>
                                <x-form-err name="is_archived" />
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
