<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teachers</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .btn { display: inline-block; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; border: none; cursor: pointer; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-red { background: #dc2626; color: white; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse; }
        th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        .badge { background: #dbeafe; color: #1d4ed8; padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; font-family: monospace; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 100; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal { background: white; border-radius: 10px; padding: 1.5rem; width: 100%; max-width: 380px; }
        .modal h3 { margin-bottom: 1rem; }
        .modal input { width: 100%; padding: 0.6rem; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 1rem; }
        .modal-buttons { display: flex; gap: 0.5rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.students.index') }}">Students</a>
        <a href="{{ route('admin.courses.index') }}">Courses</a>
    </div>
</nav>
<div class="container">
    <div class="header">
        <h1>Teachers</h1>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-blue">+ Add Teacher</a>
    </div>

    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Teacher ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $i => $teacher)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td><span class="badge">{{ $teacher->teacher_id }}</span></td>
                <td>
                    <button onclick="openReset('{{ $teacher->_id }}')" class="btn btn-blue" style="font-size:0.8rem;padding:0.4rem 0.8rem;">Reset Password</button>
                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher->_id) }}" style="display:inline;" onsubmit="return confirm('Delete this teacher?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red" style="font-size:0.8rem;padding:0.4rem 0.8rem;">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">No teachers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Reset Password Modal -->
<div class="modal-overlay" id="resetModal">
    <div class="modal">
        <h3>🔐 Reset Password</h3>
        <form method="POST" id="resetForm">
            @csrf
            <input type="password" name="password" placeholder="New password (min 6 chars)" required minlength="6">
            <div class="modal-buttons">
                <button type="submit" class="btn btn-blue" style="flex:1;">Reset</button>
                <button type="button" onclick="closeReset()" class="btn" style="flex:1;background:#e2e8f0;color:#333;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReset(id) {
    document.getElementById('resetForm').action = '/admin/teachers/' + id + '/reset-password';
    document.getElementById('resetModal').classList.add('active');
}
function closeReset() {
    document.getElementById('resetModal').classList.remove('active');
}
</script>
</body>
</html>