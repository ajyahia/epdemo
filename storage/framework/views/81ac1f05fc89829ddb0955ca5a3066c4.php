<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> تعديل صلاحيات المعلم <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> تعديل صلاحيات المعلم: <?php echo e($teacher->name); ?> <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="<?php echo e(route('admin.permissions.update', $teacher)); ?>" class="card">
                    <?php echo csrf_field(); ?>
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <button class="btn btn-primary">حفظ التعديلات</button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 col-lg-8 mx-auto">

                            <h5 class="mb-3">1. بيانات تسجيل الدخول</h5>

                            <div class="col-md-6">
                                <label class="form-label" for="username">اسم المستخدم</label>
                                <input type="text" id="username" name="username" class="form-control"
                                    value="<?php echo e(old('username', $teacher->username)); ?>"
                                    placeholder="اتركه فارغاً لإزالة اسم المستخدم">
                                <small class="text-muted">اتركه فارغاً لإزالة اسم المستخدم</small>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'username']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'username']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7abcf07ef09a4af53c76465bcebb3273)): ?>
<?php $attributes = $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273; ?>
<?php unset($__attributesOriginal7abcf07ef09a4af53c76465bcebb3273); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7abcf07ef09a4af53c76465bcebb3273)): ?>
<?php $component = $__componentOriginal7abcf07ef09a4af53c76465bcebb3273; ?>
<?php unset($__componentOriginal7abcf07ef09a4af53c76465bcebb3273); ?>
<?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="password">كلمة المرور</label>
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="اتركه فارغاً للحفاظ على كلمة المرور الحالية">
                                <small class="text-muted">اتركه فارغاً للحفاظ على كلمة المرور الحالية (الحد الأدنى 6 أحرف)</small>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7abcf07ef09a4af53c76465bcebb3273)): ?>
<?php $attributes = $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273; ?>
<?php unset($__attributesOriginal7abcf07ef09a4af53c76465bcebb3273); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7abcf07ef09a4af53c76465bcebb3273)): ?>
<?php $component = $__componentOriginal7abcf07ef09a4af53c76465bcebb3273; ?>
<?php unset($__componentOriginal7abcf07ef09a4af53c76465bcebb3273); ?>
<?php endif; ?>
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
                                                <?php echo e(old('permissions.quiz_view', $teacher->permissions['quiz_view'] ?? false) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="quiz_view">
                                                عرض قائمة الكويزات
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_create]"
                                                id="quiz_create" value="1"
                                                <?php echo e(old('permissions.quiz_create', $teacher->permissions['quiz_create'] ?? false) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="quiz_create">
                                                إنشاء كويز
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_edit]"
                                                id="quiz_edit" value="1"
                                                <?php echo e(old('permissions.quiz_edit', $teacher->permissions['quiz_edit'] ?? false) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="quiz_edit">
                                                تعديل كويز
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[quiz_delete]"
                                                id="quiz_delete" value="1"
                                                <?php echo e(old('permissions.quiz_delete', $teacher->permissions['quiz_delete'] ?? false) ? 'checked' : ''); ?>>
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
                                                <?php echo e(old('permissions.grade_view', $teacher->permissions['grade_view'] ?? false) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="grade_view">
                                                عرض الدرجات
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[grade_edit]"
                                                id="grade_edit" value="1"
                                                <?php echo e(old('permissions.grade_edit', $teacher->permissions['grade_edit'] ?? false) ? 'checked' : ''); ?>>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>

<?php /**PATH I:\backend\lms\resources\views/permissions/edit.blade.php ENDPATH**/ ?>