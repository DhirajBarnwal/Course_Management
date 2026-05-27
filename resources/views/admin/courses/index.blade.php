<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #1e293b; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .btn { display: inline-block; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; }
        .btn-purple { background: #9333ea; color: white; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-red { background: #dc2626; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse; }
        th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .tag { background: #f3e8ff; color: #7c3aed; padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 100; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal { background: white; border-radius: 10px; padding: 1.5rem; width: 100%; max-width: 400px; }
        .modal h3 { margin-bottom: 1rem; }
        .modal select, .modal input { width: 100%; padding: 0.6rem; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 1rem; }
        .modal-buttons { display: flex; gap: 0.5rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <strong>👑 CMS Admin</strong>
    <div>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
        <a href="{{ route('admin.students.index') }}">Students</a>
    </div>
</nav>
<div class="container">
    <div class="header">
        <h1>Courses</h1>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-purple">+ Add Course</a>
    </div>

    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif

    <table>
        <thead>
            <tr><th>#</th><th>Title</th><th>Teacher</th><th>Students</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($courses as $i => $course)
            @php
                $teacher = $course->teacher_id
                    ? \App\Models\User::find($course->teacher_id)
                    : null;
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <strong>{{ $course->title }}</strong><br>
                    <small style="color:#94a3b8;">{{ Str::limit($course->description, 60) }}</small>
                </td>
                <td>
                    @if($teacher)
                        <span class="tag">{{ $teacher->name }}</span>
                    @else
                        <span style="color:#94a3b8;">Not assigned</span>
                    @endif
                </td>
                <td>{{ count($course->enrolled_students ?? []) }}</td>
                <td>
                    <a href="{{ route('admin.courses.edit', $course->_id) }}" class="btn btn-blue" style="padding:0.4rem 0.8rem;">Edit</a>
                    <button onclick="openAssign('{{ $course->_id }}')" class="btn btn-purple" style="padding:0.4rem 0.8rem;">Assign Teacher</button>
                    <button onclick="openEnroll('{{ $course->_id }}')" class="btn btn-gray" style="padding:0.4rem 0.8rem;color:#333;">Enroll Student</button>
                    <form method="POST" action="{{ route('admin.courses.destroy', $course->_id) }}" style="display:inline;" onsubmit="return confirm('Delete this course?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-red" style="padding:0.4rem 0.8rem;">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">No courses yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Assign Teacher Modal -->
<div class="modal-overlay" id="assignModal">
    <div class="modal">
        <h3>👨‍🏫 Assign Teacher</h3>
        <form method="POST" id="assignForm">
            @csrf
            <select name="teacher_id" required>
                <option value="">-- Select Teacher --</option>
                @foreach(\App\Models\User::where('role','teacher')->get() as $t)
                    <option value="{{ $t->_id }}">{{ $t->name }} ({{ $t->teacher_id }})</option>
                @endforeach
            </select>
            <div class="modal-buttons">
                <button type="submit" class="btn btn-purple" style="flex:1;">Assign</button>
                <button type="button" onclick="closeAssign()" class="btn btn-gray" style="flex:1;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Enroll Student Modal -->
<div class="modal-overlay" id="enrollModal">
    <div class="modal">
        <h3>🎓 Enroll Student</h3>
        <form method="POST" id="enrollForm">
            @csrf
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                @foreach(\App\Models\User::where('role','student')->get() as $s)
                    <option value="{{ $s->_id }}">{{ $s->name }} ({{ $s->registration_id }})</option>
                @endforeach
            </select>
            <div class="modal-buttons">
                <button type="submit" class="btn btn-blue" style="flex:1;">Enroll</button>
                <button type="button" onclick="closeEnroll()" class="btn btn-gray" style="flex:1;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAssign(id) {
    document.getElementById('assignForm').action = '/admin/courses/' + id + '/assign-teacher';
    document.getElementById('assignModal').classList.add('active');
}
function closeAssign() { document.getElementById('assignModal').classList.remove('active'); }
function openEnroll(id) {
    document.getElementById('enrollForm').action = '/admin/courses/' + id + '/enroll-student';
    document.getElementById('enrollModal').classList.add('active');
}
function closeEnroll() { document.getElementById('enrollModal').classList.remove('active'); }
</script>
</body>
</html>