<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .navbar a:hover { color: white; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        h1 { margin-bottom: 1.5rem; color: #1e293b; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .card { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); text-align: center; }
        .card .number { font-size: 2.5rem; font-weight: bold; }
        .card .label { color: #64748b; margin-top: 0.3rem; }
        .card.blue .number { color: #3b82f6; }
        .card.green .number { color: #16a34a; }
        .card.purple .number { color: #9333ea; }
        .quick-links { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .quick-links h3 { margin-bottom: 1rem; color: #1e293b; }
        .btn { display: inline-block; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; margin: 0.3rem; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-green { background: #16a34a; color: white; }
        .btn-purple { background: #9333ea; color: white; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div>
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
        <a href="{{ route('admin.students.index') }}">Students</a>
        <a href="{{ route('admin.courses.index') }}">Courses</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;color:#94a3b8;cursor:pointer;margin-left:1.5rem;font-size:0.9rem;">Logout</button>
        </form>
    </div>
</nav>
<div class="container">
    <h1>Dashboard</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="cards">
        <div class="card blue">
            <div class="number">{{ $totalTeachers }}</div>
            <div class="label">Teachers</div>
        </div>
        <div class="card green">
            <div class="number">{{ $totalStudents }}</div>
            <div class="label">Students</div>
        </div>
        <div class="card purple">
            <div class="number">{{ $totalCourses }}</div>
            <div class="label">Courses</div>
        </div>
    </div>

    <div class="quick-links">
        <h3>Quick Actions</h3>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-blue">+ Add Teacher</a>
        <a href="{{ route('admin.students.create') }}" class="btn btn-green">+ Add Student</a>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-purple">+ Add Course</a>
    </div>
</div>
</body>
</html>