<?php use Carbon\Carbon; ?>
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
     <?php $__env->slot('title', null, []); ?> سجل الغياب الشهري <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> سجل الغياب الشهري للموظفين <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">
            <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'سجل الغياب الشهري']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'سجل الغياب الشهري']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal5cac1817687dd738aefd769e1fde3334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5cac1817687dd738aefd769e1fde3334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filters.container','data' => ['action' => ''.e(route('employee-absence.monthly')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filters.container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('employee-absence.monthly')).'']); ?>
                <input type="hidden" name="duration" value="<?php echo e($activeTab); ?>">
                <div class="col-md-4">
                    <label for="selectpickerBasic" class="form-label">السنة</label>
                    <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'year','class' => 'form-control-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'year','class' => 'form-control-sm']); ?>
                        <?php for($y = now()->year; $y >= now()->year - 3; $y--): ?>
                            <option value="<?php echo e($y); ?>" <?php echo e($y == $year ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                        <?php endfor; ?>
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
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5cac1817687dd738aefd769e1fde3334)): ?>
<?php $attributes = $__attributesOriginal5cac1817687dd738aefd769e1fde3334; ?>
<?php unset($__attributesOriginal5cac1817687dd738aefd769e1fde3334); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5cac1817687dd738aefd769e1fde3334)): ?>
<?php $component = $__componentOriginal5cac1817687dd738aefd769e1fde3334; ?>
<?php unset($__componentOriginal5cac1817687dd738aefd769e1fde3334); ?>
<?php endif; ?>
        </div>

        <div class="card nav-align-top mb-4 pt-3">
            <?php if (isset($component)) { $__componentOriginal0acf4934842a8085cfb08b222866a404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0acf4934842a8085cfb08b222866a404 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs.duration','data' => ['active' => $activeTab,'route' => 'employee-absence.monthly','tabs' => ['صباحي', 'مسائي']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs.duration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeTab),'route' => 'employee-absence.monthly','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['صباحي', 'مسائي'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0acf4934842a8085cfb08b222866a404)): ?>
<?php $attributes = $__attributesOriginal0acf4934842a8085cfb08b222866a404; ?>
<?php unset($__attributesOriginal0acf4934842a8085cfb08b222866a404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0acf4934842a8085cfb08b222866a404)): ?>
<?php $component = $__componentOriginal0acf4934842a8085cfb08b222866a404; ?>
<?php unset($__componentOriginal0acf4934842a8085cfb08b222866a404); ?>
<?php endif; ?>

            <ul class="nav nav-pills mb-3" role="tablist">
                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthNum => $monthName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item">
                        <button class="nav-link <?php echo e($monthNum == $currentMonth ? 'active' : ''); ?>" data-bs-toggle="tab"
                                data-bs-target="#month-<?php echo e($monthNum); ?>">
                            <?php echo e($monthName); ?>

                        </button>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <div class="tab-content border-0 p-0">
                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthNum => $monthName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $daysInMonth = Carbon::create($year, $monthNum)->daysInMonth; ?>
                    <div class="tab-pane fade <?php echo e($monthNum == $currentMonth ? 'show active' : ''); ?>"
                         id="month-<?php echo e($monthNum); ?>">
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <?php if($employees->isNotEmpty()): ?>
                                    <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $employees,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($employees),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                         <?php $__env->slot('thead', null, []); ?> 
                                            <th>#</th>
                                            <th>الاسم</th>
                                            <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                                <?php $carbonDate = Carbon::create($year, $monthNum, $day); ?>
                                                <th class="text-center">
                                                    <?php echo e($day); ?><br>
                                                    <small class="text-muted"><?php echo e($carbonDate->format('D')); ?></small>
                                                </th>
                                            <?php endfor; ?>
                                         <?php $__env->endSlot(); ?>

                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($index + 1); ?></td>
                                                <td><?php echo e($employee->name); ?></td>
                                                <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                                    <?php
                                                        $carbonDate = Carbon::create($year, $monthNum, $day);
                                                        $date = $carbonDate->toDateString();
                                                        $record = $employee->absences->firstWhere('date', $date);
                                                    ?>
                                                    <td class="text-center">
                                                        <?php if($carbonDate->isFriday()): ?>
                                                            <span class="text-muted">عطلة</span>
                                                        <?php else: ?>
                                                            <?php if($record): ?>
                                                                <?php if($record->is_present): ?>
                                                                    <span class="text-success">✔</span>
                                                                <?php else: ?>
                                                                    <span class="text-danger">✘</span>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </td>
                                                <?php endfor; ?>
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
                                <?php else: ?>
                                    <div class="alert alert-warning m-4">لا يوجد موظفين في هذه الفترة.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php /**PATH H:\backend\lms\resources\views/employee-absence/monthly.blade.php ENDPATH**/ ?>