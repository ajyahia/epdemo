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
     <?php $__env->slot('title', null, []); ?> قائمة الباصات <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> معلومات الباصات <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        
        <div class="nav-align-top mb-4">
            <?php if (isset($component)) { $__componentOriginal0acf4934842a8085cfb08b222866a404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0acf4934842a8085cfb08b222866a404 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs.duration','data' => ['active' => $activeTab,'route' => 'buses.index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs.duration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeTab),'route' => 'buses.index']); ?>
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
                        <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'قائمة الباصات','button' => ['text' => '+ إضافة باص', 'route' => route('buses.create')]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'قائمة الباصات','button' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['text' => '+ إضافة باص', 'route' => route('buses.create')])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filters.container','data' => ['action' => ''.e(route('buses.index')).'','method' => 'GET']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filters.container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('buses.index')).'','method' => 'GET']); ?>
                            <input type="hidden" name="duration" value="<?php echo e($activeTab); ?>">
                            <div class="col-md-5">

                                <input type="text" name="driver_name" class="form-control form-control-sm"
                                    placeholder="بحث باسم السائق..." value="<?php echo e(request('driver_name')); ?>">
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

                        
                        <div class="table-responsive text-nowrap">
                            <?php
                                $headers = [
                                    'driver_name' => 'اسم السائق',
                                    'number_of_seats' => 'عدد المقاعد',
                                    'taken_seats' => 'المقاعد المشغولة',
                                    'available_seats' => 'المقاعد المتاحة',
                                ];

                                if ($activeTab === 'archive') {
                                    $headers['archived_at'] = 'تاريخ الأرشفة';
                                }
                            ?>

                            <?php if (isset($component)) { $__componentOriginalf2ba750b08062968e0fcb9bfe7340438 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2ba750b08062968e0fcb9bfe7340438 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.advanced','data' => ['headers' => $headers,'rows' => $buses,'editRoute' => 'buses.edit','deleteRoute' => 'buses.destroy','pagination' => false,'emptyMessage' => 'لا يوجد باصات في هذه الفترة']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.advanced'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($headers),'rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($buses),'editRoute' => 'buses.edit','deleteRoute' => 'buses.destroy','pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'emptyMessage' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('لا يوجد باصات في هذه الفترة')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf2ba750b08062968e0fcb9bfe7340438)): ?>
<?php $attributes = $__attributesOriginalf2ba750b08062968e0fcb9bfe7340438; ?>
<?php unset($__attributesOriginalf2ba750b08062968e0fcb9bfe7340438); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf2ba750b08062968e0fcb9bfe7340438)): ?>
<?php $component = $__componentOriginalf2ba750b08062968e0fcb9bfe7340438; ?>
<?php unset($__componentOriginalf2ba750b08062968e0fcb9bfe7340438); ?>
<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal80f83d4a9986bd1d26c59a5b17058714 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal80f83d4a9986bd1d26c59a5b17058714 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'bus_added','message' => 'تم إضافة الباص بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bus_added','message' => 'تم إضافة الباص بنجاح']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'bus_updated','message' => 'تم تعديل بيانات الباص بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bus_updated','message' => 'تم تعديل بيانات الباص بنجاح']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'bus_deleted','message' => 'تم حذف الباص بنجاح']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bus_deleted','message' => 'تم حذف الباص بنجاح']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-modal','data' => ['name' => 'bus_delete_error','type' => 'danger','message' => 'لا يمكن حذف الباص','details' => 'هذا الباص مرتبط بسجلات أخرى ولا يمكن حذفه حالياً.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bus_delete_error','type' => 'danger','message' => 'لا يمكن حذف الباص','details' => 'هذا الباص مرتبط بسجلات أخرى ولا يمكن حذفه حالياً.']); ?>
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
<?php /**PATH H:\backend\lms\resources\views/buses/index.blade.php ENDPATH**/ ?>