<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarkController extends Controller
{
    public function index($courseId)
    {
        $teacher = Auth::user();

        $course = Course::where('_id', $courseId)
                        ->where('teacher_id', (string) $teacher->_id)
                        ->firstOrFail();

        $enrolledIds = $course->enrolled_students ?? [];

        $students = collect();
        foreach ($enrolledIds as $studentId) {
            $student = User::find($studentId);
            if ($student) {
                $mark = Mark::where('course_id', $courseId)
                            ->where('student_id', $studentId)
                            ->first();
                $student->existing_mark = $mark;
                $students->push($student);
            }
        }

        return view('teacher.marks.index', compact('course', 'students'));
    }

    public function store(Request $request, $courseId)
    {
        $teacher = Auth::user();

        $course = Course::where('_id', $courseId)
                        ->where('teacher_id', (string) $teacher->_id)
                        ->firstOrFail();

        $request->validate([
            'student_id' => 'required|string',
            'mark'       => 'required|numeric|min:0|max:100',
            'grade'      => 'nullable|string|max:5',
            'remarks'    => 'nullable|string|max:300',
        ]);

        // Upsert — update if exists, create if not
        $existing = Mark::where('course_id', $courseId)
                        ->where('student_id', $request->student_id)
                        ->first();

        if ($existing) {
            $existing->mark    = $request->mark;
            $existing->grade   = $request->grade;
            $existing->remarks = $request->remarks;
            $existing->save();
        } else {
            Mark::create([
                'course_id'  => $courseId,
                'student_id' => $request->student_id,
                'teacher_id' => (string) $teacher->_id,
                'mark'       => $request->mark,
                'grade'      => $request->grade,
                'remarks'    => $request->remarks,
            ]);
        }

        return back()->with('success', 'Mark saved successfully.');
    }
}