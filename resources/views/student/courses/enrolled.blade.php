<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { color: #1e293b; font-size: 1.5rem; }
        .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.2rem; }
        .course-card { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border-left: 4px solid #16a34a; }
        .course-card h3 { color: #1e293b; margin-bottom: 0.4rem; }
        .course-card p { color: #64748b; font-size: 0.85rem; margin-bottom: 1rem; }
        .course-meta { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .meta-tag { font-size: 0.78rem; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; }
        .meta-teacher { background: #dbeafe; color: #1e40af; }
        .meta-approved { background: #dcfce7; color: #16a34a; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; font-weight: 600; }
        .btn-green { background: #16a34a; color: white; }
        .btn-blue { background: #3b82f6; color: white; }
        .empty { text-align: center; color: #94a3b8; padding: 3rem; background: white; border-radius: 10px; }
    </style>
</head>
<body>

<<nav class="navbar">
    <span>🎓 Student Portal</span>
    <div>
        <a href="{{ route('student.dashboard') }}">Dashboard</a>
        <a href="{{ route('student.courses.available') }}">Available</a>
        <a href="{{ route('student.enrollments.status') }}">Enrollments</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>✅ My Enrolled Courses</h1>
        <a href="{{ route('student.courses.available') }}" class="btn btn-blue">+ Enroll in More</a>
    </div>

    @if($courses->isEmpty())
        <div class="empty">
            <p style="font-size:2rem;">📭</p>
            <p>You are not enrolled in any courses yet.</p>
            <a href="{{ route('student.courses.available') }}" class="btn btn-green" style="margin-top:1rem;display:inline-block;">Browse Courses</a>
        </div>
    @else
        <div class="courses-grid">
            @foreach($courses as $course)
            <div class="course-card">
                <h3>{{ $course->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($course->description, 100) ?: 'No description.' }}</p>
                <div class="course-meta">
                    <span class="meta-tag meta-teacher">👨‍🏫 {{ $course->teacher->name ?? 'Unknown' }}</span>
                    <span class="meta-tag meta-approved">✅ Approved {{ $course->enrollment->reviewed_at ? \Carbon\Carbon::parse($course->enrollment->reviewed_at)->format('d M Y') : '' }}</span>
                </div>
                <a href="{{ route('student.courses.materials', $course->_id) }}" class="btn btn-green">📁 View Materials</a>
            </div>
            @endforeach
        </div>
    @endif
</div>
</body>
</html>