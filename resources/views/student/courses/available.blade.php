<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Courses</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { color: #1e293b; font-size: 1.5rem; }
        .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.2rem; }
        .course-card { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border-left: 4px solid #1e40af; position: relative; }
        .course-card.closed { border-left-color: #94a3b8; opacity: 0.8; }
        .course-card h3 { color: #1e293b; margin-bottom: 0.4rem; font-size: 1.05rem; }
        .course-card p { color: #64748b; font-size: 0.85rem; margin-bottom: 1rem; }
        .course-meta { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .meta-tag { font-size: 0.78rem; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; }
        .meta-duration { background: #eff6ff; color: #1d4ed8; }
        .meta-limit { background: #fef9c3; color: #ca8a04; }
        .meta-deadline { background: #fee2e2; color: #dc2626; }
        .meta-status { background: #dcfce7; color: #16a34a; }
        .meta-status-draft { background: #e2e8f0; color: #475569; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; font-weight: 600; }
        .btn-primary { background: #1e40af; color: white; }
        .btn-primary:hover { background: #1d3a9e; }
        .btn-disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; }
        .btn-success { background: #16a34a; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-rejected { background: #fee2e2; color: #dc2626; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .empty { text-align: center; color: #94a3b8; padding: 3rem; background: white; border-radius: 10px; }
        .enrollment-badge { position: absolute; top: 1rem; right: 1rem; font-size: 0.75rem; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; }
        .badge-pending { background: #fef9c3; color: #ca8a04; }
        .badge-approved { background: #dcfce7; color: #16a34a; }
        .badge-rejected { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

<<nav class="navbar">
    <span>🎓 Student Portal</span>
    <div>
        <a href="{{ route('student.dashboard') }}">Dashboard</a>
        <a href="{{ route('student.courses.enrolled') }}">My Courses</a>
        <a href="{{ route('student.enrollments.status') }}">Enrollments</a>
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

    <div class="page-header">
        <h1>📚 Available Courses</h1>
        <a href="{{ route('student.enrollments.status') }}" class="btn btn-warning">📋 Track My Enrollments</a>
    </div>

    @if($courses->isEmpty())
        <div class="empty">
            <p style="font-size:2rem;">📭</p>
            <p>No courses available right now.</p>
        </div>
    @else
        <div class="courses-grid">
            @foreach($courses as $course)
            <div class="course-card {{ !$course->is_open ? 'closed' : '' }}">
                
                @if($course->my_enrollment)
                    <span class="enrollment-badge badge-{{ $course->my_enrollment->status }}">
                        {{ ucfirst($course->my_enrollment->status) }}
                    </span>
                @endif

                <h3>{{ $course->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($course->description, 100) ?: 'No description.' }}</p>

                <div class="course-meta">
                    <span class="meta-tag meta-duration">⏱️ {{ $course->duration ?? '—' }}</span>
                    @if($course->course_limit)
                        <span class="meta-tag meta-limit">👥 Limit: {{ $course->course_limit }}</span>
                    @endif
                    @if($course->enrollment_deadline)
                        <span class="meta-tag meta-deadline">📅 {{ \Carbon\Carbon::parse($course->enrollment_deadline)->format('d M Y') }}</span>
                    @endif
                    <span class="meta-tag meta-status{{ $course->status == 'draft' ? '-draft' : '' }}">{{ ucfirst($course->status) }}</span>
                </div>

                @if($course->my_enrollment)
                    @if($course->my_enrollment->status == 'pending')
                        <button class="btn btn-warning" disabled>⏳ Request Pending</button>
                    @elseif($course->my_enrollment->status == 'approved')
                        <a href="{{ route('student.courses.materials', $course->_id) }}" class="btn btn-success">📁 View Materials</a>
                    @elseif($course->my_enrollment->status == 'rejected')
                        <span class="btn btn-rejected" style="cursor:default;">❌ Rejected</span>
                    @endif
                @else
                    @if($course->is_open)
                        <form method="POST" action="{{ route('student.courses.enroll', $course->_id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">📩 Send Enroll Request</button>
                        </form>
                    @else
                        <button class="btn btn-disabled" disabled>🔒 Enrollment Closed</button>
                    @endif
                @endif

            </div>
            @endforeach
        </div>
    @endif

</div>
</body>
</html>