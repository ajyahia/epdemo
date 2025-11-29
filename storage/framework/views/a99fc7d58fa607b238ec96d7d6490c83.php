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
     <?php $__env->slot('heading', null, []); ?> تعديل بيانات الراتب <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="<?php echo e(route('employee-salaries.update', $salary)); ?>" class="card">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div
                        class="card-header sticky-element bg-label-secondary d-flex justify-content-end align-items-sm-center flex-column flex-sm-row">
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
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">الموظف</label>
                                <input type="text" class="form-control" value="<?php echo e($salary->employee->name); ?>"
                                    disabled>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">السنة</label>
                                <input type="text" class="form-control" value="<?php echo e($salary->year); ?>" disabled>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">الشهر</label>
                                <input type="text" class="form-control" value="<?php echo e($salary->month); ?>" disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">الراتب الأساسي</label>
                                <input type="number" class="form-control" value="<?php echo e($salary->base_salary); ?>" disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">خصم</label>
                                <input type="number" class="form-control" value="<?php echo e($salary->absence_deduction); ?>"
                                    disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">تم الدفع؟</label>
                                <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'is_paid']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_paid']); ?>
                                    <option value="0" <?php if(old('is_paid', $salary->is_paid) == 0): echo 'selected'; endif; ?>>لا</option>
                                    <option value="1" <?php if(old('is_paid', $salary->is_paid) == 1): echo 'selected'; endif; ?>>نعم</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'is_paid']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'is_paid']); ?>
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
                                <label class="form-label">تاريخ الدفع</label>
                                <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'paid_at','value' => ''.e(old('paid_at', optional($salary->paid_at)->format('Y-m-d'))).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'paid_at','value' => ''.e(old('paid_at', optional($salary->paid_at)->format('Y-m-d'))).'']); ?>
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
                                <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'paid_at']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'paid_at']); ?>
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

                        <hr class="my-4">
                        <h6 class="fw-bold">تفاصيل إضافية</h6>
                        <div id="dynamic-items">
                            <?php $itemIndex = 0; ?>
                            <?php $__currentLoopData = old('items', $salary->items ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="row g-3 salary-item align-items-end mb-2">
                                    <div class="col-md-5">
                                        <input type="text" name="items[<?php echo e($itemIndex); ?>][title]"
                                            class="form-control" value="<?php echo e($item['title'] ?? ''); ?>" placeholder="الوصف">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="number" name="items[<?php echo e($itemIndex); ?>][value]"
                                            class="form-control" value="<?php echo e($item['value'] ?? ''); ?>"
                                            placeholder="القيمة">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                                    </div>
                                </div>
                                <?php $itemIndex++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="mt-3">
                            <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = <?php echo e($itemIndex ?? 1); ?>;

        document.getElementById("add-item")?.addEventListener("click", () => {
            const container = document.createElement("div");
            container.className = "row g-3 salary-item align-items-end mt-2";
            container.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف">
                </div>
                <div class="col-md-5">
                    <input type="number" name="items[${itemIndex}][value]" class="form-control" placeholder="القيمة">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                </div>
            `;
            document.getElementById("dynamic-items").appendChild(container);
            itemIndex++;
        });

        document.addEventListener("click", (e) => {
            if (e.target.classList.contains("btn-remove-item")) {
                e.target.closest(".salary-item").remove();
            }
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
<?php /**PATH H:\backend\lms\resources\views/employee_salaries/edit.blade.php ENDPATH**/ ?>