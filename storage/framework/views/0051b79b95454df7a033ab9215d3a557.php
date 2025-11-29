<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'button' => null]));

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

foreach (array_filter((['title', 'button' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>



<div class="d-flex align-items-center justify-content-between">
    <h5 class="card-header"><?php echo e($title); ?></h5>
    <?php if($button): ?>
        <a href="<?php echo e($button['route']); ?>" class="btn btn-success d-block m-3">
            <?php echo e($button['text']); ?>

        </a>
    <?php endif; ?>
</div>
<?php /**PATH H:\backend\lms\resources\views/components/page-header.blade.php ENDPATH**/ ?>