<?php

use App\Http\Controllers\BusController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentAbsenceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentInvoiceController;
use App\Http\Controllers\TeacherAbsenceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherSalaryController;
use App\Http\Controllers\EmployeeAbsenceController;
use App\Http\Controllers\TeacherPermissionsController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\Teacher\Auth\TeacherAuthController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\TeacherAccountController;
use App\Http\Controllers\Teacher\TeacherQuizController;
use App\Http\Controllers\Teacher\TeacherQuizGradesController;
use App\Http\Controllers\Admin\AdminQuizApprovalController;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('auth.login');});

// Teacher Authentication Routes (Public)
Route::prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/login', [TeacherAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [TeacherAuthController::class, 'login']);
    Route::post('/logout', [TeacherAuthController::class, 'logout'])->name('logout');
});

// Admin Routes (Protected with auth:web)
Route::middleware('auth:web')->group(function () {

    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-account', [MyAccountController::class, 'show'])->name('my-account.show');
    Route::get('/test' ,  function () {
        return view('test');
    })->name('test');


    Route::resource('classes', SchoolClassController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('students', StudentController::class);
    Route::patch('/students/{student}/archive', [StudentController::class, 'archive'])
        ->name('students.archive');


    Route::resource('buses', BusController::class);
    Route::resource('invoices', StudentInvoiceController::class);
    Route::get('invoices/create/{studentId?}', [StudentInvoiceController::class, 'create'])->name('invoices.create');
    Route::resource('quizzes', QuizController::class);

    Route::prefix('quizzes/{quiz}')->group(function () {
        Route::get('grades', [GradeController::class, 'index'])->name('grades.index');
        Route::put('grades', [GradeController::class, 'update'])->name('grades.update');
    });

    Route::prefix('student-absence')->name('student-absence.')->group(function () {
        Route::get('/', [StudentAbsenceController::class, 'index'])->name('index');
        Route::post('/', [StudentAbsenceController::class, 'store'])->name('store');
        Route::get('/monthly', [StudentAbsenceController::class, 'monthly'])->name('monthly');
    });
    Route::prefix('teacher-absence')->name('teacher-absence.')->group(function () {
        Route::get('/', [TeacherAbsenceController::class, 'index'])->name('index');
        Route::post('/', [TeacherAbsenceController::class, 'store'])->name('store');
        Route::get('/monthly', [TeacherAbsenceController::class, 'monthly'])->name('monthly');
    });
    // routes/web.php


    Route::prefix('employee-absence')->group(function () {
        Route::get('/', [EmployeeAbsenceController::class, 'index'])->name('employee-absence.index');
        Route::post('/store', [EmployeeAbsenceController::class, 'store'])->name('employee-absence.store');
        Route::get('/monthly', [EmployeeAbsenceController::class, 'monthly'])->name('employee-absence.monthly');
    });


    // Route::resource('teacher-salaries', controller: TeacherSalaryController::class);
    Route::get('/teacher-salaries', [TeacherSalaryController::class, 'index'])->name('teacher-salaries.index');
    Route::get('/teacher-salaries/create', [TeacherSalaryController::class, 'create'])->name('teacher-salaries.create');
    Route::post('/teacher-salaries', [TeacherSalaryController::class, 'store'])->name('teacher-salaries.store');
    Route::get('/teacher-salaries/{salary}/edit', [TeacherSalaryController::class, 'edit'])->name('teacher-salaries.edit');
    Route::put('/teacher-salaries/{salary}', [TeacherSalaryController::class, 'update'])->name('teacher-salaries.update');
    Route::delete('/teacher-salaries/{salary}', [TeacherSalaryController::class, 'destroy'])->name('teacher-salaries.destroy');
    // Route::get('/teacher-salaries/fetch-data/{teacher}', [TeacherSalaryController::class, 'fetchTeacherData']);

    Route::resource('employees', EmployeeController::class);
    Route::get('/employee-salaries', [EmployeeSalaryController::class, 'index'])->name('employee-salaries.index');
    Route::get('/employee-salaries/create', [EmployeeSalaryController::class, 'create'])->name('employee-salaries.create');
    Route::post('/employee-salaries', [EmployeeSalaryController::class, 'store'])->name('employee-salaries.store');
    Route::get('/employee-salaries/{salary}/edit', [EmployeeSalaryController::class, 'edit'])->name('employee-salaries.edit');
    Route::put('/employee-salaries/{salary}', [EmployeeSalaryController::class, 'update'])->name('employee-salaries.update');
    Route::delete('/employee-salaries/{salary}', [EmployeeSalaryController::class, 'destroy'])->name('employee-salaries.destroy');


    Route::resource('expenses', ExpenseController::class);

           // Teacher Permissions Management
           Route::prefix('admin/permissions')->name('admin.permissions.')->group(function () {
               Route::get('/', [TeacherPermissionsController::class, 'index'])->name('index');
               Route::get('/{teacher}/edit', [TeacherPermissionsController::class, 'edit'])->name('edit');
               Route::post('/{teacher}', [TeacherPermissionsController::class, 'update'])->name('update');
           });

           // Quiz Approval Management
           Route::prefix('admin/quizzes')->name('admin.quizzes.')->group(function () {
               Route::get('/pending', [AdminQuizApprovalController::class, 'indexPending'])->name('pending');
               Route::get('/{quiz}/review', [AdminQuizApprovalController::class, 'review'])->name('review');
               Route::post('/{quiz}/approve', [AdminQuizApprovalController::class, 'approve'])->name('approve');
               Route::post('/{quiz}/reject', [AdminQuizApprovalController::class, 'reject'])->name('reject');
           });
       });

// Teacher Routes (Protected with auth:teacher)
Route::prefix('teacher')->name('teacher.')->middleware('auth:teacher')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-account', [TeacherAccountController::class, 'show'])->name('my-account');

    // Quiz Routes with Permission Middleware
    Route::get('/quizzes', [TeacherQuizController::class, 'index'])
        ->middleware('teacher.permission:quiz_view')
        ->name('quizzes.index');
    Route::get('/quizzes/create', [TeacherQuizController::class, 'create'])
        ->middleware('teacher.permission:quiz_create')
        ->name('quizzes.create');
    Route::post('/quizzes', [TeacherQuizController::class, 'store'])
        ->middleware('teacher.permission:quiz_create')
        ->name('quizzes.store');
    Route::get('/quizzes/{quiz}/edit', [TeacherQuizController::class, 'edit'])
        ->middleware('teacher.permission:quiz_edit')
        ->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [TeacherQuizController::class, 'update'])
        ->middleware('teacher.permission:quiz_edit')
        ->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [TeacherQuizController::class, 'destroy'])
        ->middleware('teacher.permission:quiz_delete')
        ->name('quizzes.destroy');

    // Quiz Grades Routes
    Route::get('/quizzes/{quiz}/grades', [TeacherQuizGradesController::class, 'index'])
        ->middleware('teacher.permission:grade_view')
        ->name('quizzes.grades');
    Route::put('/quizzes/{quiz}/grades', [TeacherQuizGradesController::class, 'update'])
        ->middleware('teacher.permission:grade_edit')
        ->name('quizzes.grades.update');
    Route::put('/quizzes/{quiz}/grades/{id}', [TeacherQuizGradesController::class, 'update'])
        ->middleware('teacher.permission:grade_edit')
        ->name('quizzes.grades.update.single');
});

Route::get('/students/public-show/{student}', [StudentController::class, 'publicShow'])
    ->name('students.public-show');
Route::get('/teachers/public-show/{teacher}', [TeacherController::class, 'publicShow'])
    ->name('teachers.public-show');

// ERRORS
//    Route::get('/page-40', function () {return view('errors.40');})->name('errors.40');
Route::fallback(function () {
    return view('errors.404'); // Your custom 404 view
})->name('fallback');

require __DIR__.'/auth.php';
