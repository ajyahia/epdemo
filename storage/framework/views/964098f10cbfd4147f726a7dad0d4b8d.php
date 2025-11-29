<select <?php echo e($attributes->merge([
    'class' => 'selectpicker w-100 form-control',
    'data-style' => 'btn-default',
    'data-live-search' => 'true'
])); ?>>
    <?php echo e($slot); ?>

</select>
<?php /**PATH H:\backend\lms\resources\views/components/inputs/search-select.blade.php ENDPATH**/ ?>