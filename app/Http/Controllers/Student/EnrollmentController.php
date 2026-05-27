<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // Send enrollment request
    public function request($courseId)
    {
        $student   = Auth::user();
        $studentId = (string) $student->_id;

        $course = Course::findOrFail($courseId);

        // Check if course is open
        if (!$course->isOpen()) {
            return back()->with('error', '❌ This course is not accepting enrollments.');
        }

        // Check if already requested or enrolled
        $existing = Enrollment::where('course_id', $courseId)
                              ->where('student_id', $studentId)
                              ->first();

        if ($existing) {
            return back()->with('error', '⚠️ You already have a ' . $existing->status . ' request for this course.');
        }

        Enrollment::create([
            'course_id'    => $courseId,
            'student_id'   => $studentId,
            'teacher_id'   => $course->teacher_id,
            'status'       => 'pending',
            'requested_at' => now(),
        ]);

        return back()->with('success', '✅ Enrollment request sent! Waiting for teacher approval.');
    }

    // Track all enrollment statuses
    public function status()
    {
        $studentId  = (string) Auth::user()->_id;

        $enrollments = Enrollment::where('student_id', $studentId)
                                 ->latest()
                                 ->get()
                                 ->map(function ($enrollment) {
                                     $enrollment->course  = Course::find($enrollment->course_id);
                                     $enrollment->teacher = User::find($enrollment->teacher_id);
                                     return $enrollment;
                                 });

        return view('student.enrollments.status', compact('enrollments'));
    }
}