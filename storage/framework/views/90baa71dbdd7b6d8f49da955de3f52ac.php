<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => 'date',
    'placeholder' => 'YYYY-MM-DD',
    'value' => '',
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
    'name' => 'date',
    'placeholder' => 'YYYY-MM-DD',
    'value' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    // لو المستخدم حط id في $attributes هنستخدمه، غير كده نحط default flatpickr-date + unique ID
    $inputId = $attributes->get('id') ?? 'flatpickr-date-' . uniqid();
?>

<input type="text" name="<?php echo e($name); ?>" id="<?php echo e($inputId); ?>" value="<?php echo e(old($name, $value)); ?>"
    placeholder="<?php echo e($placeholder); ?>" <?php echo e($attributes->merge(['class' => 'form-control'])); ?> />

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof flatpickr !== 'undefined') {
                flatpickr("#<?php echo e($inputId); ?>", {
                    dateFormat: "Y-m-d"
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH I:\backend\lms\resources\views/components/inputs/date.blade.php ENDPATH**/ ?>