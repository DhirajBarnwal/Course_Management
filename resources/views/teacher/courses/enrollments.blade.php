<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollment Requests</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e40af; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: white; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .course-info { background: white; border-radius: 10px; padding: 1.2rem 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #1e40af; }
        .course-info h2 { color: #1e293b; font-size: 1.2rem; }
        .course-info p  { color: #64748b; font-size: 0.88rem; margin-top: 0.3rem; }
        .section-title { font-size: 1rem; font-weight: bold; margin-bottom: 0.8rem; padding: 0.5rem 0; border-bottom: 2px solid #e2e8f0; color: #334155; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 1.5rem; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 0.8rem 1rem; text-align: left; font-size: 0.83rem; color: #64748b; border-bottom: 2px solid #e2e8f0; }
        td { padding: 0.85rem 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.88rem; color: #334155; }
        tr:last-child td { border-bottom: none; }
        .btn { padding: 0.3rem 0.8rem; border-radius: 5px; border: none; cursor: pointer; font-size: 0.82rem; text-decoration: none; display: inline-block; font-weight: 600; }
        .btn-approve { background: #16a34a; color: white; }
        .btn-reject  { background: #dc2626; color: white; }
        .btn-back    { background: #e2e8f0; color: #475569; text-decoration: none; display: inline-block; padding: 0.4rem 1rem; border-radius: 6px; font-size: 0.88rem; margin-bottom: 1rem; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .empty { text-align: center; padding: 2rem; color: #94a3b8; }
        .reject-input { padding: 0.25rem 0.5rem; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.82rem; width: 140px; margin-right: 0.3rem; }
        .count-badge { padding: 0.1rem 0.5rem; border-radius: 10px; font-size: 0.78rem; margin-left: 0.5rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>📚 Teacher Panel</strong>
    <div>
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
        <a href="{{ route('teacher.courses.index') }}">My Courses</a>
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

    <a href="{{ route('teacher.courses.index') }}" class="btn-back">← Back to My Courses</a>

    <div class="course-info">
        <h2>📋 Enrollment Requests: {{ $course->title }}</h2>
        <p>Duration: {{ $course->duration ?? '—' }} &nbsp;|&nbsp; Limit: {{ $course->course_limit ?? 'Unlimited' }} &nbsp;|&nbsp; Status: {{ ucfirst($course->status ?? '—') }}</p>
    </div>

    {{-- PENDING --}}
    <div class="section-title">
        ⏳ Pending Requests
        <span class="count-badge" style="background:#fef9c3;color:#ca8a04;">{{ $pending->count() }}</span>
    </div>
    <div class="card">
        @if($pending->isEmpty())
            <div class="empty">No pending requests.</div>
        @else
            <table>
                <thead>
                    <tr><th>Student Name</th><th>Registration ID</th><th>Requested At</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($pending as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student->name ?? 'Unknown' }}</td>
                        <td>{{ $enrollment->student->registration_id ?? '—' }}</td>
                        <td>{{ $enrollment->requested_at ? \Carbon\Carbon::parse($enrollment->requested_at)->format('d M Y, h:i A') : '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('teacher.courses.enrollments.approve', [$course->_id, $enrollment->_id]) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-approve">✅ Approve</button>
                            </form>
                            <form method="POST" action="{{ route('teacher.courses.enrollments.reject', [$course->_id, $enrollment->_id]) }}" style="display:inline;">
                                @csrf
                                <input type="text" name="reason" class="reject-input" placeholder="Reason (optional)">
                                <button type="submit" class="btn btn-reject">❌ Reject</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- APPROVED --}}
    <div class="section-title">
        ✅ Approved
        <span class="count-badge" style="background:#dcfce7;color:#16a34a;">{{ $approved->count() }}</span>
    </div>
    <div class="card">
        @if($approved->isEmpty())
            <div class="empty">No approved enrollments yet.</div>
        @else
            <table>
                <thead>
                    <tr><th>Student Name</th><th>Registration ID</th><th>Approved At</th></tr>
                </thead>
                <tbody>
                    @foreach($approved as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student->name ?? 'Unknown' }}</td>
                        <td>{{ $enrollment->student->registration_id ?? '—' }}</td>
                        <td>{{ $enrollment->reviewed_at ? \Carbon\Carbon::parse($enrollment->reviewed_at)->format('d M Y, h:i A') : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- REJECTED --}}
    <div class="section-title">
        ❌ Rejected
        <span class="count-badge" style="background:#fee2e2;color:#dc2626;">{{ $rejected->count() }}</span>
    </div>
    <div class="card">
        @if($rejected->isEmpty())
            <div class="empty">No rejected enrollments.</div>
        @else
            <table>
                <thead>
                    <tr><th>Student Name</th><th>Registration ID</th><th>Reason</th><th>Rejected At</th></tr>
                </thead>
                <tbody>
                    @foreach($rejected as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student->name ?? 'Unknown' }}</td>
                        <td>{{ $enrollment->student->registration_id ?? '—' }}</td>
                        <td>{{ $enrollment->rejection_reason ?? '—' }}</td>
                        <td>{{ $enrollment->reviewed_at ? \Carbon\Carbon::parse($enrollment->reviewed_at)->format('d M Y, h:i A') : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
</body>
</html>