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
     <?php $__env->slot('title', null, []); ?> بيانات المعلم - <?php echo e($teacher->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> معلومات المعلم <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-5">
                <!-- Teacher Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="user-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded my-4"
                                     src="<?php echo e(asset('storage/' . $teacher->img)); ?>"
                                     height="110" width="110" alt="Teacher avatar" />
                                <div class="user-info text-center">
                                    <h4 class="mb-2"><?php echo e($teacher->name); ?></h4>
                                </div>
                            </div>
                        </div>

                        <h5 class="pb-2 border-bottom mb-4 mt-4">التفاصيل</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3"><span class="fw-medium me-2">رقم الهاتف:</span> <?php echo e($teacher->phone_number); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">الحالة:</span>
                                <span class="badge bg-label-<?php echo e($teacher->is_archived ? 'danger' : 'success'); ?>">
                                    <?php echo e($teacher->is_archived ? 'مؤرشف' : 'مفعل'); ?>

                                </span>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">العمر:</span>
                                <?php
                                    $birthdate = \Carbon\Carbon::parse($teacher->birthdate);
                                    $now = \Carbon\Carbon::now();
                                    $age = $birthdate->diff($now);
                                    echo $age->y . ' سنوات, ' . $age->m . ' أشهر, ' . $age->d . ' أيام';
                                ?>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ الميلاد:</span> <?php echo e($teacher->birthdate); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">محل الإقامة:</span> <?php echo e($teacher->address); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">التخصص:</span> <?php echo e($teacher->subject); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">المؤهل العلمي:</span> <?php echo e($teacher->education); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ التعيين:</span> <?php echo e($teacher->hiring_date); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">الراتب الأساسي:</span> <?php echo e($teacher->salary); ?> ج</li>
                            <li class="mb-3"><span class="fw-medium me-2">الفترة:</span> <?php echo e($teacher->duration); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">الفصل:</span> <?php echo e($teacher->schoolClass?->name); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 col-md-7">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#salaries">الرواتب</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#absence">الغياب الشهري</a></li>
                    </ul>

                    <div class="tab-content">
                        
                        <div class="tab-pane table-responsive fade show active" id="salaries">
                            <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $salaries,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($salaries),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                 <?php $__env->slot('thead', null, []); ?> 
                                    <th>السنة</th>
                                    <th>الشهر</th>
                                    <th>الراتب الأساسي</th>
                                    <th>خصم الغياب</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الدفع</th>
                                 <?php $__env->endSlot(); ?>

                                <?php $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($salary->year); ?></td>
                                        <td><?php echo e($salary->month); ?></td>
                                        <td><?php echo e($salary->base_salary); ?> ج</td>
                                        <td><?php echo e($salary->absence_deduction ?? 0); ?> ج</td>
                                        <td><?php echo e($salary->base_salary - $salary->absence_deduction); ?> ج</td>
                                        <td>
                                            <span class="badge bg-label-<?php echo e($salary->is_paid ? 'success' : 'danger'); ?>">
                                                <?php echo e($salary->is_paid ? 'مدفوع' : 'غير مدفوع'); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e($salary->paid_at ?? '—'); ?></td>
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

                        
                        <div class="tab-pane fade" id="absence">
                            <div class="card">
                                <div class="card-body">
                                    <?php if (isset($component)) { $__componentOriginala468f1c0906969154c16681a379c5e33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala468f1c0906969154c16681a379c5e33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.absence-calendar','data' => ['months' => $months,'currentMonth' => $currentMonth,'absences' => $monthlyAbsence,'weeklyOffs' => [6],'offLabel' => 'عطلة']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('absence-calendar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['months' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($months),'currentMonth' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentMonth),'absences' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($monthlyAbsence),'weeklyOffs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([6]),'offLabel' => 'عطلة']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala468f1c0906969154c16681a379c5e33)): ?>
<?php $attributes = $__attributesOriginala468f1c0906969154c16681a379c5e33; ?>
<?php unset($__attributesOriginala468f1c0906969154c16681a379c5e33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala468f1c0906969154c16681a379c5e33)): ?>
<?php $component = $__componentOriginala468f1c0906969154c16681a379c5e33; ?>
<?php unset($__componentOriginala468f1c0906969154c16681a379c5e33); ?>
<?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
<?php /**PATH H:\backend\lms\resources\views/teachers/public-show.blade.php ENDPATH**/ ?>