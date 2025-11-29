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
     <?php $__env->slot('title', null, []); ?> تسجيل الغياب <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> تسجيل الغياب اليومي للطلاب <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <div class="nav-align-top mb-4">
            <?php if (isset($component)) { $__componentOriginal0acf4934842a8085cfb08b222866a404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0acf4934842a8085cfb08b222866a404 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs.duration','data' => ['active' => $activeTab,'route' => 'student-absence.index','tabs' => ['صباحي', 'مسائي']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs.duration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeTab),'route' => 'student-absence.index','tabs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['صباحي', 'مسائي'])]); ?>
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

            <div class="tab-content border-0 p-0">
                <div class="tab-pane fade show active" role="tabpanel">
                    <div class="card">
                        
                        <?php
                            $monthlyUrl = route(
                                'student-absence.monthly',
                                array_filter([
                                    'class_id' => $selectedClassId,
                                    'year' => Carbon::parse($date)->year ?? now()->year,
                                ]),
                            );
                        ?>
                        <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'تسجيل الغياب اليومي' . (isset($selectedClassId) && $selectedClassId && $selectedClassId !== '__present__' && $selectedClassId !== '__absent__'
        ? ' - ' . optional($classes[$activeTab]->firstWhere('id', $selectedClassId))->name
        : ''),'button' => ['text' => 'عرض الغياب الشهري', 'route' => route('student-absence.monthly')]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('تسجيل الغياب اليومي' . (isset($selectedClassId) && $selectedClassId && $selectedClassId !== '__present__' && $selectedClassId !== '__absent__'
        ? ' - ' . optional($classes[$activeTab]->firstWhere('id', $selectedClassId))->name
        : '')),'button' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['text' => 'عرض الغياب الشهري', 'route' => route('student-absence.monthly')])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filters.container','data' => ['action' => ''.e(route('student-absence.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filters.container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('student-absence.index')).'']); ?>
                            <input type="hidden" name="duration" value="<?php echo e($activeTab); ?>">

                            <div class="col-md-4">
                                <?php if (isset($component)) { $__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.search-select','data' => ['name' => 'class_id','class' => 'form-control-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.search-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'class_id','class' => 'form-control-sm']); ?>
                                    <option value="">اختر الفصل</option>

                                    
                                    <option value="__present__" <?php echo e($selectedClassId === '__present__' ? 'selected' : ''); ?>>
                                        عرض كل الطلاب الحاضرين (اليوم)
                                    </option>
                                    <option value="__absent__" <?php echo e($selectedClassId === '__absent__' ? 'selected' : ''); ?>>
                                        عرض كل الطلاب الغائبين (اليوم)
                                    </option>
                                    <option value="" disabled>──────────</option>

                                    <?php
                                        $attendedSet = collect($classesWithAttendance ?? []);
                                    ?>

                                    <?php $__currentLoopData = $classes[$activeTab] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $hasAttendance = $attendedSet->contains($class->id); ?>
                                        <option value="<?php echo e($class->id); ?>" <?php echo e($selectedClassId == $class->id ? 'selected' : ''); ?>>
                                            <?php echo e($class->name); ?> <?php echo e($hasAttendance ? '✅' : '❌'); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2)): ?>
<?php $attributes = $__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2; ?>
<?php unset($__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2)): ?>
<?php $component = $__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2; ?>
<?php unset($__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2); ?>
<?php endif; ?>
                            </div>


                            <div class="col-md-4">
                                <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'date','id' => 'flatpickr-date','value' => ''.e($date).'','placeholder' => 'YYYY-MM-DD','class' => 'form-control-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'date','id' => 'flatpickr-date','value' => ''.e($date).'','placeholder' => 'YYYY-MM-DD','class' => 'form-control-sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e)): ?>
<?php $attributes = $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e; ?>
<?php unset($__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e)): ?>
<?php $component = $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e; ?>
<?php unset($__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e); ?>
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

                        
                        
                        <?php if($students->isNotEmpty()): ?>
                            <form method="POST" action="<?php echo e(route('student-absence.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="date" value="<?php echo e($date); ?>">
                                <div class="table-responsive text-nowrap">
                                    <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $students,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($students),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                         <?php $__env->slot('thead', null, []); ?> 
                                            <th>#</th>
                                            <th>اسم الطالب</th>
                                            <th class="text-center">حضور</th>
                                         <?php $__env->endSlot(); ?>

                                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $absence = $student->absences->firstWhere('date', $date);
                                                $wasPresent = $absence?->is_present ?? false;
                                            ?>
                                            <tr class="student-row <?php echo e($wasPresent ? 'present' : 'absent'); ?>">
                                                <td><?php echo e($index + 1); ?></td>
                                                <td><?php echo e($student->name); ?></td>
                                                <td class="text-center">
                                                    <input type="hidden"
                                                           name="students[<?php echo e($student->id); ?>][is_present]"
                                                           value="false">
                                                    <input type="checkbox"
                                                           name="students[<?php echo e($student->id); ?>][is_present]"
                                                           class="form-check-input presence-checkbox"
                                                           value="true"
                                                        <?php echo e($wasPresent ? 'checked' : ''); ?>>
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

                                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="btn-group d-flex flex-wrap gap-1" role="group">
                                        <button type="button" class="btn ms-2 btn-success filter-btn rounded" data-filter="present">
                                            الحضور:
                                            <span id="present-count">0</span>
                                        </button>
                                        <button type="button" class="btn ms-2 btn-danger filter-btn rounded" data-filter="absent">
                                            الغياب:
                                            <span id="absent-count">0</span>
                                        </button>
                                        <button type="button" class="btn ms-2 btn-secondary filter-btn rounded" data-filter="all">
                                            عرض الكل
                                        </button>
                                    </div>
                                    <button class="btn btn-primary mt-1 mt-sm-0">تسجيل الغياب</button>
                                </div>

                            </form>
                        <?php else: ?>
                            <?php
                                $carbonDate = Carbon::parse($date);
                            ?>
                            <?php if($carbonDate->isFriday()): ?>
                                <div class="alert alert-info m-4">اليوم هو يوم الجمعة، وهو يوم عطلة.</div>
                            <?php else: ?>
                                <div class="alert alert-warning m-4">لا يوجد طلاب في الفصل المحدد.</div>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'absence_stored','message' => 'تم تسجيل الغياب بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'absence_stored','message' => 'تم تسجيل الغياب بنجاح']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'no_changes','message' => 'لم يتم إجراء أي تغييرات لأن الحالات كانت مسجلة مسبقًا.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'no_changes','message' => 'لم يتم إجراء أي تغييرات لأن الحالات كانت مسجلة مسبقًا.']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'already_taken','message' => 'تم تسجيل الغياب مسبقًا لهذا الفصل في هذا اليوم.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'already_taken','message' => 'تم تسجيل الغياب مسبقًا لهذا الفصل في هذا اليوم.']); ?>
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
    </div>

    <?php if($alreadyTaken ?? false): ?>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const modal = new bootstrap.Modal(document.getElementById('already_taken'));
                modal.show();
            });
        </script>
    <?php endif; ?>

    
    <script>
        function updateCounts() {
            const checkboxes = document.querySelectorAll('.presence-checkbox');
            let present = 0, absent = 0;
            checkboxes.forEach(cb => cb.checked ? present++ : absent++);
            document.getElementById('present-count').textContent = present;
            document.getElementById('absent-count').textContent = absent;
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateCounts();

            document.querySelectorAll('.presence-checkbox').forEach(cb => {
                cb.addEventListener('change', () => {
                    const row = cb.closest('tr');
                    if (cb.checked) {
                        row.classList.add('present');
                        row.classList.remove('absent');
                    } else {
                        row.classList.add('absent');
                        row.classList.remove('present');
                    }
                    updateCounts();
                });
            });

            const filterButtons = document.querySelectorAll('.filter-btn');
            const rows = document.querySelectorAll('.student-row');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const filter = btn.dataset.filter;

                    rows.forEach(row => {
                        row.style.display = 'table-row';
                        if (filter === 'present' && !row.classList.contains('present')) {
                            row.style.display = 'none';
                        }
                        if (filter === 'absent' && !row.classList.contains('absent')) {
                            row.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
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
<?php /**PATH H:\backend\lms\resources\views/student-absence/index.blade.php ENDPATH**/ ?>