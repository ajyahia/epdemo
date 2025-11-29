<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الحسابات</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            direction: rtl;
            text-align: right;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 14px;
            color: #666;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .summary-row {
            display: table-row;
        }
        .summary-cell {
            display: table-cell;
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
            width: 33.33%;
        }
        .summary-cell h3 {
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }
        .summary-cell .amount {
            font-size: 18px;
            font-weight: bold;
        }
        .income {
            color: #28a745;
        }
        .outcome {
            color: #dc3545;
        }
        .balance {
            color: #007bff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: right;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 13px;
        }
        .table td {
            font-size: 11px;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير الحسابات</h1>
        <p>من <?php echo e($startDate->format('Y-m-d')); ?> إلى <?php echo e($endDate->format('Y-m-d')); ?></p>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <h3>إجمالي الإيرادات</h3>
                <div class="amount income"><?php echo e(number_format($totalIncome)); ?> ج.م</div>
            </div>
            <div class="summary-cell">
                <h3>إجمالي المصروفات</h3>
                <div class="amount outcome"><?php echo e(number_format($totalOutcome)); ?> ج.م</div>
            </div>
            <div class="summary-cell">
                <h3>الرصيد الصافي</h3>
                <div class="amount balance"><?php echo e(number_format($balance)); ?> ج.م</div>
            </div>
        </div>
    </div>

    <h3 style="margin-bottom: 15px; font-size: 16px;">تفاصيل الحسابات المدخلة يدويًا</h3>
    
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>النوع</th>
                <th>التصنيف</th>
                <th>الوصف</th>
                <th>المبلغ</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $manualExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td>
                        <span class="badge <?php echo e($expense->type == 'income' ? 'badge-success' : 'badge-danger'); ?>">
                            <?php echo e($expense->type == 'income' ? 'دخل' : 'مصروف'); ?>

                        </span>
                    </td>
                    <td><?php echo e($expense->category ?? '-'); ?></td>
                    <td><?php echo e($expense->description ?? '-'); ?></td>
                    <td><?php echo e(number_format($expense->amount)); ?></td>
                    <td><?php echo e($expense->date->format('Y-m-d')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">لا توجد بيانات</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>تم الإنشاء في: <?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
    </div>
</body>
</html>

<?php /**PATH I:\backend\lms\resources\views/expenses/pdf.blade.php ENDPATH**/ ?>