<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalCourses  = Course::count();

        return view('admin.dashboard', compact(
            'totalTeachers',
            'totalStudents',
            'totalCourses'
        ));
    }
}