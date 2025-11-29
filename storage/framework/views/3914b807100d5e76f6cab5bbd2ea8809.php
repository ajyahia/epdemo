<form method="<?php echo e($method ?? 'GET'); ?>" action="<?php echo e($action ?? ''); ?>" class="card-body pb-0">
    <?php echo csrf_field(); ?>
    <div class="row g-3 align-items-end">


        <?php echo e($slot); ?>


        <div class="col-md-2 d-flex">
            <button type="submit" class="btn btn-sm btn-primary me-2">بحث</button>
            <a href="<?php echo e($action ?? url()->current()); ?>" class="btn btn-sm btn-secondary">مسح</a>
        </div>

    </div>
</form>
<?php /**PATH H:\backend\lms\resources\views/components/filters/container.blade.php ENDPATH**/ ?>