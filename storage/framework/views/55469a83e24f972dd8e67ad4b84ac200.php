<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'months' => [],
    'currentMonth' => '',
    'absences' => collect(),
    'weeklyOffs' => [],
    'specialOffs' => [],
    'dayOffs' => [],
    'offLabel' => 'إجازة',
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
    'months' => [],
    'currentMonth' => '',
    'absences' => collect(),
    'weeklyOffs' => [],
    'specialOffs' => [],
    'dayOffs' => [],
    'offLabel' => 'إجازة',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $absencesByDate = $absences->keyBy('date');
    $normalizedSpecialOffs = collect($specialOffs)
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))
        ->toArray();
?>

<ul class="nav nav-pills mb-4">
    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="nav-item">
            <button class="nav-link <?php echo e($key === $currentMonth ? 'active' : ''); ?>"
                    data-bs-toggle="tab" data-bs-target="#month-<?php echo e($key); ?>">
                <?php echo e($name); ?>

            </button>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>

<div class="tab-content">
    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            [$year, $month] = explode('-', $key);
            $date = \Carbon\Carbon::create($year, $month);
            $daysInMonth = $date->daysInMonth;
            $firstDayIndex = $date->dayOfWeekIso % 7;
            $dayCounter = 1 - $firstDayIndex;
        ?>

        <div class="tab-pane table-responsive fade <?php echo e($key === $currentMonth ? 'show active' : ''); ?>"
             id="month-<?php echo e($key); ?>">
            <h5 class="mb-3">الغياب لشهر <?php echo e($name); ?></h5>

            <table class="table table-bordered text-center align-middle">
                <thead>
                <tr>
                    <th>أحد</th>
                    <th>اثنين</th>
                    <th>ثلاثاء</th>
                    <th>أربعاء</th>
                    <th>خميس</th>
                    <th>جمعة</th>
                    <th>سبت</th>
                </tr>
                </thead>
                <tbody>
                <?php while($dayCounter <= $daysInMonth): ?>
                    <tr>
                        <?php for($i = 0; $i < 7; $i++): ?>
                            <?php
                                $currentDate = \Carbon\Carbon::create($year, $month, 1)->addDays($dayCounter - 1);
                                $dateStr = $currentDate->format('Y-m-d');
                                $record = $absencesByDate->get($dateStr);

                                $isWeeklyOff = in_array($i, $weeklyOffs);
                                $isSpecialOff = in_array($dateStr, $normalizedSpecialOffs);
                                $isDayOff = in_array($dayCounter, $dayOffs);
                            ?>

                            <?php if($dayCounter < 1 || $dayCounter > $daysInMonth): ?>
                                <td class="bg-light"></td>
                            <?php else: ?>
                                <?php if($isWeeklyOff || $isSpecialOff || $isDayOff): ?>
                                    <td class="bg-light">
                                        <div class="fw-bold"><?php echo e($dayCounter); ?></div>
                                        <span class="badge bg-label-warning"><?php echo e($offLabel); ?></span>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <div class="fw-bold"><?php echo e($dayCounter); ?></div>
                                        <?php if($record): ?>
                                            <?php if($record->is_present): ?>
                                                <span class="badge bg-label-success"><i class="fa fa-check"></i></span>
                                            <?php else: ?>
                                                <span class="badge bg-label-danger"><i class="fa fa-times"></i></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php $dayCounter++; ?>
                        <?php endfor; ?>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH H:\backend\lms\resources\views/components/absence-calendar.blade.php ENDPATH**/ ?>