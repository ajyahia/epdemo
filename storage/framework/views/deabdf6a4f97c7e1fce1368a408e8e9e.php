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
     <?php $__env->slot('title', null, []); ?> 
        لوحة التحكم
     <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> 
        احصائيات
     <?php $__env->endSlot(); ?>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <!-- Morning Students -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">الطلاب المتفاعلين - صباحي</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($morningStudents); ?></h3>
                    </div>
                </div>
            </div>
            <!-- Morning Teachers -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">المعلمين المتفاعلين - صباحي</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($morningTeachers); ?></h3>
                    </div>
                </div>
            </div>
            <!-- Morning Classes -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-school"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">الفصول المفعلة - صباحي </span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($morningClasses); ?></h3>
                    </div>
                </div>
            </div>
            <!-- Archived Students -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-user-clock"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2 ">الطلاب المؤرشفين</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($archivedStudents); ?></h3>
                    </div>
                </div>
            </div>
            <!-- evening Students -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">الطلاب المتفاعلين - مسائي</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($eveningStudents); ?></h3>
                    </div>
                </div>
            </div>
            <!-- evening Teachers -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">المعلمين المتفاعلين - مسائي</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($eveningTeachers); ?></h3>
                    </div>
                </div>
            </div>
            <!-- evening Classes -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-school"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2">الفصول المفعلة - مسائي </span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($eveningClasses); ?></h3>
                    </div>
                </div>
            </div>
            <!-- Archived Teachers -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="card-title d-flex align-items-center justify-content-center">
                            <div class="fs-large">
                                <i class="fa-solid fa-user-clock"></i>
                            </div>
                        </div>
                        <span class="d-block mb-2 ">المعلمين المؤرشفين</span>
                        <h3 class="card-title text-nowrap mb-2"><?php echo e($archivedTeachers); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Attendance for Morning Students -->
        <div class="row">
            <div class="col-12 col-md-6 col-lg-6 order-0 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                        <div class="card-title mb-0">
                            <h5 class="m-0 me-2">الحضور اليومي للطلاب (صباحي)</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success"><i
                                            class="bx bx-check"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">حضور</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($studentPresentMorning); ?></small>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-x"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">غياب</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($studentAbsentMorning); ?></small>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Daily Attendance for Morning Teachers -->
            <div class="col-12 col-md-6 col-lg-6 order-0 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                        <div class="card-title mb-0">
                            <h5 class="m-0 me-2">الحضور اليومي للمعلمين (صباحي)</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success"><i
                                            class="bx bx-check"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">حضور</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($teacherPresentMorning); ?></small>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-danger"><i
                                            class="bx bx-x"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">غياب</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($teacherAbsentMorning); ?></small>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Attendance for evening Students -->
        <div class="row">
            <div class="col-12 col-md-6 col-lg-6 order-0 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                        <div class="card-title mb-0">
                            <h5 class="m-0 me-2">الحضور اليومي للطلاب (مسائي)</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success"><i
                                            class="bx bx-check"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">حضور</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($studentPresentEvening); ?></small>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-danger"><i
                                            class="bx bx-x"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">غياب</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($studentAbsentEvening); ?></small>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Daily Attendance for evening Teachers -->
            <div class="col-12 col-md-6 col-lg-6 order-0 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                        <div class="card-title mb-0">
                            <h5 class="m-0 me-2">الحضور اليومي للمعلمين (مسائي)</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success"><i
                                            class="bx bx-check"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">حضور</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($teacherPresentEvening); ?></small>
                                    </div>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-danger"><i
                                            class="bx bx-x"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">غياب</h6>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium"><?php echo e($teacherAbsentEvening); ?></small>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">تم بناء نظام الإدارة من قبل شركة Foursw 🎉</h5>
                                <p class="mb-4">
                                    لوحة تحكم واجهة المستخدم
                                    من الألوان والبطاقات والطباعة إلى العناصر المعقدة، ستجد الوثائق الكاملة.
                                </p>

                                <a href="javascript:;" class="btn btn-sm btn-label-primary"> FOURSW.COM </a>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="../../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                    alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                    data-app-light-img="illustrations/man-with-laptop-light.png" />
                            </div>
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
<?php /**PATH H:\backend\lms\resources\views/dashboard.blade.php ENDPATH**/ ?>