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
     <?php $__env->slot('title', null, []); ?> تعديل الراتب <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> تعديل بيانات راتب المعلم <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <form method="POST" action="<?php echo e(route('teacher-salaries.update', $salary->id)); ?>" class="card">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
                <div class="action-btn">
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
                    <button type="submit" class="btn btn-primary">تحديث</button>
                </div>
            </div>

            <div class="card-body">
                <input type="hidden" name="teacher_id" value="<?php echo e($salary->teacher_id); ?>">
                <input type="hidden" name="year" value="<?php echo e($salary->year); ?>">
                <input type="hidden" name="month" value="<?php echo e($salary->month); ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">اسم المعلم</label>
                        <input type="text" class="form-control" value="<?php echo e($salary->teacher->name); ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الراتب الأساسي</label>
                        <input type="number" id="base-salary" name="base_salary" class="form-control"
                               value="<?php echo e($salary->base_salary); ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">خصم الغياب</label>
                        <input type="number" id="absence-deduction" name="absence_deduction" class="form-control"
                               value="<?php echo e($salary->absence_deduction); ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">الصافي بعد الخصم/الإضافي</label>
                        <input type="number" id="net-salary" class="form-control bg-light fw-bold" value="0" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">تم الدفع؟</label>
                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'is_paid','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_paid','required' => true]); ?>
                            <option value="0" <?php echo e(!$salary->is_paid ? 'selected' : ''); ?>>لا</option>
                            <option value="1" <?php echo e($salary->is_paid ? 'selected' : ''); ?>>نعم</option>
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

                    <div class="col-md-6">
                        <label class="form-label">تاريخ الدفع</label>
                        <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'paid_at','value' => $salary->paid_at,'placeholder' => 'YYYY-MM-DD']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'paid_at','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($salary->paid_at),'placeholder' => 'YYYY-MM-DD']); ?>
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
                </div>

                <hr class="my-4">
                <h6 class="fw-bold">تفاصيل إضافية</h6>

                <div id="dynamic-items">
                    <?php $__empty_1 = true; $__currentLoopData = $salary->items ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $type = $item['type'] ?? ($item['value'] < 0 ? 'deduct' : 'add');
                        ?>
                        <div class="row g-3 salary-item align-items-end mt-2">
                            <div class="col-md-3">
                                <input type="text" name="items[<?php echo e($i); ?>][title]" class="form-control"
                                       value="<?php echo e($item['title']); ?>" placeholder="الوصف">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="items[<?php echo e($i); ?>][value]" class="form-control"
                                       value="<?php echo e(abs($item['value'])); ?>" placeholder="القيمة">
                            </div>
                            <div class="col-md-2">
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'items['.e($i).'][type]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items['.e($i).'][type]']); ?>
                                    <option value="add" <?php echo e($type === 'add' ? 'selected' : ''); ?>>إضافة</option>
                                    <option value="deduct" <?php echo e($type === 'deduct' ? 'selected' : ''); ?>>خصم</option>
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
                            <div class="col-md-3">
                                <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'items['.e($i).'][date]','value' => $item['date'] ?? null,'placeholder' => 'YYYY-MM-DD']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items['.e($i).'][date]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['date'] ?? null),'placeholder' => 'YYYY-MM-DD']); ?>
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
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="row g-3 salary-item align-items-end mt-2">
                            <div class="col-md-3">
                                <input type="text" name="items[0][title]" class="form-control" placeholder="الوصف">
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="items[0][value]" class="form-control" placeholder="القيمة">
                            </div>
                            <div class="col-md-2">
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'items[0][type]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items[0][type]']); ?>
                                    <option value="add">إضافة</option>
                                    <option value="deduct">خصم</option>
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
                            <div class="col-md-3">
                                <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'items[0][date]','placeholder' => 'YYYY-MM-DD']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items[0][date]','placeholder' => 'YYYY-MM-DD']); ?>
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
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-3">
                    <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let itemIndex = <?php echo e(count($salary->items ?? [])); ?>;

        function calculateNetSalary() {
            const baseSalary = parseFloat(document.getElementById("base-salary")?.value) || 0;
            const absenceDeduction = parseFloat(document.getElementById("absence-deduction")?.value) || 0;

            let itemsTotal = 0;
            document.querySelectorAll('#dynamic-items .salary-item').forEach(item => {
                const value = parseFloat(item.querySelector('input[name*="[value]"]')?.value) || 0;
                const type = item.querySelector('select[name*="[type]"]')?.value;
                if (type === "deduct") {
                    itemsTotal -= value;
                } else {
                    itemsTotal += value;
                }
            });

            const net = baseSalary - absenceDeduction + itemsTotal;
            document.getElementById("net-salary").value = net.toFixed(2);
        }

        document.addEventListener("DOMContentLoaded", () => {
            calculateNetSalary();

            document.addEventListener("input", (e) => {
                if (e.target.matches('#dynamic-items input[name*="[value]"], #absence-deduction, #dynamic-items select[name*="[type]"]')) {
                    calculateNetSalary();
                }
            });

            document.getElementById("add-item")?.addEventListener("click", () => {
                const container = document.createElement("div");
                container.className = "row g-3 salary-item align-items-end mt-2";
                container.innerHTML = `
                    <div class="col-md-3">
                        <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="items[${itemIndex}][value]" class="form-control" placeholder="القيمة">
                    </div>
                    <div class="col-md-2">
                        <select name="items[${itemIndex}][type]" class="form-select">
                            <option value="add">إضافة</option>
                            <option value="deduct">خصم</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="items[${itemIndex}][date]" class="form-control" placeholder="YYYY-MM-DD">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                    </div>
                `;
                document.getElementById("dynamic-items").appendChild(container);
                itemIndex++;
            });

            document.addEventListener("click", (e) => {
                if (e.target.classList.contains("btn-remove-item")) {
                    e.target.closest(".salary-item").remove();
                    calculateNetSalary();
                }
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
<?php /**PATH H:\backend\lms\resources\views/teacher_salaries/edit.blade.php ENDPATH**/ ?>