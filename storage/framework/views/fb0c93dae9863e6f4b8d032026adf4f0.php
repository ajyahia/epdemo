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
     <?php $__env->slot('title', null, []); ?> 
        اضافة فاتورة
     <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> 
        اضافة فاتورة
     <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <form action="<?php echo e(route('invoices.store')); ?>" method="POST" class="card" id="invoiceForm">
                    <?php echo csrf_field(); ?>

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
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="student_id">الطالب</label>
                                        <?php if (isset($component)) { $__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.search-select','data' => ['name' => 'student_id','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.search-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'student_id','required' => true]); ?>
                                            <option value="">اختر طالب</option>
                                            <optgroup label="صباحي">
                                                <?php $__currentLoopData = $students->where('duration', 'صباحي'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($student->id); ?>" <?php echo e($studentId == $student->id ? 'selected' : ''); ?>>
                                                        <?php echo e($student->name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </optgroup>
                                            <optgroup label="مسائي">
                                                <?php $__currentLoopData = $students->where('duration', 'مسائي'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($student->id); ?>" <?php echo e($studentId == $student->id ? 'selected' : ''); ?>>
                                                        <?php echo e($student->name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </optgroup>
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

                                    <div class="col-md-6">
                                        <label class="form-label" for="term">الفصل الدراسي</label>
                                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['id' => 'term','name' => 'term','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'term','name' => 'term','required' => true]); ?>
                                            <option value="الاول" selected>الأول</option>
                                            <option value="الثاني">الثاني</option>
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
                                        <label class="form-label" for="kind">نوع الفاتورة</label>
                                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['id' => 'kind','name' => 'kind','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'kind','name' => 'kind','required' => true]); ?>
                                            <option value="شهري" selected>شهري</option>
                                            <option value="سنوي">سنوي</option>
                                            <option value="الترم الاول">الترم الأول</option>
                                            <option value="الترم الثاني">الترم الثاني</option>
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
                                        <label class="form-label" for="is_paid">تم الدفع؟</label>
                                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['id' => 'is_paid','name' => 'is_paid','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'is_paid','name' => 'is_paid','required' => true]); ?>
                                            <option value="0" selected>لا</option>
                                            <option value="1">نعم</option>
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
                                        <label class="form-label" for="paid_at">تاريخ الدفع</label>
                                        <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'paid_at']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'paid_at']); ?>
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

                                <h6 class="fw-bold mb-3">تفاصيل الفاتورة</h6>

                                
                                <div id="dynamic-items">
                                    <div class="row g-3 invoice-item align-items-end">
                                        <div class="col-md-1 text-center">
                                            <span class="item-index fw-bold">1</span>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">الوصف</label>
                                            <input type="text" name="items[0][title]" class="form-control" required placeholder="الوصف">
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label">القيمة</label>
                                            <input type="number" name="items[0][price]" class="form-control" required min="0" placeholder="القيمة">
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label">النوع</label>
                                            <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'items[0][type]','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items[0][type]','required' => true]); ?>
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
                                            <label class="form-label">تاريخ البند</label>
                                            <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'items[0][date]','value' => ''.e(now('Africa/Cairo')->toDateString()).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'items[0][date]','value' => ''.e(now('Africa/Cairo')->toDateString()).'']); ?>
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
                                            <label class="form-label d-block">&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-remove-item w-100">حذف</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="button" id="add-item" class="btn btn-primary">+ إضافة بند</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <script>
        let itemIndex = 1;
        const container = document.getElementById('dynamic-items');

        // 🔄 دالة لإعادة الترقيم بعد كل إضافة أو حذف
        function refreshIndexes() {
            const items = container.querySelectorAll('.invoice-item');
            items.forEach((item, i) => {
                item.querySelector('.item-index').textContent = i + 1;
            });
        }

        // ➕ إضافة بند جديد
        document.getElementById('add-item').addEventListener('click', function () {
            const today = new Date().toISOString().split('T')[0];

            const html = `
                <div class="row g-3 invoice-item mt-2 align-items-end">
                    <div class="col-md-1 text-center">
                        <span class="item-index fw-bold">${itemIndex + 1}</span>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الوصف</label>
                        <input type="text" name="items[${itemIndex}][title]" class="form-control" placeholder="الوصف" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">القيمة</label>
                        <input type="number" name="items[${itemIndex}][price]" class="form-control" placeholder="القيمة" required min="0">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">النوع</label>
                        <select name="items[${itemIndex}][type]" class="form-select" required>
                            <option value="add">إضافة</option>
                            <option value="deduct">خصم</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">تاريخ البند</label>
                        <input type="date" name="items[${itemIndex}][date]" class="form-control" value="${today}">
                    </div>

                    <div class="col-md-1">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-remove-item w-100">حذف</button>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            itemIndex++;
            refreshIndexes();
        });

        // 🗑 حذف بند
        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-remove-item')) {
                e.target.closest('.invoice-item').remove();
                refreshIndexes();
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
<?php /**PATH H:\backend\lms\resources\views/invoices/create.blade.php ENDPATH**/ ?>