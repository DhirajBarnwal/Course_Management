<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Materials</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .course-header { background: white; border-radius: 10px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); border-left: 4px solid #16a34a; }
        .course-header h1 { color: #1e293b; font-size: 1.3rem; margin-bottom: 0.3rem; }
        .course-header p { color: #64748b; font-size: 0.9rem; }
        .materials-list { display: flex; flex-direction: column; gap: 1rem; }
        .material-card { background: white; border-radius: 10px; padding: 1.2rem 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.07); display: flex; justify-content: space-between; align-items: center; }
        .material-info h3 { color: #1e293b; font-size: 1rem; margin-bottom: 0.3rem; }
        .material-info p { color: #94a3b8; font-size: 0.82rem; }
        .file-type { background: #eff6ff; color: #1d4ed8; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; font-weight: 600; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-blue:hover { background: #2563eb; }
        .empty { text-align: center; color: #94a3b8; padding: 3rem; background: white; border-radius: 10px; }
        .back-link { display: inline-block; margin-bottom: 1rem; color: #1e40af; text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { text-decoration: underline; }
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
    <a href="{{ route('student.courses.enrolled') }}" class="back-link">← Back to My Courses</a>

    <div class="course-header">
        <h1>📁 {{ $course->title }}</h1>
        <p>{{ $course->description ?: 'No description.' }}</p>
    </div>

    @if($materials->isEmpty())
        <div class="empty">
            <p style="font-size:1.5rem;">📭</p>
            <p>No materials uploaded yet.</p>
        </div>
    @else
        <div class="materials-list">
            @foreach($materials as $material)
            <div class="material-card">
                <div class="material-info">
                    <h3>{{ $material->title }}</h3>
                    <p>Uploaded {{ $material->created_at->format('d M Y') }}</p>
                </div>
                <div style="display:flex;align-items:center;gap:0.8rem;">
                    <span class="file-type">{{ strtoupper($material->file_type) }}</span>
                    <a href="{{ route('student.courses.materials.download', [$course->_id, $material->_id]) }}" class="btn btn-blue">⬇️ Download</a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
</body>
</html>