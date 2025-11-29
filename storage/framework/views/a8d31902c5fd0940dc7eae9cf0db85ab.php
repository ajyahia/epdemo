<?php
$teacher = auth('teacher')->user();
$permissions = $teacher->permissions ?? [];
$canEdit = $permissions['grade_edit'] ?? false;
?>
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
     <?php $__env->slot('title', null, []); ?> درجات الكويز: <?php echo e($quiz->title); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> <?php echo e($canEdit ? 'تعديل درجات الطلاب' : 'عرض درجات الطلاب'); ?> - "<?php echo e($quiz->title); ?>" <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <?php if($canEdit): ?>
            <form method="POST" action="<?php echo e(route('teacher.quizzes.grades.update', $quiz)); ?>" class="card">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="card-header d-flex justify-content-end bg-label-secondary">
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                </div>

                <div class="card-body">
                    <?php if($grades->isEmpty()): ?>
                        <div class="alert alert-warning">
                            لا يوجد طلاب مرتبطين بهذا الكويز.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $grades,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($grades),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                 <?php $__env->slot('thead', null, []); ?> 
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>التقدير</th>
                                    <th>الدرجة</th>
                                 <?php $__env->endSlot(); ?>

                                <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($grade->student->name); ?></td>
                                        <td>
                                            <?php
                                                $studentGrade = $grade->mark;
                                                $finalGrade = $quiz->final_mark;
                                                $badgeClass = '';
                                                $badgeText = '';

                                                $percentage = $finalGrade > 0 ? ($studentGrade / $finalGrade) * 100 : 0;

                                                if ($percentage >= 81) {
                                                    $badgeClass = 'bg-label-success';
                                                    $badgeText = 'ممتاز';
                                                } elseif ($percentage >= 71) {
                                                    $badgeClass = 'bg-label-primary';
                                                    $badgeText = 'جيد جدا';
                                                } elseif ($percentage >= 61) {
                                                    $badgeClass = 'bg-label-info';
                                                    $badgeText = 'جيد';
                                                } elseif ($percentage >= 50) {
                                                    $badgeClass = 'bg-label-warning';
                                                    $badgeText = 'مقبول';
                                                } else {
                                                    $badgeClass = 'bg-label-danger';
                                                    $badgeText = 'راسب';
                                                }
                                            ?>

                                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeText); ?></span>
                                        </td>
                                        <td style="width: 150px;">
                                            <input type="number" 
                                                name="grades[<?php echo e($grade->id); ?>]"
                                                value="<?php echo e(old("grades.{$grade->id}", $grade->mark)); ?>"
                                                class="form-control form-control-sm" 
                                                min="0"
                                                style="width: 100px; min-width:100px; max-width:100px;"
                                                max="<?php echo e($quiz->final_mark); ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php endif; ?>
                </div>
            </form>
        <?php else: ?>
            
            <div class="card">
                <div class="card-body">
                    <?php if($grades->isEmpty()): ?>
                        <div class="alert alert-info">
                            لا يوجد طلاب مرتبطين بهذا الكويز.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $grades,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($grades),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                 <?php $__env->slot('thead', null, []); ?> 
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>التقدير</th>
                                    <th>الدرجة</th>
                                 <?php $__env->endSlot(); ?>

                                <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($grade->student->name); ?></td>
                                        <td>
                                            <?php
                                                $studentGrade = $grade->mark;
                                                $finalGrade = $quiz->final_mark;
                                                $badgeClass = '';
                                                $badgeText = '';

                                                $percentage = $finalGrade > 0 ? ($studentGrade / $finalGrade) * 100 : 0;

                                                if ($percentage >= 81) {
                                                    $badgeClass = 'bg-label-success';
                                                    $badgeText = 'ممتاز';
                                                } elseif ($percentage >= 71) {
                                                    $badgeClass = 'bg-label-primary';
                                                    $badgeText = 'جيد جدا';
                                                } elseif ($percentage >= 61) {
                                                    $badgeClass = 'bg-label-info';
                                                    $badgeText = 'جيد';
                                                } elseif ($percentage >= 50) {
                                                    $badgeClass = 'bg-label-warning';
                                                    $badgeText = 'مقبول';
                                                } else {
                                                    $badgeClass = 'bg-label-danger';
                                                    $badgeText = 'راسب';
                                                }
                                            ?>

                                            <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($badgeText); ?></span>
                                        </td>
                                        <td><?php echo e($grade->mark); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'success','message' => 'تم تحديث الدرجات بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'success','message' => 'تم تحديث الدرجات بنجاح']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal80f83d4a9986bd1d26c59a5b17058714)): ?>
<?php $attributes = $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714; ?>
<?php unset($__attributesOriginal80f83d4a9986bd1d26c59a5b17058714); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal80f83d4a9986bd1d26c59a5b17058714)): ?>
<?php $component = $__componentOriginal80f83d4a9986bd1d26c59a5b17058714; ?>
<?php unset($__componentOriginal80f83d4a9986bd1d26c59a5b17058714); ?>
<?php endif; ?>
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

<?php /**PATH I:\backend\lms\resources\views/teacher/quizzes/grades.blade.php ENDPATH**/ ?>