<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Marks</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        h1 { color: #1e293b; margin-bottom: 0.3rem; }
        .subtitle { color: #64748b; font-size: 0.9rem; margin-bottom: 1.5rem; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse; }
        th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        input[type=number], input[type=text] { width: 100%; padding: 0.4rem 0.6rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; }
        .btn { display: inline-block; padding: 0.4rem 0.9rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.85rem; }
        .btn-green { background: #16a34a; color: white; }
        .mark-badge { background: #dcfce7; color: #15803d; padding: 0.2rem 0.6rem; border-radius: 99px; font-weight: bold; font-size: 0.85rem; }
        .empty { text-align: center; color: #94a3b8; padding: 2rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <span>📚 Teacher Portal</span>
    <a href="{{ route('teacher.dashboard') }}">← Back to Dashboard</a>
</nav>
<div class="container">
    <h1>📝 {{ $course->title }} — Student Marks</h1>
    <p class="subtitle">Add or update marks for each enrolled student (out of 100).</p>

    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Reg. ID</th>
                <th>Current Mark</th>
                <th>Mark (0–100)</th>
                <th>Grade</th>
                <th>Remarks</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $i => $student)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $student->name }}</td>
                <td style="font-family:monospace;font-size:0.8rem;color:#475569;">{{ $student->registration_id }}</td>
                <td>
                    @if($student->existing_mark)
                        <span class="mark-badge">{{ $student->existing_mark->mark }}/100</span>
                        @if($student->existing_mark->grade)
                            &nbsp;<span style="color:#9333ea;font-weight:bold;">{{ $student->existing_mark->grade }}</span>
                        @endif
                    @else
                        <span style="color:#94a3b8;">Not graded</span>
                    @endif
                </td>
                <form method="POST" action="{{ route('teacher.marks.store', $course->_id) }}">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->_id }}">
                    <td><input type="number" name="mark" min="0" max="100" step="0.5"
                               value="{{ $student->existing_mark->mark ?? '' }}" required></td>
                    <td><input type="text" name="grade" placeholder="A/B/C..."
                               value="{{ $student->existing_mark->grade ?? '' }}" style="width:70px;"></td>
                    <td><input type="text" name="remarks" placeholder="Optional remarks"
                               value="{{ $student->existing_mark->remarks ?? '' }}"></td>
                    <td>
                        <button type="submit" class="btn btn-green">Save</button>
                    </td>
                </form>
            </tr>
            @empty
            <tr><td colspan="8" class="empty">No students enrolled in this course yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>