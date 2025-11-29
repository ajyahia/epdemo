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
     <?php $__env->slot('title', null, []); ?> بيانات الطالب - <?php echo e($student->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('heading', null, []); ?> معلومات طلاب المؤسسة <?php $__env->endSlot(); ?>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <!-- الكارد -->
            <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="user-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded my-4" src="<?php echo e(asset('storage/' . $student->img)); ?>"
                                     height="110" width="110" alt="User avatar" />
                                <div class="user-info text-center">
                                    <h4 class="mb-2"><?php echo e($student->name); ?></h4>
                                </div>
                            </div>
                        </div>

                        <h5 class="pb-2 border-bottom mb-4 mt-4">التفاصيل</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ الاتحاق:</span> <?php echo e($student->submission_date); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">رقم ولي الامر:</span> <?php echo e($student->father_phone); ?></li>
                            <?php if($student->alt_father_phone): ?>
                                <li class="mb-3"><span class="fw-medium me-2">رقم ولي الامر:</span> <?php echo e($student->alt_father_phone); ?></li>
                            <?php endif; ?>
                            <li class="mb-3"><span class="fw-medium me-2">حالة الطالب:</span>
                                <span class="badge bg-label-<?php echo e($student->is_archived ? 'danger' : 'success'); ?>">
                                    <?php echo e($student->is_archived ? 'مؤرشف' : 'مفعل'); ?>

                                </span>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">التسجيل الدراسي:</span>
                                <span class="badge bg-label-<?php echo e($student->is_eligible ? 'success' : 'danger'); ?>">
                                    <?php echo e($student->is_eligible ? 'مؤهل' : 'غير مؤهل'); ?>

                                </span>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">العمر:</span>
                                <?php
                                    $birthdate = \Carbon\Carbon::parse($student->birthdate);
                                    $now = \Carbon\Carbon::now();
                                    $age = $birthdate->diff($now);
                                    echo $age->y . ' سنوات, ' . $age->m . ' أشهر, ' . $age->d . ' أيام';
                                ?>
                            </li>
                            <li class="mb-3"><span class="fw-medium me-2">تاريخ الميلاد:</span> <?php echo e($student->birthdate); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">محل الاقامة:</span> <?php echo e($student->address); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">الفترة:</span> <?php echo e($student->duration); ?></li>
                            <li class="mb-3"><span class="fw-medium me-2">الفصل:</span> <?php echo e($student->schoolClass?->name ?? 'بدون فصل'); ?></li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">الباص:</span>
                                <?php echo e($student->bus ? $student->bus->driver_name : 'بدون باص'); ?>

                            </li>
                        </ul>

                        <div class="d-flex justify-content-center pt-3">
                            <a href="<?php echo e(route('students.edit', $student->id)); ?>" class="btn btn-primary me-3">تعديل</a>
                            <a href="<?php echo e(route('invoices.create', $student->id)); ?>" class="btn btn-success">إضافة فاتورة</a>
                        </div>

                        <!-- رابط البروفايل العام -->
                        <div class="mt-3">
                            <label class="form-label fw-bold">رابط البروفايل العام</label>
                            <div class="input-group">
                                <input type="text" class="form-control public-link-input"
                                       value="<?php echo e(route('students.public-show', $student)); ?>" readonly>
                                <button class="btn btn-outline-secondary copy-btn" type="button">
                                    نسخ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- التابات -->
            <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#invoices">الفواتير</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#grades">الاختبارات</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#absence">الغياب الشهري</a></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="invoices">
                            <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $student->studentInvoices,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($student->studentInvoices),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                 <?php $__env->slot('thead', null, []); ?> 
                                    <th>#</th>
                                    <th>نوع الفاتورة</th>
                                    <th>الفصل</th>
                                    <th>إجمالي الفاتورة</th>
                                    <th>المسدد</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>التفاصيل</th>
                                    <th>إجراءات</th>
                                 <?php $__env->endSlot(); ?>

                                <?php $__currentLoopData = $student->studentInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($i+1); ?></td>
                                        <td><?php echo e($invoice->kind); ?></td>
                                        <td><?php echo e($invoice->term); ?></td>
                                        <td><?php echo e($invoice->amount); ?> ج</td>
                                        <td><?php echo e($invoice->paid_amount); ?> ج</td>
                                        <td><?php echo e($invoice->remaining_amount); ?> ج</td>
                                        <td>
                                            <?php if($invoice->remaining_amount <= 0): ?>
                                                <span class="badge bg-label-success">مدفوع</span>
                                            <?php else: ?>
                                                <span class="badge bg-label-danger">غير مدفوع</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#items<?php echo e($invoice->id); ?>">
                                                عرض
                                            </button>
                                            <div id="items<?php echo e($invoice->id); ?>" class="collapse mt-2">
                                                <table class="table table-sm table-bordered text-center mb-0">
                                                    <thead class="table-light">
                                                    <tr>
                                                        <th>الوصف</th>
                                                        <th>القيمة</th>
                                                        <th>النوع</th>
                                                        <th>التاريخ</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $__currentLoopData = $invoice->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td><?php echo e($item['title']); ?></td>
                                                            <td><?php echo e($item['price']); ?> ج</td>
                                                            <td>
                                                            <span class="badge bg-label-<?php echo e($item['type'] == 'add' ? 'success' : 'warning'); ?>">
                                                                <?php echo e($item['type'] == 'add' ? 'إضافة' : 'خصم'); ?>

                                                            </span>
                                                            </td>
                                                            <td><?php echo e($item['date'] ?? '-'); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dropdown">
                                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="<?php echo e(route('invoices.edit', $invoice)); ?>">
                                                        <i class="bx bx-edit-alt me-1"></i> تعديل
                                                    </a>
                                                    <form method="POST" action="<?php echo e(route('invoices.destroy', $invoice)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button class="dropdown-item text-danger"
                                                                onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                            <i class="bx bx-trash me-1"></i> حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $attributes = $__attributesOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $component = $__componentOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__componentOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>



                        </div>

                        <div class="tab-pane fade" id="grades">
                            <?php if (isset($component)) { $__componentOriginal763adc22a288eb0b86d0a18e2464588c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal763adc22a288eb0b86d0a18e2464588c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tables.simple','data' => ['rows' => $grades,'pagination' => false]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tables.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($grades),'pagination' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false)]); ?>
                                 <?php $__env->slot('thead', null, []); ?> 
                                    <th>#</th>
                                    <th>الاختبار</th>
                                    <th>الوصف</th>
                                    <th>تاريخ</th>
                                    <th>النوع</th>
                                    <th>درجة الطالب</th>
                                    <th>الدرجة النهائية</th>
                                    <th>التقدير</th>
                                    <th>صورة الامتحان</th>
                                    <th>إجراءات</th>
                                 <?php $__env->endSlot(); ?>

                                <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $percent = ($grade->mark / $grade->quiz->final_mark) * 100;
                                        $badge = match(true) {
                                            $percent >= 81 => ['success','ممتاز'],
                                            $percent >= 71 => ['primary','جيد جداً'],
                                            $percent >= 61 => ['info','جيد'],
                                            $percent >= 50 => ['warning','مقبول'],
                                            default => ['danger','راسب'],
                                        };
                                    ?>
                                    <tr>
                                        <td><?php echo e($i+1); ?></td>
                                        <td><?php echo e($grade->quiz->title); ?></td>
                                        <td><?php echo e($grade->quiz->description ?? '-'); ?></td>
                                        <td><?php echo e($grade->quiz->date); ?></td>
                                        <td><?php echo e($grade->quiz->kind); ?></td>
                                        <td><?php echo e($grade->mark); ?></td>
                                        <td><?php echo e($grade->quiz->final_mark); ?></td>
                                        <td>
                                            <span class="badge bg-label-<?php echo e($badge[0]); ?>"><?php echo e($badge[1]); ?></span>
                                        </td>
                                        <td>
                                            <?php if($grade->quiz->img): ?>
                                                <a href="<?php echo e(asset('storage/'.$grade->quiz->img)); ?>"
                                                   class="btn btn-sm btn-outline-info" download>
                                                    <i class="bx bx-download"></i> تحميل
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">لا يوجد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="<?php echo e(route('grades.index', $grade->quiz)); ?>">
                                                        تعديل الدرجة
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $attributes = $__attributesOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__attributesOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal763adc22a288eb0b86d0a18e2464588c)): ?>
<?php $component = $__componentOriginal763adc22a288eb0b86d0a18e2464588c; ?>
<?php unset($__componentOriginal763adc22a288eb0b86d0a18e2464588c); ?>
<?php endif; ?>


                        </div>

                        <div class="tab-pane fade" id="absence">
                            <div class="card"><div class="card-body p-0">
                                    <?php if (isset($component)) { $__componentOriginala468f1c0906969154c16681a379c5e33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala468f1c0906969154c16681a379c5e33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.absence-calendar','data' => ['months' => $months,'currentMonth' => $currentMonth,'absences' => $monthlyAbsence,'weeklyOffs' => [5, 6],'offLabel' => 'عطلة']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('absence-calendar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['months' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($months),'currentMonth' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentMonth),'absences' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($monthlyAbsence),'weeklyOffs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([5, 6]),'offLabel' => 'عطلة']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala468f1c0906969154c16681a379c5e33)): ?>
<?php $attributes = $__attributesOriginala468f1c0906969154c16681a379c5e33; ?>
<?php unset($__attributesOriginala468f1c0906969154c16681a379c5e33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala468f1c0906969154c16681a379c5e33)): ?>
<?php $component = $__componentOriginala468f1c0906969154c16681a379c5e33; ?>
<?php unset($__componentOriginala468f1c0906969154c16681a379c5e33); ?>
<?php endif; ?>
                                </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            document.querySelectorAll('.copy-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = btn.closest('.input-group').querySelector('.public-link-input');
                    input.select();
                    input.setSelectionRange(0, 99999);
                    document.execCommand("copy");
                    btn.textContent = "✅ تم النسخ";
                    setTimeout(() => { btn.textContent = "نسخ"; }, 1000);
                });
            });

        </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH H:\backend\lms\resources\views/students/show.blade.php ENDPATH**/ ?>