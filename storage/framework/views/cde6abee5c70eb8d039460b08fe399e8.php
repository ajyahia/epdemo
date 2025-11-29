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
     <?php $__env->slot('title', null, []); ?> سجل الرواتب <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> سجل الرواتب الشهرية للمعلمين <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <div class="card mb-4 pb-3">

            
            <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'سجل الرواتب','button' => ['text' => '+ إضافة راتب', 'route' => route('teacher-salaries.create')]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'سجل الرواتب','button' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['text' => '+ إضافة راتب', 'route' => route('teacher-salaries.create')])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filters.container','data' => ['action' => ''.e(route('teacher-salaries.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filters.container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('teacher-salaries.index')).'']); ?>
                <input type="hidden" name="duration" value="<?php echo e($activeTab); ?>">
                <div class="col-md-4">
                    <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'year','id' => 'year','class' => 'selectpicker w-100 form-control-sm','dataStyle' => 'btn-default']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'year','id' => 'year','class' => 'selectpicker w-100 form-control-sm','data-style' => 'btn-default']); ?>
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

                <div class="col-md-4">
                    <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'is_paid','id' => 'is_paid','class' => 'selectpicker w-100 form-control-sm','dataStyle' => 'btn-default']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_paid','id' => 'is_paid','class' => 'selectpicker w-100 form-control-sm','data-style' => 'btn-default']); ?>
                        <option value="">الكل</option>
                        <option value="1" <?php echo e(request('is_paid') == '1' ? 'selected' : ''); ?>>تم الدفع</option>
                        <option value="0" <?php echo e(request('is_paid') === '0' ? 'selected' : ''); ?>>لم يتم الدفع</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs.duration','data' => ['active' => $activeTab,'route' => 'teacher-salaries.index','tabs' => ['صباحي', 'مسائي']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs.duration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeTab),'route' => 'teacher-salaries.index','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['صباحي', 'مسائي'])]); ?>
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

            
            <ul class="nav nav-pills mb-3 mx-2" role="tablist">
                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthNum => $monthName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e($monthNum == $month ? 'active' : ''); ?>"
                           href="<?php echo e(route('teacher-salaries.index', ['year' => $year, 'month' => $monthNum, 'duration' => $activeTab, 'is_paid' => request('is_paid')])); ?>">
                            <?php echo e($monthName); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <div class="card">
                <?php
                    // إجماليات
                    $totalBase = 0;
                    $totalDeduction = 0;
                    $totalNet = 0;

                    foreach ($teachers as $teacher) {
                        $salary = $teacher->salaries->first();
                        if ($salary) {
                            $base = $salary->base_salary ?? 0;
                            $deduction = $salary->absence_deduction ?? 0;
                            $items = collect($salary->items ?? []);
                            $itemsSum = $items->sum('value');
                            $net = $base - $deduction + $itemsSum;

                            $totalBase += $base;
                            $totalDeduction += $deduction;
                            $totalNet += $net;
                        }
                    }
                ?>

                <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $teachers,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($teachers),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                     <?php $__env->slot('thead', null, []); ?> 
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الراتب الأساسي</th>
                        <th>خصم الغياب</th>
                        <th>الصافي</th>
                        <th>تفاصيل إضافية</th>
                        <th>تاريخ الدفع</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                     <?php $__env->endSlot(); ?>

                    
                    <tr class="table-light fw-bold text-center">
                        <td colspan="2">الإجماليات</td>
                        <td><?php echo e(number_format($totalBase)); ?></td>
                        <td><?php echo e(number_format($totalDeduction)); ?></td>
                        <td><?php echo e(number_format($totalNet)); ?></td>
                        <td colspan="4"></td>
                    </tr>

                    
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $salary = $teacher->salaries->first();
                        ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($teacher->name); ?></td>

                            <?php if($salary): ?>
                                <?php
                                    $base = $salary->base_salary;
                                    $deduction = $salary->absence_deduction;
                                    $items = collect($salary->items ?? []);
                                    $itemsSum = $items->sum('value');
                                    $net = $base - $deduction + $itemsSum;
                                ?>

                                <td><?php echo e(number_format($base)); ?></td>
                                <td><?php echo e(number_format($deduction)); ?></td>
                                <td><?php echo e(number_format($net)); ?></td>

                                
                                <td>
                                    <?php if($items->isNotEmpty()): ?>
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#items<?php echo e($salary->id); ?>">
                                            عرض
                                        </button>

                                        <div id="items<?php echo e($salary->id); ?>" class="collapse mt-2">
                                            <table class="table table-sm table-bordered text-center mb-0">
                                                <thead class="table-light">
                                                <tr>
                                                    <th>الوصف</th>
                                                    <th>القيمة</th>
                                                    <th>النوع</th>
                                                    <th>التاريخ</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e($item['title'] ?? '-'); ?></td>
                                                        <td><?php echo e(number_format(abs($item['value'] ?? 0))); ?> ج</td>
                                                        <td>
                                                                <span class="badge bg-label-<?php echo e(($item['value'] ?? 0) >= 0 ? 'success' : 'danger'); ?>">
                                                                    <?php echo e(($item['value'] ?? 0) >= 0 ? 'إضافة' : 'خصم'); ?>

                                                                </span>
                                                        </td>
                                                        <td><?php echo e($item['date'] ?? '-'); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td><?php echo e($salary->paid_at ? Carbon::parse($salary->paid_at)->format('Y-m-d') : '-'); ?></td>

                                <td>
                                    <?php if($salary->is_paid): ?>
                                        <span class="badge bg-label-success">تم الدفع</span>
                                    <?php else: ?>
                                        <span class="badge bg-label-danger">لم يُدفع</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="dropdown">
                                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="<?php echo e(route('teacher-salaries.edit', $salary->id)); ?>">
                                                <i class="bx bx-edit-alt me-1"></i> تعديل
                                            </a>
                                            <form method="POST" action="<?php echo e(route('teacher-salaries.destroy', $salary->id)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="dropdown-item text-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                    <i class="bx bx-trash me-1"></i> حذف
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            <?php else: ?>
                                <td colspan="7" class="text-center text-muted">لا يوجد بيانات</td>
                            <?php endif; ?>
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
        </div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'salary_added','message' => 'تم إضافة الراتب بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salary_added','message' => 'تم إضافة الراتب بنجاح']); ?>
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
    <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'salary_updated','message' => 'تم تعديل بيانات الراتب بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salary_updated','message' => 'تم تعديل بيانات الراتب بنجاح']); ?>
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
    <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'salary_deleted','message' => 'تم حذف الراتب بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salary_deleted','message' => 'تم حذف الراتب بنجاح']); ?>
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
    <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'salary_add_error','type' => 'danger','message' => 'لم يتم إضافة الراتب','details' => 'حدث خطأ أثناء حفظ البيانات أو الراتب مضاف مسبقاً.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salary_add_error','type' => 'danger','message' => 'لم يتم إضافة الراتب','details' => 'حدث خطأ أثناء حفظ البيانات أو الراتب مضاف مسبقاً.']); ?>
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
<?php /**PATH H:\backend\lms\resources\views/teacher_salaries/index.blade.php ENDPATH**/ ?>