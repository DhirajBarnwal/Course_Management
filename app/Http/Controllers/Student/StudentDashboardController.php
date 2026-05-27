<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student   = Auth::user();
        $studentId = (string) $student->_id;

        // Count enrollments by status
        $pendingCount  = Enrollment::where('student_id', $studentId)->where('status', 'pending')->count();
        $approvedCount = Enrollment::where('student_id', $studentId)->where('status', 'approved')->count();
        $rejectedCount = Enrollment::where('student_id', $studentId)->where('status', 'rejected')->count();

        // Get approved courses for quick view
        $approvedEnrollments = Enrollment::where('student_id', $studentId)
                                         ->where('status', 'approved')
                                         ->latest()
                                         ->take(3)
                                         ->get();

        $enrolledCourses = collect();
        foreach ($approvedEnrollments as $enrollment) {
            $course = Course::find($enrollment->course_id);
            if ($course) {
                $course->enrollment = $enrollment;
                $enrolledCourses->push($course);
            }
        }

        return view('student.dashboard', compact(
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'enrolledCourses'
        ));
    }
}