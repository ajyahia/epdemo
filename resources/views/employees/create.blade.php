<x-layout>
    <x-slot:title>إضافة موظف</x-slot:title>
    <x-slot:heading>إضافة موظف</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('employees.store') }}" class="card" enctype="multipart/form-data">
                    @csrf
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <button class="btn btn-primary">حفظ</button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 col-lg-8 mx-auto">

                            <h5 class="mb-3">1. البيانات الأساسية</h5>

                            <div class="col-md-6">
                                <label class="form-label" for="name">الاسم</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                                <x-form-err name="name" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="gender">النوع</label>
                                <x-inputs.select name="gender">
                                    <option value="ذكر" @selected(old('gender') == 'ذكر') selected>ذكر</option>
                                    <option value="أنثى" @selected(old('gender') == 'أنثى')>أنثى</option>
                                </x-inputs.select>
                                <x-form-err name="gender" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="phone">رقم الهاتف</label>
                                <input type="text" id="phone" name="phone" class="form-control">
                                <x-form-err name="phone" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="job_title">المسمى الوظيفي</label>
                                <input type="text" id="job_title" name="job_title" class="form-control">
                                <x-form-err name="job_title" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="duration">الفترة</label>
                                <x-inputs.select name="duration">
                                    <option value="صباحي" @selected(old('duration') == 'صباحي') selected>صباحي</option>
                                    <option value="مسائي" @selected(old('duration') == 'مسائي')>مسائي</option>
                                </x-inputs.select>
                                <x-form-err name="duration" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="salary">الراتب</label>
                                <input type="number" id="salary" name="salary" class="form-control">
                                <x-form-err name="salary" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="is_archived">هل الموظف مؤرشف؟</label>
                                <x-inputs.select name="is_archived">
                                    <option value="0" @selected(old('is_archived') == '0') selected>لا</option>
                                    <option value="1" @selected(old('is_archived') == '1')>نعم</option>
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
