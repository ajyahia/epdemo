<x-layout>
    <x-slot:title>تعديل صلاحيات المعلم</x-slot:title>
    <x-slot:heading>تعديل صلاحيات المعلم: {{ $teacher->name }}</x-slot:heading>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{ route('admin.permissions.update', $teacher) }}" class="card">
                    @csrf
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <button class="btn btn-primary">حفظ التعديلات</button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 col-lg-8 mx-auto">

                            <h5 class="mb-3">1. بيانات تسجيل الدخول</h5>

                            <div class="col-md-6">
                                <label class="form-label" for="username">اسم المستخدم</label>
                                <input type="text" id="username" name="username" class="form-control"
                                    value="{{ old('username', $teacher->username) }}"
                                    placeholder="اتركه فارغاً لإزالة اسم المستخدم">
                                <small class="text-muted">اتركه فارغاً لإزالة اسم المستخدم</small>
                                <x-form-err name="username" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="password">كلمة المرور</label>
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="اتركه فارغاً للحفاظ على كلمة المرور الحالية">
                                <small class="text-muted">اتركه فارغاً للحفاظ على كلمة المرور الحالية (الحد الأدنى 6 أحرف)</small>
                                <x-form-err name="password" />
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">2. صلاحيات المعلم</h5>

                            <div class="col-12">
                                <h6 class="mb-3">صلاحيات الكويزات</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_view]"
                                                id="quiz_view" value="1"
                                                {{ old('permissions.quiz_view', $teacher->permissions['quiz_view'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="quiz_view">
                                                عرض قائمة الكويزات
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_create]"
                                                id="quiz_create" value="1"
                                                {{ old('permissions.quiz_create', $teacher->permissions['quiz_create'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="quiz_create">
                                                إنشاء كويز
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_edit]"
                                                id="quiz_edit" value="1"
                                                {{ old('permissions.quiz_edit', $teacher->permissions['quiz_edit'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="quiz_edit">
                                                تعديل كويز
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_delete]"
                                                id="quiz_delete" value="1"
                                                {{ old('permissions.quiz_delete', $teacher->permissions['quiz_delete'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="quiz_delete">
                                                حذف كويز
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="mb-3">صلاحيات الدرجات</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[grade_view]"
                                                id="grade_view" value="1"
                                                {{ old('permissions.grade_view', $teacher->permissions['grade_view'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="grade_view">
                                                عرض الدرجات
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[grade_edit]"
                                                id="grade_edit" value="1"
                                                {{ old('permissions.grade_edit', $teacher->permissions['grade_edit'] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="grade_edit">
                                                تعديل الدرجات
                                            </label>
                                        </div>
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

