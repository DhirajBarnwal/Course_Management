<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar span { font-weight: bold; }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .nav-links a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
        .nav-links a:hover { color: white; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; }
        .logout-btn:hover { color: white; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .welcome-bar { background: white; border-radius: 10px; padding: 1.2rem 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        .welcome-bar h1 { color: #1e293b; font-size: 1.4rem; }
        .welcome-bar p { color: #64748b; font-size: 0.88rem; margin-top: 0.2rem; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card { background: white; border-radius: 10px; padding: 1.2rem; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin-bottom: 0.3rem; }
        .stat-card .label { color: #64748b; font-size: 0.85rem; }
        .color-blue { color: #1e40af; }
        .color-green { color: #16a34a; }
        .color-orange { color: #ea580c; }
        .color-red { color: #dc2626; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .section-header h2 { color: #1e293b; font-size: 1.1rem; }
        .btn { display: inline-block; padding: 0.55rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.88rem; border: none; cursor: pointer; font-weight: 600; }
        .btn-primary { background: #1e40af; color: white; }
        .btn-green { background: #16a34a; color: white; }
        .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.2rem; }
        .course-card { background: white; border-radius: 10px; padding: 1.4rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border-left: 4px solid #16a34a; }
        .course-card h3 { color: #1e293b; margin-bottom: 0.4rem; font-size: 1rem; }
        .course-card p { color: #64748b; font-size: 0.83rem; margin-bottom: 0.8rem; }
        .course-meta { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 0.8rem; }
        .meta-tag { font-size: 0.78rem; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; }
        .meta-teacher { background: #dbeafe; color: #1e40af; }
        .empty { text-align: center; color: #94a3b8; padding: 2.5rem; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
    </style>
</head>
<body>

<<nav class="navbar">
    <span>🎓 Student Portal</span>
    <div class="nav-links">
        <a href="{{ route('student.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('student.courses.available') }}">📚 Available Courses</a>
        <a href="{{ route('student.courses.enrolled') }}">✅ My Courses</a>
        <a href="{{ route('student.enrollments.status') }}">📋 Enrollments</a>
        <a href="{{ route('student.marks') }}">📝 Marks</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="welcome-bar">
        <div>
            <h1>Welcome, {{ Auth::user()->name }} 👋</h1>
            <p>Registration ID: <strong>{{ Auth::user()->registration_id }}</strong></p>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="number color-blue">{{ $pendingCount }}</div>
            <div class="label">Pending Requests</div>
        </div>
        <div class="stat-card">
            <div class="number color-green">{{ $approvedCount }}</div>
            <div class="label">Approved Courses</div>
        </div>
        <div class="stat-card">
            <div class="number color-orange">{{ $rejectedCount }}</div>
            <div class="label">Rejected</div>
        </div>
    </div>

    <div class="section-header">
        <h2>📚 Recently Enrolled Courses</h2>
        <a href="{{ route('student.courses.available') }}" class="btn btn-primary">Browse All Courses →</a>
    </div>

    @if($enrolledCourses->isEmpty())
        <div class="empty">
            <p style="font-size:1.5rem;">📭</p>
            <p style="margin-top:0.5rem;">No approved courses yet. Browse available courses and send enrollment requests!</p>
            <a href="{{ route('student.courses.available') }}" class="btn btn-green" style="margin-top:1rem;display:inline-block;">Find Courses</a>
        </div>
    @else
        <div class="courses-grid">
            @foreach($enrolledCourses as $course)
            <div class="course-card">
                <h3>{{ $course->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                <div class="course-meta">
                    <span class="meta-tag meta-teacher">👨‍🏫 {{ $course->teacher->name ?? 'Unknown' }}</span>
                </div>
                <a href="{{ route('student.courses.materials', $course->_id) }}" class="btn btn-green" style="font-size:0.8rem;padding:0.4rem 0.8rem;">📁 Materials</a>
            </div>
            @endforeach
        </div>
    @endif

</div>
</body>
</html>