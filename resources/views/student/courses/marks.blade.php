<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Marks</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; margin-left: 1.5rem; }
        .navbar a:hover { color: white; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.5rem; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        h1 { color: #1e293b; margin-bottom: 1.5rem; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border-collapse: collapse; }
        th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        .mark-badge { background: #dcfce7; color: #15803d; padding: 0.25rem 0.7rem; border-radius: 99px; font-weight: bold; }
        .grade-badge { background: #f3e8ff; color: #7c3aed; padding: 0.25rem 0.7rem; border-radius: 99px; font-weight: bold; }
        .pending { color: #94a3b8; font-style: italic; }
        .empty { text-align: center; color: #94a3b8; padding: 2rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>🎓 Student Portal</strong>
    <div>
        <a href="{{ route('student.dashboard') }}">Dashboard</a>
        <a href="{{ route('student.courses.enrolled') }}">My Courses</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>
<div class="container">
    <h1>📝 My Marks & Grades</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Course</th>
                <th>Mark</th>
                <th>Grade</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $i => $result)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $result['course']->title }}</td>
                <td>
                    @if($result['mark'])
                        <span class="mark-badge">{{ $result['mark']->mark }}/100</span>
                    @else
                        <span class="pending">Not graded yet</span>
                    @endif
                </td>
                <td>
                    @if($result['mark'] && $result['mark']->grade)
                        <span class="grade-badge">{{ $result['mark']->grade }}</span>
                    @else
                        <span class="pending">—</span>
                    @endif
                </td>
                <td style="color:#475569;">
                    {{ $result['mark']->remarks ?? '—' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="empty">You are not enrolled in any courses yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>