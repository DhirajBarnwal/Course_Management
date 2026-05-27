<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginId  = trim($request->login_id);
        $password = $request->password;

        // Determine login field by length and format
        $user = $this->findUser($loginId);

        if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            return back()
                ->withInput($request->only('login_id'))
                ->withErrors(['login_id' => 'Invalid credentials. Please try again.']);
        }

        Auth::login($user, $request->boolean('remember'));

        return $this->redirectByRole($user);
    }

        private function findUser(string $loginId): ?User
    {
        $loginId = trim($loginId);

        // Admin: email
        if (filter_var($loginId, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', $loginId)
                       ->where('role', 'admin')
                       ->first();
        }

        // Teacher: exactly 10 chars starting with T
        if (strlen($loginId) === 10 && strtoupper($loginId[0]) === 'T') {
            return User::where('teacher_id', strtoupper($loginId))
                       ->where('role', 'teacher')
                       ->first();
        }

        // Student: exactly 10 chars starting with S
        if (strlen($loginId) === 10 && strtoupper($loginId[0]) === 'S') {
            return User::where('registration_id', strtoupper($loginId))
                       ->where('role', 'student')
                       ->first();
        }

        // Fallback: try as email for admin
        return User::where('email', $loginId)
                   ->where('role', 'admin')
                   ->first();
    }

    private function redirectByRole(User $user)
    {
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return match($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default   => redirect('/'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}