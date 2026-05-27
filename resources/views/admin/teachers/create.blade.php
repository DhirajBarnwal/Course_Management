<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Teacher</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-bottom: 1.5rem; color: #1e293b; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.7rem 1.5rem; border-radius: 6px; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        .error-bag { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem; }
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.85rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div><a href="{{ route('admin.teachers.index') }}">← Back to Teachers</a></div>
</nav>
<div class="container">
    <div class="card">
        <h1>Add Teacher</h1>

        <div class="info-box">
            ℹ️ A unique 10-character Teacher ID will be auto-generated after saving.
        </div>

        @if($errors->any())
            <div class="error-bag">
                @foreach($errors->all() as $error){{ $error }}<br>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.teachers.store') }}">
            @csrf
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. John Smith" required>

            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="teacher@example.com" required>

            <label>Initial Password</label>
            <input type="text" name="password" placeholder="Min 6 characters" required>

            <button type="submit" class="btn btn-blue">Create Teacher</button>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-gray" style="margin-left:0.5rem;">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>