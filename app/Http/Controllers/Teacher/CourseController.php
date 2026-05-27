<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $teacherId = (string) Auth::user()->_id;
        $courses   = Course::where('teacher_id', $teacherId)->latest()->get();
        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('teacher.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'duration'            => 'required|string',
            'status'              => 'required|in:active,inactive,draft',
            'course_limit'        => 'nullable|integer|min:1',
            'enrollment_deadline' => 'nullable|date',
        ]);

        $teacher = Auth::user();

       Course::create([
    'title'               => $request->title,
    'description'         => $request->description,
    'duration'            => $request->duration,
    'status'              => $request->status,
    'course_limit'        => $request->course_limit,
    'enrollment_deadline' => $request->enrollment_deadline
                             ? \Carbon\Carbon::parse($request->enrollment_deadline)
                             : null,
    'teacher_id'          => (string) $teacher->_id,
    'created_by_teacher'  => (string) $teacher->_id,  // ← ADD THIS LINE
    'enrolled_students'   => [],
]);

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', '✅ Course created successfully!');
    }

    public function edit($id)
    {
        $course = $this->getOwnCourse($id);
        return view('teacher.courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = $this->getOwnCourse($id);

        $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'duration'            => 'required|string',
            'status'              => 'required|in:active,inactive,draft',
            'course_limit'        => 'nullable|integer|min:1',
            'enrollment_deadline' => 'nullable|date',
        ]);

        $course->update([
            'title'               => $request->title,
            'description'         => $request->description,
            'duration'            => $request->duration,
            'status'              => $request->status,
            'course_limit'        => $request->course_limit,
            'enrollment_deadline' => $request->enrollment_deadline
                                     ? \Carbon\Carbon::parse($request->enrollment_deadline)
                                     : null,
        ]);

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', '✅ Course updated successfully!');
    }

    public function destroy($id)
    {
        $course = $this->getOwnCourse($id);
        Enrollment::where('course_id', $id)->delete();
        $course->delete();

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', '✅ Course deleted successfully!');
    }

    public function enrollmentRequests($courseId)
    {
        $course = $this->getOwnCourse($courseId);

        $pending  = Enrollment::where('course_id', $courseId)
                              ->where('status', 'pending')->get()
                              ->map(fn($e) => $this->attachStudent($e));

        $approved = Enrollment::where('course_id', $courseId)
                              ->where('status', 'approved')->get()
                              ->map(fn($e) => $this->attachStudent($e));

        $rejected = Enrollment::where('course_id', $courseId)
                              ->where('status', 'rejected')->get()
                              ->map(fn($e) => $this->attachStudent($e));

        return view('teacher.courses.enrollments',
            compact('course', 'pending', 'approved', 'rejected'));
    }

    public function approveEnrollment($courseId, $enrollmentId)
    {
        $course     = $this->getOwnCourse($courseId);
        $enrollment = Enrollment::where('_id', $enrollmentId)
                                ->where('course_id', $courseId)
                                ->firstOrFail();

        $enrollment->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
        ]);

        $enrolled  = $course->enrolled_students ?? [];
        $studentId = $enrollment->student_id;

        if (!in_array($studentId, $enrolled)) {
            $enrolled[] = $studentId;
            $course->update(['enrolled_students' => $enrolled]);
        }

        return redirect()
            ->route('teacher.courses.enrollments', $courseId)
            ->with('success', '✅ Enrollment approved!');
    }

    public function rejectEnrollment(Request $request, $courseId, $enrollmentId)
    {
        $this->getOwnCourse($courseId);

        $enrollment = Enrollment::where('_id', $enrollmentId)
                                ->where('course_id', $courseId)
                                ->firstOrFail();

        $enrollment->update([
            'status'           => 'rejected',
            'reviewed_at'      => now(),
            'rejection_reason' => $request->reason ?? 'No reason provided.',
        ]);

        return redirect()
            ->route('teacher.courses.enrollments', $courseId)
            ->with('success', '❌ Enrollment rejected.');
    }

    private function getOwnCourse($id)
    {
        $teacherId = (string) Auth::user()->_id;
        return Course::where('_id', $id)
                     ->where('teacher_id', $teacherId)
                     ->firstOrFail();
    }

    private function attachStudent($enrollment)
    {
        $enrollment->student = User::find($enrollment->student_id);
        return $enrollment;
    }
}