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
     <?php $__env->slot('title', null, []); ?> تسجيل الغياب <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> تسجيل غياب الطلاب <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <form method="POST" action="" class="card">
            <?php echo csrf_field(); ?>

            <div class="card-header d-flex justify-content-between align-items-center">
                <a href="#" class="btn btn-label-secondary">رجوع</a>
                <button type="submit" class="btn btn-primary">تسجيل الغياب</button>
            </div>

            <div class="card-body row g-3">

                
                <div class="col-md-6">
                    <label class="form-label">التاريخ</label>
                    <input type="date" name="date" value="<?php echo e(now()->toDateString()); ?>" class="form-control"
                        required>
                </div>

                
                <div class="col-md-6">
                    <label class="form-label">الفصل</label>
                    <select name="class_id" class="form-select" required>
                        <option value="1">فصل 1 (صباحي)</option>
                        <option value="2">فصل 2 (مسائي)</option>
                    </select>
                </div>

                
                <div class="col-md-12">
                    <label class="form-label">حدد الطلاب الغائبين</label>
                    <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => [['name' => 'أحمد علي', 'gender' => 'ذكر'], ['name' => 'سارة حسن', 'gender' => 'أنثى']],'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['name' => 'أحمد علي', 'gender' => 'ذكر'], ['name' => 'سارة حسن', 'gender' => 'أنثى']]),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                         <?php $__env->slot('thead', null, []); ?> 
                            <th></th>
                            <th>الاسم</th>
                            <th>النوع</th>
                         <?php $__env->endSlot(); ?>

                        <tr>
                            <td><input type="checkbox" name="absent_students[]" value="1"></td>
                            <td>أحمد علي</td>
                            <td>ذكر</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" name="absent_students[]" value="2"></td>
                            <td>سارة حسن</td>
                            <td>أنثى</td>
                        </tr>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $attributes = $__attributesOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $component = $__componentOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__componentOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>
                </div>

            </div>
        </form>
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
<?php /**PATH H:\backend\lms\resources\views/test.blade.php ENDPATH**/ ?>