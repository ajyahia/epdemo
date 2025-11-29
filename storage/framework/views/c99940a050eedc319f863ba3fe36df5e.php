<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active', 'route', 'tabs' => ['صباحي', 'مسائي', 'archive' => 'الارشيف']]));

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

foreach (array_filter((['active', 'route', 'tabs' => ['صباحي', 'مسائي', 'archive' => 'الارشيف']]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<ul class="nav nav-pills mb-3 mx-2" role="tablist">
    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $value = is_int($key) ? $label : $key;
            $text = is_int($key) ? $label : $label;
        ?>
        <li class="nav-item">
            <a href="<?php echo e(route($route, ['duration' => $value])); ?>"
                class="nav-link <?php echo e($active == $value ? 'active' : ''); ?>">
                <?php echo e($text); ?>

            </a>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php /**PATH H:\backend\lms\resources\views/components/tabs/duration.blade.php ENDPATH**/ ?>