<?php use Carbon\Carbon; ?>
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
     <?php $__env->slot('title', null, []); ?> مراجعة الكويز: <?php echo e($quiz->title); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> مراجعة الكويز: <?php echo e($quiz->title); ?> <?php $__env->endSlot(); ?>

    <div class="container-xxl container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-label-secondary">
                        <h5 class="card-title mb-0">تفاصيل الكويز</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">العنوان</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->title); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">المعلم</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->teacher->name ?? '—'); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">النوع</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->kind); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الفترة</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->duration); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الدرجة النهائية</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->final_mark); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الكويز</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->date ? Carbon::parse($quiz->date)->format('Y-m-d') : '—'); ?></div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">الوصف</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->description ?? '—'); ?></div>
                            </div>

                            <?php if($quiz->img): ?>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">الصورة</label>
                                <div>
                                    <img src="<?php echo e(asset('storage/' . $quiz->img)); ?>" alt="Quiz Image" width="200" class="rounded">
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الفصل / المجموعة</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->class_name ?? '—'); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">نوع الاستهداف</label>
                                <div class="form-control-plaintext">
                                    <?php if($quiz->target_type === 'class'): ?>
                                        فصل
                                    <?php elseif($quiz->target_type === 'group'): ?>
                                        مجموعة طلاب
                                    <?php elseif($quiz->target_type === 'student'): ?>
                                        طالب
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الإنشاء</label>
                                <div class="form-control-plaintext"><?php echo e($quiz->created_at->format('Y-m-d H:i:s')); ?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">الحالة</label>
                                <div>
                                    <span class="badge bg-label-warning">في انتظار الموافقة</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3">
                            <form method="POST" action="<?php echo e(route('admin.quizzes.approve', $quiz)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('هل أنت متأكد من الموافقة على هذا الكويز؟')">
                                    <i class="bx bx-check me-1"></i> الموافقة
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('admin.quizzes.reject', $quiz)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('هل أنت متأكد من رفض هذا الكويز؟')">
                                    <i class="bx bx-x me-1"></i> رفض
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

<?php /**PATH I:\backend\lms\resources\views/admin/quizzes/review.blade.php ENDPATH**/ ?>