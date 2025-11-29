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
     <?php $__env->slot('title', null, []); ?> إضافة كويز <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> إضافة كويز جديد <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <form method="POST" action="<?php echo e(route('quizzes.store')); ?>" class="card" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="card-header d-flex justify-content-end bg-label-secondary">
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

            <div class="card-body">
                <div class="row g-3">

                    
                    <div class="col-md-12">
                        <label class="form-label">صورة</label>
                        <input type="file" name="img" class="form-control" accept="image/*">
                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'img']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'img']); ?>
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
                        <label class="form-label">عنوان الكويز</label>
                        <input type="text" name="title" class="form-control" required>
                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'title']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title']); ?>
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
                        <label class="form-label">نوع الكويز</label>
                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'kind','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'kind','required' => true]); ?>
                            <option value="">اختر نوع الكويز</option>
                            <option value="أسبوعي">أسبوعي</option>
                            <option value="شهري">شهري</option>
                            <option value="نصف الترم">نصف الترم</option>
                            <option value="نهاية الترم">نهاية الترم</option>
                            <option value="سنوي">سنوي</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'kind']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'kind']); ?>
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

                    
                    <div class="col-md-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'description']); ?>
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
                        <label class="form-label">الدرجة النهائية</label>
                        <input type="number" name="final_mark" class="form-control" required>
                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'final_mark']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'final_mark']); ?>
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
                        <label class="form-label">الفترة</label>
                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'duration','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'duration','required' => true]); ?>
                            <option value="صباحي" selected>صباحي</option>
                            <option value="مسائي">مسائي</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'duration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'duration']); ?>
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
                        <label class="form-label">تاريخ الكويز</label>
                        <?php if (isset($component)) { $__componentOriginala5edfde60b7dfee2dfe0ef03e19df59e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala5edfde60b7dfee2dfe0ef03e19df59e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'date']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'date']); ?>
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
                        <label class="form-label">موجه إلى</label>
                        <?php if (isset($component)) { $__componentOriginal4e150f034db9bd45fe1495cb5234d541 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e150f034db9bd45fe1495cb5234d541 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.select','data' => ['name' => 'target_type','required' => true,'onchange' => 'toggleTarget(this.value)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'target_type','required' => true,'onchange' => 'toggleTarget(this.value)']); ?>
                            <option value="">اختر الفئة المستهدفة</option>
                            <option value="student">طالب</option>
                            <option value="group">مجموعة طلاب</option>
                            <option value="class">فصل</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'target_type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'target_type']); ?>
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
                    
                    <div class="col-md-6 d-none" id="class-section">
                        <label for="class_id" class="form-label">الفصل</label>
                        <?php if (isset($component)) { $__componentOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal848ae2a4fe6089c8c86c34d65081b0b2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.search-select','data' => ['name' => 'class_id']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.search-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'class_id']); ?>
                            <option value="">اختر الفصل الدراسي</option>

                            <optgroup label="صباحي">
                                <?php $__currentLoopData = $classes->where('duration', 'صباحي'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($class->id); ?>" <?php if(old('class_id') == $class->id): echo 'selected'; endif; ?>>
                                        <?php echo e($class->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </optgroup>

                            <optgroup label="مسائي">
                                <?php $__currentLoopData = $classes->where('duration', 'مسائي'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($class->id); ?>" <?php if(old('class_id') == $class->id): echo 'selected'; endif; ?>>
                                        <?php echo e($class->name); ?>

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
                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'class_id']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'class_id']); ?>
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


                    
                    <div class="col-md-12 d-none" id="student-section">
                        <label class="form-label">اختر الطلاب</label>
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
                                <th></th>
                                <th>الاسم</th>
                                <th>النوع</th>
                                <th>الفصل</th>
                                <th>الفترة</th>
                             <?php $__env->endSlot(); ?>

                            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="student_ids[]" value="<?php echo e($student->id); ?>">
                                    </td>
                                    <td><?php echo e($student->name); ?></td>
                                    <td><?php echo e($student->gender); ?></td>
                                    <td><?php echo e(optional($student->schoolClass)->name); ?></td>
                                    <td><?php echo e($student->duration); ?></td>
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

                        <?php if (isset($component)) { $__componentOriginal7abcf07ef09a4af53c76465bcebb3273 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7abcf07ef09a4af53c76465bcebb3273 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-err','data' => ['name' => 'student_ids']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-err'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'student_ids']); ?>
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
            </div>
        </form>
    </div>

    <script>
        function toggleTarget(value) {
            document.getElementById('class-section').classList.add('d-none');
            document.getElementById('student-section').classList.add('d-none');

            if (value === 'class') {
                document.getElementById('class-section').classList.remove('d-none');
            } else if (value === 'group' || value === 'student') {
                document.getElementById('student-section').classList.remove('d-none');
            }
        }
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
<?php /**PATH H:\backend\lms\resources\views/quizzes/create.blade.php ENDPATH**/ ?>