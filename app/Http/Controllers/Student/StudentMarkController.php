<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;

class StudentMarkController extends Controller
{
    public function index()
    {
        $studentId = (string) Auth::user()->_id;

        // Get all approved enrollments
        $approvedEnrollments = Enrollment::where('student_id', $studentId)
                                           ->where('status', 'approved')
                                           ->get();

        $marks = collect();
        foreach ($approvedEnrollments as $enrollment) {
            $course = Course::find($enrollment->course_id);
            $mark   = Mark::where('course_id', $enrollment->course_id)
                          ->where('student_id', $studentId)
                          ->first();

            if ($course) {
                $marks->push([
                    'course'    => $course,
                    'mark'      => $mark,
                    'enrollment'=> $enrollment,
                ]);
            }
        }

        return view('student.marks.index', compact('marks'));
    }
}