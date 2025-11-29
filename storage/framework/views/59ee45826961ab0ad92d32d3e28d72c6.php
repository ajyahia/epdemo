<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'rows' => [],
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
    'rows' => [],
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
    <div class="table-responsive">
        <table class="table table-striped w-100">
            <thead>
                <tr>
                    <?php echo e($thead); ?>

                </tr>
            </thead>
            <tbody>
                <?php echo e($slot); ?>


                <?php if(!count($rows)): ?>
                    <tr>
                        <td colspan="100%" class="text-center py-4 fw-bold">
                            <?php echo e($emptyMessage); ?>

                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php if($pagination && method_exists($rows, 'links')): ?>
    <div class="mt-3 d-flex justify-content-center">
        <?php echo e($rows->links('vendor.pagination.default')); ?>

    </div>
<?php endif; ?>
<?php /**PATH I:\backend\lms\resources\views/components/tables/simple.blade.php ENDPATH**/ ?>