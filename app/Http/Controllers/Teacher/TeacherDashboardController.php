<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacher   = Auth::user();
        $teacherId = (string) $teacher->_id;

        // Admin-assigned courses (existing)
        $courses = Course::where('teacher_id', $teacherId)->get();

        // Teacher's own created courses (new)
        $ownCourses = Course::where('created_by_teacher', $teacherId)->get();

        // Pending enrollment count across all own courses
        $ownCourseIds      = $ownCourses->pluck('_id')->map(fn($id) => (string)$id)->toArray();
        $pendingEnrollments = count($ownCourseIds) > 0
            ? Enrollment::whereIn('course_id', $ownCourseIds)
                        ->where('status', 'pending')
                        ->count()
            : 0;

        return view('teacher.dashboard', compact('courses', 'ownCourses', 'pendingEnrollments'));
    }
}