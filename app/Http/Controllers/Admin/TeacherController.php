<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')->latest()->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:mongodb.users,email',
            'password' => 'required|string|min:6',
        ]);

        $teacherId = $this->generateTeacherId();

        User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'password'             => Hash::make($request->password),
            'role'                 => 'teacher',
            'teacher_id'           => $teacherId,
            'must_change_password' => true,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', "Teacher created! Teacher ID: {$teacherId}");
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $teacher = User::where('role', 'teacher')->findOrFail($id);
        $teacher->password             = Hash::make($request->password);
        $teacher->must_change_password = true;
        $teacher->save();

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);
        $teacher->delete();
        return back()->with('success', 'Teacher deleted.');
    }

    private function generateTeacherId(): string
    {
        do {
            $id = 'T' . strtoupper(substr(md5(uniqid()), 0, 9));
        } while (User::where('teacher_id', $id)->exists());

        return $id;
    }
}