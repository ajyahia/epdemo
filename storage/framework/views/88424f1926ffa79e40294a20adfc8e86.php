<?php if(session($name)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('<?php echo e($name); ?>'), {
                keyboard: false
            });
            modal.show();
        });
    </script>
<?php endif; ?>

<div class="modal fade" id="<?php echo e($name); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-simple modal-upgrade-plan">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <h3 class="text-<?php echo e($type ?? 'success'); ?>"><?php echo e($message); ?></h3>
                    <?php if(!empty($details)): ?>
                        <p><?php echo e($details); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH I:\backend\lms\resources\views/components/alert-modal.blade.php ENDPATH**/ ?>