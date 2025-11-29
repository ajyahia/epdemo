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
     <?php $__env->slot('title', null, []); ?> تعديل كويز <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> تعديل بيانات الكويز <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <form method="POST" action="<?php echo e(route('quizzes.update', $quiz)); ?>" class="card" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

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
                <button type="submit" class="btn btn-primary">تحديث</button>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    
                    <div class="col-md-12">
                        <label class="form-label">صورة حالية</label><br>
                        <?php if($quiz->img): ?>
                            <img src="<?php echo e(Storage::url($quiz->img)); ?>" width="100" class="mb-2 rounded">
                        <?php else: ?>
                            <p class="text-muted">لا توجد صورة</p>
                        <?php endif; ?>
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
                        <input type="text" name="title" class="form-control"
                            value="<?php echo e(old('title', $quiz->title)); ?>" required>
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
                            <?php $__currentLoopData = ['أسبوعي', 'شهري', 'نصف الترم', 'نهاية الترم', 'سنوي']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kind): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($kind); ?>" <?php if($quiz->kind === $kind): echo 'selected'; endif; ?>><?php echo e($kind); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $quiz->description)); ?></textarea>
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
                        <input type="number" name="final_mark" class="form-control"
                            value="<?php echo e(old('final_mark', $quiz->final_mark)); ?>" required>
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
                            <option value="صباحي" <?php if($quiz->duration === 'صباحي'): echo 'selected'; endif; ?>>صباحي</option>
                            <option value="مسائي" <?php if($quiz->duration === 'مسائي'): echo 'selected'; endif; ?>>مسائي</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.inputs.date','data' => ['name' => 'date','value' => ''.e(old('date', $quiz->date)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('inputs.date'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'date','value' => ''.e(old('date', $quiz->date)).'']); ?>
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
                    
                    <?php if($quiz->students->count()): ?>
                        <?php
                            $firstStudent = $quiz->students->first();
                            $isClass =
                                $quiz->students->pluck('school_class_id')->unique()->count() === 1 &&
                                $quiz->students->count() ===
                                    $firstStudent->schoolClass->students()->where('duration', $quiz->duration)->count();
                        ?>

                        <?php if($isClass): ?>
                            
                            <div class="col-md-6">
                                <label class="form-label">الفصل المستهدف</label>
                                <input type="text" class="form-control"
                                    value="<?php echo e($firstStudent->schoolClass->name); ?>" disabled>
                            </div>
                        <?php else: ?>
                            
                            <div class="col-md-12">
                                <label class="form-label">الطلاب المستهدفون</label>
                                <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $quiz->students,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quiz->students),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                     <?php $__env->slot('thead', null, []); ?> 
                                        <th>الاسم</th>
                                        <th>النوع</th>
                                        <th>الفصل</th>
                                     <?php $__env->endSlot(); ?>

                                    <?php $__currentLoopData = $quiz->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($student->name); ?></td>
                                            <td><?php echo e($student->gender); ?></td>
                                            <td><?php echo e(optional($student->schoolClass)->name); ?></td>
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
                    <?php endif; ?>


                    
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            لا يمكن تعديل الفئة المستهدفة أو الطلاب بعد إنشاء الكويز.
                            <br>
                            إذا كنت بحاجة لتغييرهم، قم بحذف الكويز وإعادة إنشائه.
                        </div>
                    </div>

                </div>
            </div>
        </form>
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
<?php /**PATH H:\backend\lms\resources\views/quizzes/edit.blade.php ENDPATH**/ ?>