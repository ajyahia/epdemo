<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\StudentAbsence;
use App\Models\TeacherAbsence;
use Carbon\Carbon;

class DashboardController extends Controller
{

public function index()
{
    $today = Carbon::today();

    // صباحي
    $morningStudents = Student::where('duration', 'صباحي')->where('is_archived', false)->count();
    $morningTeachers = Teacher::where('duration', 'صباحي')->where('is_archived', false)->count();
    $morningClasses = SchoolClass::where('duration', 'صباحي')->where('is_archived', false)->count();
    $archivedStudents = Student::where('is_archived', true)->count();
    $archivedTeachers = Teacher::where('is_archived', true)->count();
    // مسائي
    $eveningStudents = Student::where('duration', 'مسائي')->where('is_archived', false)->count();
    $eveningTeachers = Teacher::where('duration', 'مسائي')->where('is_archived', false)->count();
    $eveningClasses = SchoolClass::where('duration', 'مسائي')->where('is_archived', false)->count();

    // مؤرشفين
    $archivedStudents = Student::where('is_archived', true)->count();
    $archivedTeachers = Teacher::where('is_archived', true)->count();

    // الحضور الصباحي
    $studentPresentMorning = StudentAbsence::whereDate('date', $today)
        ->whereHas('student', fn($q) => $q->where('duration', 'صباحي'))
        ->where('is_present', true)
        ->count();

    $studentAbsentMorning = StudentAbsence::whereDate('date', $today)
        ->whereHas('student', fn($q) => $q->where('duration', 'صباحي'))
        ->where('is_present', false)
        ->count();

    $teacherPresentMorning = TeacherAbsence::whereDate('date', $today)
        ->whereHas('teacher', fn($q) => $q->where('duration', 'صباحي'))
        ->where('is_present', true)
        ->count();

    $teacherAbsentMorning = TeacherAbsence::whereDate('date', $today)
        ->whereHas('teacher', fn($q) => $q->where('duration', 'صباحي'))
        ->where('is_present', false)
        ->count();

    // الحضور المسائي
    $studentPresentEvening = StudentAbsence::whereDate('date', $today)
        ->whereHas('student', fn($q) => $q->where('duration', 'مسائي'))
        ->where('is_present', true)
        ->count();

    $studentAbsentEvening = StudentAbsence::whereDate('date', $today)
        ->whereHas('student', fn($q) => $q->where('duration', 'مسائي'))
        ->where('is_present', false)
        ->count();

    $teacherPresentEvening = TeacherAbsence::whereDate('date', $today)
        ->whereHas('teacher', fn($q) => $q->where('duration', 'مسائي'))
        ->where('is_present', true)
        ->count();

    $teacherAbsentEvening = TeacherAbsence::whereDate('date', $today)
        ->whereHas('teacher', fn($q) => $q->where('duration', 'مسائي'))
        ->where('is_present', false)
        ->count();

    return view('dashboard', compact(
        'morningStudents', 'morningTeachers', 'morningClasses',
        'eveningStudents', 'eveningTeachers', 'eveningClasses',
        'archivedStudents', 'archivedTeachers',
        'studentPresentMorning', 'studentAbsentMorning',
        'teacherPresentMorning', 'teacherAbsentMorning',
        'studentPresentEvening', 'studentAbsentEvening',
        'teacherPresentEvening', 'teacherAbsentEvening',
        'archivedStudents', 'archivedTeachers'
    ));
}
}
