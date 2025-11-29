<?php if($paginator->hasPages()): ?>
    <div class="demo-inline-spacing">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-left">


                
                <li class="page-item <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>">
                        <i class="tf-icon bx bx-chevrons-right"></i>
                    </a>
                </li>

                
                <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if(is_string($element)): ?>
                        <li class="page-item disabled"><span class="page-link"><?php echo e($element); ?></span></li>
                    <?php endif; ?>

                    
                    <?php if(is_array($element)): ?>
                        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="page-item <?php echo e($page == $paginator->currentPage() ? 'active' : ''); ?>">
                                <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <li class="page-item <?php echo e(!$paginator->hasMorePages() ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>">
                        <i class="tf-icon bx bx-chevrons-left"></i>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
<?php endif; ?>
<?php /**PATH H:\backend\lms\resources\views/vendor/pagination/default.blade.php ENDPATH**/ ?>