<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        .navbar {
            background: #0f172a; color: white; padding: 1rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar span { font-weight: bold; font-size: 1rem; }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .nav-links a {
            color: #94a3b8; text-decoration: none;
            font-size: 0.9rem; transition: color 0.2s;
        }
        .nav-links a:hover { color: white; }
        .logout-btn {
            background: none; border: none; color: #94a3b8;
            cursor: pointer; font-size: 0.9rem;
        }
        .logout-btn:hover { color: white; }

        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }

        .welcome-bar {
            background: white; border-radius: 10px; padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem;
        }
        .welcome-bar h1 { color: #1e293b; font-size: 1.4rem; }
        .welcome-bar p  { color: #64748b; font-size: 0.88rem; margin-top: 0.2rem; }

        .btn {
            display: inline-block; padding: 0.55rem 1.2rem;
            border-radius: 6px; text-decoration: none;
            font-size: 0.88rem; border: none; cursor: pointer;
            font-weight: 600;
        }
        .btn-primary  { background: #1e40af; color: white; }
        .btn-primary:hover  { background: #1d3a9e; }
        .btn-blue   { background: #3b82f6; color: white; }
        .btn-blue:hover   { background: #2563eb; }
        .btn-green  { background: #16a34a; color: white; }
        .btn-green:hover  { background: #15803d; }
        .btn-orange { background: #ea580c; color: white; }
        .btn-orange:hover { background: #c2410c; }
        .btn-teal   { background: #0891b2; color: white; }
        .btn-teal:hover   { background: #0e7490; }

        .alert-success {
            background: #dcfce7; border: 1px solid #86efac;
            color: #16a34a; padding: 0.8rem 1rem;
            border-radius: 6px; margin-bottom: 1rem;
        }

        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .stat-card {
            background: white; border-radius: 10px; padding: 1.2rem;
            text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }
        .stat-card .number {
            font-size: 2rem; font-weight: bold; margin-bottom: 0.3rem;
        }
        .stat-card .label { color: #64748b; font-size: 0.85rem; }
        .color-blue   { color: #1e40af; }
        .color-green  { color: #16a34a; }
        .color-orange { color: #ea580c; }

        /* Section header */
        .section-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 1rem;
        }
        .section-header h2 { color: #1e293b; font-size: 1.1rem; }

        /* Course Cards */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.2rem; margin-bottom: 2rem;
        }
        .course-card {
            background: white; border-radius: 10px; padding: 1.4rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border-left: 4px solid #3b82f6;
        }
        .course-card.own-course { border-left-color: #1e40af; }

        .course-card h3 { color: #1e293b; margin-bottom: 0.4rem; font-size: 1rem; }
        .course-card p  { color: #64748b; font-size: 0.83rem; margin-bottom: 0.8rem; }

        .course-meta {
            display: flex; gap: 0.8rem; flex-wrap: wrap;
            margin-bottom: 0.8rem;
        }
        .meta-tag {
            font-size: 0.78rem; padding: 0.2rem 0.6rem;
            border-radius: 12px; font-weight: 600;
        }
        .meta-enrolled { background: #dbeafe; color: #1e40af; }
        .meta-status-active   { background: #dcfce7; color: #16a34a; }
        .meta-status-inactive { background: #fee2e2; color: #dc2626; }
        .meta-status-draft    { background: #fef9c3; color: #ca8a04; }

        .card-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }

        .badge-new {
            background: #1e40af; color: white;
            font-size: 0.7rem; padding: 0.15rem 0.5rem;
            border-radius: 10px; margin-left: 0.4rem;
            vertical-align: middle;
        }

        .empty {
            text-align: center; color: #94a3b8;
            padding: 2.5rem; background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .divider {
            border: none; border-top: 2px solid #e2e8f0;
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <span>📚 Teacher Portal</span>
    <div class="nav-links">
        <a href="{{ route('teacher.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('teacher.courses.index') }}">📋 My Courses</a>
        <a href="{{ route('teacher.courses.create') }}">➕ Create Course</a>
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

    {{-- WELCOME BAR --}}
    <div class="welcome-bar">
        <div>
            <h1>Welcome, {{ Auth::user()->name }} 👋</h1>
            <p>Teacher ID: <strong>{{ Auth::user()->teacher_id }}</strong></p>
        </div>
        <a href="{{ route('teacher.courses.create') }}" class="btn btn-primary">
            ➕ Create New Course
        </a>
    </div>

    {{-- STATS ROW --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="number color-blue">{{ $courses->count() }}</div>
            <div class="label">Assigned Courses</div>
        </div>
        <div class="stat-card">
            <div class="number color-green">
                {{ $courses->sum(fn($c) => count($c->enrolled_students ?? [])) }}
            </div>
            <div class="label">Total Students</div>
        </div>
        <div class="stat-card">
            <div class="number color-blue">{{ $ownCourses->count() }}</div>
            <div class="label">My Created Courses</div>
        </div>
        <div class="stat-card">
            <div class="number color-orange">{{ $pendingEnrollments }}</div>
            <div class="label">Pending Approvals</div>
        </div>
    </div>

    {{-- MY CREATED COURSES (NEW) --}}
    <div class="section-header">
        <h2>📋 My Created Courses
            @if($ownCourses->count() > 0)
                <span class="badge-new">{{ $ownCourses->count() }}</span>
            @endif
        </h2>
        <a href="{{ route('teacher.courses.index') }}" class="btn btn-primary" style="font-size:0.82rem;padding:0.4rem 0.9rem;">
            Manage All →
        </a>
    </div>

    @if($ownCourses->isEmpty())
        <div class="empty" style="margin-bottom:1.5rem;">
            <p style="font-size:1.5rem;">📭</p>
            <p style="margin-top:0.5rem;">You haven't created any courses yet.</p>
            <a href="{{ route('teacher.courses.create') }}"
               class="btn btn-primary" style="margin-top:1rem;display:inline-block;">
                ➕ Create Your First Course
            </a>
        </div>
    @else
        <div class="courses-grid" style="margin-bottom:1.5rem;">
            @foreach($ownCourses as $course)
            <div class="course-card own-course">
                <h3>{{ $course->title }}</h3>
                <p>{{ Str::limit($course->description, 80) }}</p>
                <div class="course-meta">
                    <span class="meta-tag meta-enrolled">
                        👥 {{ count($course->enrolled_students ?? []) }} enrolled
                    </span>
                    <span class="meta-tag meta-status-{{ $course->status ?? 'draft' }}">
                        {{ ucfirst($course->status ?? 'draft') }}
                    </span>
                </div>
                <div class="card-actions">
                    <a href="{{ route('teacher.courses.enrollments', $course->_id) }}"
                       class="btn btn-orange" style="font-size:0.8rem;padding:0.4rem 0.8rem;">
                        🔔 Enrollments
                    </a>
                    <a href="{{ route('teacher.materials.index', $course->_id) }}"
                       class="btn btn-blue" style="font-size:0.8rem;padding:0.4rem 0.8rem;">
                        📁 Materials
                    </a>
                    <a href="{{ route('teacher.marks.index', $course->_id) }}"
                       class="btn btn-green" style="font-size:0.8rem;padding:0.4rem 0.8rem;">
                        📝 Marks
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <hr class="divider">

    {{-- ADMIN ASSIGNED COURSES (EXISTING) --}}
    <div class="section-header">
        <h2>🎓 Admin-Assigned Courses</h2>
    </div>

    @if($courses->isEmpty())
        <div class="empty">
            <p style="font-size:1.5rem;">📭</p>
            <p style="margin-top:0.5rem;">No courses assigned by admin yet.</p>
        </div>
    @else
        <div class="courses-grid">
            @foreach($courses as $course)
            <div class="course-card">
                <h3>{{ $course->title }}</h3>
                <p>{{ Str::limit($course->description, 80) ?: 'No description.' }}</p>
                <div class="course-meta">
                    <span class="meta-tag meta-enrolled">
                        👥 {{ count($course->enrolled_students ?? []) }} enrolled
                    </span>
                </div>
                <div class="card-actions">
                    <a href="{{ route('teacher.materials.index', $course->_id) }}"
                       class="btn btn-blue" style="font-size:0.8rem;padding:0.4rem 0.8rem;">
                        📁 Materials
                    </a>
                    <a href="{{ route('teacher.marks.index', $course->_id) }}"
                       class="btn btn-green" style="font-size:0.8rem;padding:0.4rem 0.8rem;">
                        📝 Marks
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
</body>
</html>