<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Marks</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { color: #1e293b; font-size: 1.5rem; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 1.2rem; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 0.9rem 1rem; text-align: left; font-size: 0.85rem; color: #64748b; border-bottom: 2px solid #e2e8f0; }
        td { padding: 0.9rem 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; color: #334155; }
        tr:last-child td { border-bottom: none; }
        .mark-badge { background: #dcfce7; color: #15803d; padding: 0.3rem 0.8rem; border-radius: 99px; font-weight: bold; font-size: 0.9rem; }
        .grade-badge { background: #eff6ff; color: #1d4ed8; padding: 0.2rem 0.6rem; border-radius: 6px; font-weight: bold; font-size: 0.85rem; }
        .empty { text-align: center; padding: 3rem; color: #94a3b8; }
        .remarks { color: #64748b; font-size: 0.85rem; font-style: italic; }
    </style>
</head>
<body>

<<nav class="navbar">
    <span>🎓 Student Portal</span>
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
    <div class="page-header">
        <h1>📝 My Marks & Grades</h1>
    </div>

    @if($marks->isEmpty())
        <div class="card">
            <div class="empty">
                <p style="font-size:1.5rem;">📭</p>
                <p>No marks available yet.</p>
            </div>
        </div>
    @else
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Mark</th>
                        <th>Grade</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($marks as $item)
                    <tr>
                        <td><strong>{{ $item['course']->title }}</strong></td>
                        <td>
                            @if($item['mark'])
                                <span class="mark-badge">{{ $item['mark']->mark }}/100</span>
                            @else
                                <span style="color:#94a3b8;">Not graded</span>
                            @endif
                        </td>
                        <td>
                            @if($item['mark'] && $item['mark']->grade)
                                <span class="grade-badge">{{ $item['mark']->grade }}</span>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td class="remarks">
                            {{ $item['mark']->remarks ?? '—' }}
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