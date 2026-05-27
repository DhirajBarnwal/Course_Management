<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentCourseController extends Controller
{
    // View all available courses
    public function available()
    {
        $studentId = (string) Auth::user()->_id;

        $courses = Course::where('status', 'active')->latest()->get();

        // Attach enrollment status to each course
        foreach ($courses as $course) {
            $enrollment = Enrollment::where('course_id', (string) $course->_id)
                                    ->where('student_id', $studentId)
                                    ->first();
            $course->my_enrollment = $enrollment;
            $course->is_open = $course->isOpen();
        }

        return view('student.courses.available', compact('courses'));
    }

    // View enrolled (approved) courses
    public function enrolled()
    {
        $studentId = (string) Auth::user()->_id;

        $approvedEnrollments = Enrollment::where('student_id', $studentId)
                                         ->where('status', 'approved')
                                         ->get();

        $courses = collect();
        foreach ($approvedEnrollments as $enrollment) {
            $course = Course::find($enrollment->course_id);
            if ($course) {
                $course->enrollment = $enrollment;
                $courses->push($course);
            }
        }

        return view('student.courses.enrolled', compact('courses'));
    }

    // View materials for an enrolled course
    public function materials($courseId)
    {
        $studentId = (string) Auth::user()->_id;

        // Check if student is approved for this course
        $enrollment = Enrollment::where('course_id', $courseId)
                                  ->where('student_id', $studentId)
                                  ->where('status', 'approved')
                                  ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.available')
                             ->with('error', '❌ You are not enrolled in this course.');
        }

        $course = Course::findOrFail($courseId);
        $materials = Material::where('course_id', $courseId)->latest()->get();

        return view('student.courses.materials', compact('course', 'materials'));
    }

    // Download material
    public function downloadMaterial($courseId, $materialId)
    {
        $studentId = (string) Auth::user()->_id;

        // Verify enrollment
        $enrollment = Enrollment::where('course_id', $courseId)
                                  ->where('student_id', $studentId)
                                  ->where('status', 'approved')
                                  ->first();

        if (!$enrollment) {
            abort(403, 'Access denied.');
        }

        $material = Material::where('_id', $materialId)
                            ->where('course_id', $courseId)
                            ->firstOrFail();

        return Storage::disk('public')->download($material->file_path, $material->file_name);
    }
}