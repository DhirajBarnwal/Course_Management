<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Course</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input, textarea { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; margin-bottom: 1rem; }
        textarea { height: 120px; resize: vertical; }
        .btn { display: inline-block; padding: 0.7rem 1.5rem; border-radius: 6px; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; }
        .btn-purple { background: #9333ea; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        .error-bag { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div><a href="{{ route('admin.courses.index') }}">← Back to Courses</a></div>
</nav>
<div class="container">
    <div class="card">
        <h1>Create Course</h1>

        @if($errors->any())
            <div class="error-bag">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('admin.courses.store') }}">
            @csrf
            <label>Course Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Introduction to PHP" required>

            <label>Description (optional)</label>
            <textarea name="description" placeholder="Brief course description...">{{ old('description') }}</textarea>

            <button type="submit" class="btn btn-purple">Create Course</button>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-gray" style="margin-left:0.5rem;">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>