<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Course</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e40af; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 1.2rem; font-size: 0.9rem; }
        .logout-btn { background: none; border: none; color: white; cursor: pointer; font-size: 0.9rem; margin-left: 1.2rem; }
        .container { max-width: 700px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); padding: 2rem; }
        h1 { color: #1e293b; margin-bottom: 1.5rem; font-size: 1.4rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.4rem; font-weight: bold; color: #475569; font-size: 0.9rem; }
        input, textarea, select { width: 100%; padding: 0.7rem 1rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; color: #1e293b; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #1e40af; }
        textarea { resize: vertical; min-height: 100px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .btn { padding: 0.7rem 1.5rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.95rem; text-decoration: none; display: inline-block; font-weight: 600; }
        .btn-primary   { background: #1e40af; color: white; }
        .btn-secondary { background: #e2e8f0; color: #475569; margin-left: 0.5rem; }
        .error-text { color: #dc2626; font-size: 0.82rem; margin-top: 0.3rem; }
        .hint { font-size: 0.8rem; color: #94a3b8; margin-top: 0.3rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem; }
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
    <div class="card">
        <h1>➕ Create New Course</h1>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error){{ $error }}<br>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('teacher.courses.store') }}">
            @csrf
            <div class="form-group">
                <label>Course Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Introduction to PHP">
                @error('title')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" placeholder="Describe what students will learn...">{{ old('description') }}</textarea>
                @error('description')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Duration *</label>
                    <input type="text" name="duration" value="{{ old('duration') }}" placeholder="e.g. 8 weeks">
                    @error('duration')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status">
                        <option value="active"   {{ old('status') == 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="draft"    {{ old('status') == 'draft'    ? 'selected' : '' }}>Draft</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="error-text">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Course Limit</label>
                    <input type="number" name="course_limit" value="{{ old('course_limit') }}" placeholder="e.g. 30" min="1">
                    <p class="hint">Leave blank for unlimited</p>
                    @error('course_limit')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label>Enrollment Deadline</label>
                    <input type="date" name="enrollment_deadline" value="{{ old('enrollment_deadline') }}">
                    <p class="hint">Leave blank for no deadline</p>
                    @error('enrollment_deadline')<p class="error-text">{{ $message }}</p>@enderror
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn btn-primary">✅ Create Course</button>
                <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>