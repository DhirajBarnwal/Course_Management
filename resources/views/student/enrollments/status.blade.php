<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollment Status</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { color: #1e293b; font-size: 1.5rem; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 0.9rem 1rem; text-align: left; font-size: 0.85rem; color: #64748b; border-bottom: 2px solid #e2e8f0; }
        td { padding: 0.9rem 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; color: #334155; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }
        .badge { padding: 0.25rem 0.7rem; border-radius: 20px; font-size: 0.78rem; font-weight: bold; }
        .badge-pending { background: #fef9c3; color: #ca8a04; }
        .badge-approved { background: #dcfce7; color: #16a34a; }
        .badge-rejected { background: #fee2e2; color: #dc2626; }
        .empty { text-align: center; padding: 2rem; color: #94a3b8; }
        .btn { display: inline-block; padding: 0.4rem 0.9rem; border-radius: 6px; text-decoration: none; font-size: 0.82rem; border: none; cursor: pointer; }
        .btn-blue { background: #3b82f6; color: white; }
        .section-title { font-size: 1rem; font-weight: bold; margin-bottom: 0.8rem; color: #334155; }
    </style>
</head>
<body>

<<nav class="navbar">
    <span>🎓 Student Portal</span>
    <div>
        <a href="{{ route('student.dashboard') }}">Dashboard</a>
        <a href="{{ route('student.courses.available') }}">Available</a>
        <a href="{{ route('student.courses.enrolled') }}">My Courses</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>📋 My Enrollment Requests</h1>
        <a href="{{ route('student.courses.available') }}" class="btn btn-blue">+ New Request</a>
    </div>

    @if($enrollments->isEmpty())
        <div class="card">
            <div class="empty">
                <p style="font-size:1.5rem;">📭</p>
                <p>No enrollment requests yet.</p>
            </div>
        </div>
    @else
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th>Reviewed</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $index => $enrollment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $enrollment->course->title ?? 'Unknown' }}</strong></td>
                        <td>{{ $enrollment->teacher->name ?? 'Unknown' }}</td>
                        <td>
                            <span class="badge badge-{{ $enrollment->status }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </td>
                        <td style="color:#64748b;font-size:0.82rem;">
                            {{ $enrollment->requested_at ? \Carbon\Carbon::parse($enrollment->requested_at)->format('d M Y, h:i A') : '—' }}
                        </td>
                        <td style="color:#64748b;font-size:0.82rem;">
                            {{ $enrollment->reviewed_at ? \Carbon\Carbon::parse($enrollment->reviewed_at)->format('d M Y, h:i A') : '—' }}
                        </td>
                        <td style="color:#dc2626;font-size:0.82rem;">
                            {{ $enrollment->rejection_reason ?? '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
</body>
</html>