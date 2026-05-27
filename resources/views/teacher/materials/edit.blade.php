<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Material</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
        .container { max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-bottom: 1.5rem; color: #1e293b; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.7rem 1.5rem; border-radius: 6px; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.85rem; }
        .error-bag { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <span>📚 Teacher Portal</span>
    <a href="{{ route('teacher.materials.index', $course->_id) }}">← Back to Materials</a>
</nav>
<div class="container">
    <div class="card">
        <h1>Edit Material</h1>

        <div class="info-box">
            Current file: <strong>{{ $material->file_name }}</strong><br>
            Leave the file field empty to keep the existing file.
        </div>

        @if($errors->any())
            <div class="error-bag">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('teacher.materials.update', [$course->_id, $material->_id]) }}" enctype="multipart/form-data">
            @csrf
            <label>Material Title</label>
            <input type="text" name="title" value="{{ old('title', $material->title) }}" required>

            <label>Replace File (optional)</label>
            <input type="file" name="file">

            <button type="submit" class="btn btn-blue">Save Changes</button>
            <a href="{{ route('teacher.materials.index', $course->_id) }}" class="btn btn-gray" style="margin-left:0.5rem;">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>