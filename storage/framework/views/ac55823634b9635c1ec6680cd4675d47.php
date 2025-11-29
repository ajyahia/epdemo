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
     <?php $__env->slot('title', null, []); ?> إضافة موظف <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> إضافة موظف <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="<?php echo e(route('employees.store')); ?>" class="card" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end">
                        <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $attributes = $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $component = $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
                        <button class="btn btn-primary">حفظ</button>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 col-lg-8 mx-auto">

                            <h5 class="mb-3">1. البيانات الأساسية</h5>

                            <div class="col-md-6">
                                <label class="form-label" for="name">الاسم</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name']); ?>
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
                                <label class="form-label" for="gender">النوع</label>
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'gender']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'gender']); ?>
                                    <option value="ذكر" <?php if(old('gender') == 'ذكر'): echo 'selected'; endif; ?> selected>ذكر</option>
                                    <option value="أنثى" <?php if(old('gender') == 'أنثى'): echo 'selected'; endif; ?>>أنثى</option>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $attributes = $__attributesOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $component = $__componentOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__componentOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'gender']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'gender']); ?>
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
                                <label class="form-label" for="phone">رقم الهاتف</label>
                                <input type="text" id="phone" name="phone" class="form-control">
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone']); ?>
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
                                <label class="form-label" for="job_title">المسمى الوظيفي</label>
                                <input type="text" id="job_title" name="job_title" class="form-control">
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'job_title']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'job_title']); ?>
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
                                <label class="form-label" for="duration">الفترة</label>
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'duration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'duration']); ?>
                                    <option value="صباحي" <?php if(old('duration') == 'صباحي'): echo 'selected'; endif; ?> selected>صباحي</option>
                                    <option value="مسائي" <?php if(old('duration') == 'مسائي'): echo 'selected'; endif; ?>>مسائي</option>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $attributes = $__attributesOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $component = $__componentOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__componentOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'duration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'duration']); ?>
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
                                <label class="form-label" for="salary">الراتب</label>
                                <input type="number" id="salary" name="salary" class="form-control">
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'salary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salary']); ?>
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
                                <label class="form-label" for="is_archived">هل الموظف مؤرشف؟</label>
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'is_archived']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_archived']); ?>
                                    <option value="0" <?php if(old('is_archived') == '0'): echo 'selected'; endif; ?> selected>لا</option>
                                    <option value="1" <?php if(old('is_archived') == '1'): echo 'selected'; endif; ?>>نعم</option>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $attributes = $__attributesOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__attributesOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4e150f034db9bd45fe1495cb5234d541)): ?>
<?php $component = $__componentOriginal4e150f034db9bd45fe1495cb5234d541; ?>
<?php unset($__componentOriginal4e150f034db9bd45fe1495cb5234d541); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'is_archived']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_archived']); ?>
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
<?php /**PATH H:\backend\lms\resources\views/employees/create.blade.php ENDPATH**/ ?>