<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:mongodb.users,email',
            'password' => 'required|string|min:6',
        ]);

        $registrationId = $this->generateRegistrationId();

        User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'password'             => Hash::make($request->password),
            'role'                 => 'student',
            'registration_id'      => $registrationId,
            'must_change_password' => true,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', "Student created! Registration ID: {$registrationId}");
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $student = User::where('role', 'student')->findOrFail($id);
        $student->password             = Hash::make($request->password);
        $student->must_change_password = true;
        $student->save();

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $student->delete();
        return back()->with('success', 'Student deleted.');
    }

    private function generateRegistrationId(): string
    {
        do {
            $id = 'S' . strtoupper(substr(md5(uniqid()), 0, 9));
        } while (User::where('registration_id', $id)->exists());

        return $id;
    }
}