<?php
    use Illuminate\Support\Str;
?>

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'headers' => [], // ['key' => 'label']
    'rows' => [],
    'primaryKey' => 'id',
    'editRoute' => null,
    'deleteRoute' => null,
    'showRoute' => null,
    'extraActions' => [], // [['label' => 'أرشفة', 'icon' => 'bx-archive', 'route' => 'archive.route']]
    'emptyMessage' => 'لا توجد بيانات',
    'pagination' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'headers' => [], // ['key' => 'label']
    'rows' => [],
    'primaryKey' => 'id',
    'editRoute' => null,
    'deleteRoute' => null,
    'showRoute' => null,
    'extraActions' => [], // [['label' => 'أرشفة', 'icon' => 'bx-archive', 'route' => 'archive.route']]
    'emptyMessage' => 'لا توجد بيانات',
    'pagination' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th><?php echo e($label); ?></th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td>
                        <?php if($key === 'name'): ?>
                            <?php if(isset($row->img) && $row->img): ?>
                                <img src="<?php echo e(asset('storage/' . $row->img)); ?>" alt="<?php echo e($row->name); ?>"
                                     class="avatar avatar-x pull-up rounded-circle" width="32" height="32">
                                <span class="fw-medium ms-1"><?php echo e($row->name); ?></span>
                            <?php else: ?>
                                <span class="fw-medium"><?php echo e($row->name); ?></span>
                            <?php endif; ?>
                        <?php elseif(view()->exists("components.table.cells.{$key}")): ?>
                            <?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => 'table.cells.' . $key] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\DynamicComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => Str::contains($key, '.') ? data_get($row, $key) : $row->$key,'row' => $row]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
                        <?php else: ?>
                            <?php echo e(Str::contains($key, '.') ? data_get($row, $key) : $row->$key); ?>

                        <?php endif; ?>
                    </td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <td>
                    <div class="dropdown">
                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <?php if($showRoute): ?>
                                <a class="dropdown-item" href="<?php echo e(route($showRoute, $row->$primaryKey)); ?>">
                                    <i class="bx bx-show"></i> عرض
                                </a>
                            <?php endif; ?>
                            <?php if($editRoute): ?>
                                <a class="dropdown-item" href="<?php echo e(route($editRoute, $row->$primaryKey)); ?>">
                                    <i class="bx bx-edit-alt"></i> تعديل
                                </a>
                            <?php endif; ?>
                            <?php $__currentLoopData = $extraActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="dropdown-item" href="<?php echo e(route($action['route'], $row->$primaryKey)); ?>">
                                    <i class="bx <?php echo e($action['icon']); ?>"></i> <?php echo e($action['label']); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($deleteRoute): ?>
                                <form action="<?php echo e(route($deleteRoute, $row->$primaryKey)); ?>" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="dropdown-item text-danger">
                                        <i class="bx bx-trash"></i> حذف
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="<?php echo e(count($headers) + 2); ?>" class="text-center py-4 fw-bold">
                    <?php echo e($emptyMessage); ?>

                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php if($pagination && method_exists($rows, 'links')): ?>
    <div class="mt-3 d-flex justify-content-center">
        <?php echo e($rows->links('vendor.pagination.default')); ?>

    </div>
<?php endif; ?>


<?php /**PATH I:\backend\lms\resources\views/components/tables/advanced.blade.php ENDPATH**/ ?>