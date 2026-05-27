<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.7rem 1.5rem; border-radius: 6px; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; }
        .btn-green { background: #16a34a; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        .error-bag { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .info-box { background: #f0fdf4; border: 1px solid #86efac; color: #15803d; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1.5rem; font-size: 0.85rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div><a href="{{ route('admin.students.index') }}">← Back to Students</a></div>
</nav>
<div class="container">
    <div class="card">
        <h1>Add Student</h1>
        <div class="info-box">ℹ️ A unique 10-character Registration ID will be auto-generated.</div>

        @if($errors->any())
            <div class="error-bag">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('admin.students.store') }}">
            @csrf
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Jane Doe" required>

            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="student@example.com" required>

            <label>Initial Password</label>
            <input type="text" name="password" placeholder="Min 6 characters" required>

            <button type="submit" class="btn btn-green">Create Student</button>
            <a href="{{ route('admin.students.index') }}" class="btn btn-gray" style="margin-left:0.5rem;">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>