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

            <div class="card-header d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">تحديث</button>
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
                        <input type="number" name="base_salary" class="form-control" value="<?php echo e($salary->base_salary); ?>"
                            readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">خصم الغياب</label>
                        <input type="number" name="absence_deduction" class="form-control"
                            value="<?php echo e($salary->absence_deduction); ?>" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">تم الدفع؟</label>
                        <select name="is_paid" class="form-select" required>
                            <option value="0" <?php echo e(!$salary->is_paid ? 'selected' : ''); ?>>لا</option>
                            <option value="1" <?php echo e($salary->is_paid ? 'selected' : ''); ?>>نعم</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">تاريخ الدفع</label>
                        <input type="text" class="form-control" name="paid_at" id="flatpickr-date"
                            value="<?php echo e($salary->paid_at); ?>" placeholder="YYYY-MM-DD">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold">تفاصيل إضافية</h6>
                <div id="dynamic-items">
                    <?php $__empty_1 = true; $__currentLoopData = $salary->items ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="row g-3 salary-item align-items-end mt-2">
                            <div class="col-md-5">
                                <input type="text" name="items[<?php echo e($i); ?>][title]" class="form-control"
                                    value="<?php echo e($item['title']); ?>">
                            </div>
                            <div class="col-md-5">
                                <input type="number" name="items[<?php echo e($i); ?>][value]" class="form-control"
                                    value="<?php echo e($item['value']); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger w-100 btn-remove-item">حذف</button>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="row g-3 salary-item align-items-end mt-2">
                            <div class="col-md-5">
                                <input type="text" name="items[0][title]" class="form-control" placeholder="الوصف">
                            </div>
                            <div class="col-md-5">
                                <input type="number" name="items[0][value]" class="form-control" placeholder="القيمة">
                            </div>
                            <div class="col-md-2">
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
<?php /**PATH H:\backend\lms\resources\views/salaries/edit.blade.php ENDPATH**/ ?>