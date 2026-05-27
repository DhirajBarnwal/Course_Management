<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        Course::create([
            'title'            => $request->title,
            'description'      => $request->description,
            'teacher_id'       => null,
            'enrolled_students'=> [],
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit($id)
    {
        $course   = Course::findOrFail($id);
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        $course = Course::findOrFail($id);
        $course->update([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated.');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return back()->with('success', 'Course deleted.');
    }

    public function assignTeacher(Request $request, $id)
    {
        $request->validate([
            'teacher_id' => 'required|exists:mongodb.users,_id',
        ]);

        $course = Course::findOrFail($id);
        $course->update(['teacher_id' => $request->teacher_id]);

        return back()->with('success', 'Teacher assigned successfully.');
    }

    public function enrollStudent(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:mongodb.users,_id',
        ]);

        $course = Course::findOrFail($id);

        $enrolled = $course->enrolled_students ?? [];

        if (in_array($request->student_id, $enrolled)) {
            return back()->with('error', 'Student is already enrolled.');
        }

        $enrolled[] = $request->student_id;
        $course->update(['enrolled_students' => $enrolled]);

        return back()->with('success', 'Student enrolled successfully.');
    }
}