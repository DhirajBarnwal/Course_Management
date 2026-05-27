<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses — Teacher</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        .navbar {
            background: #1e40af; color: white; padding: 1rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar a { color: white; text-decoration: none; margin-left: 1rem; font-size: 0.9rem; }
        .navbar a:hover { text-decoration: underline; }

        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }

        .page-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 1.5rem;
        }
        .page-header h1 { color: #1e293b; font-size: 1.5rem; }

        .btn {
            padding: 0.5rem 1.2rem; border-radius: 6px;
            text-decoration: none; font-size: 0.9rem;
            border: none; cursor: pointer; display: inline-block;
        }
        .btn-primary { background: #1e40af; color: white; }
        .btn-primary:hover { background: #1d3a9e; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger  { background: #dc2626; color: white; }
        .btn-danger:hover  { background: #b91c1c; }
        .btn-info    { background: #0891b2; color: white; }
        .btn-info:hover    { background: #0e7490; }
        .btn-success { background: #16a34a; color: white; }
        .btn-success:hover { background: #15803d; }

        .alert-success {
            background: #dcfce7; border: 1px solid #86efac;
            color: #16a34a; padding: 0.8rem 1rem;
            border-radius: 6px; margin-bottom: 1rem;
        }
        .alert-error {
            background: #fee2e2; border: 1px solid #fca5a5;
            color: #dc2626; padding: 0.8rem 1rem;
            border-radius: 6px; margin-bottom: 1rem;
        }

        .card {
            background: white; border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8fafc; padding: 0.9rem 1rem;
            text-align: left; font-size: 0.85rem;
            color: #64748b; border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 0.9rem 1rem; border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem; color: #334155;
        }
        tr:hover { background: #f8fafc; }
        tr:last-child td { border-bottom: none; }

        .badge {
            padding: 0.25rem 0.7rem; border-radius: 20px;
            font-size: 0.78rem; font-weight: bold;
        }
        .badge-active   { background: #dcfce7; color: #16a34a; }
        .badge-inactive { background: #fee2e2; color: #dc2626; }
        .badge-draft    { background: #fef9c3; color: #ca8a04; }

        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }

        .empty-state {
            text-align: center; padding: 3rem;
            color: #94a3b8;
        }
        .empty-state h3 { font-size: 1.1rem; margin-bottom: 0.5rem; }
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
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font-size:0.9rem;">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="page-header">
        <h1>📋 My Courses</h1>
        <a href="{{ route('teacher.courses.create') }}" class="btn btn-primary">
            + Create New Course
        </a>
    </div>

    <div class="card">
        @if($courses->isEmpty())
            <div class="empty-state">
                <h3>No courses yet</h3>
                <p>Click "Create New Course" to get started.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Title</th>
                        <th>Duration</th>
                        <th>Limit</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $index => $course)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $course->title }}</strong></td>
                        <td>{{ $course->duration ?? '—' }}</td>
                        <td>{{ $course->course_limit ?? 'Unlimited' }}</td>
                        <td>
                            {{ $course->enrollment_deadline
                                ? \Carbon\Carbon::parse($course->enrollment_deadline)->format('d M Y')
                                : '—' }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $course->status ?? 'draft' }}">
                                {{ ucfirst($course->status ?? 'draft') }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('teacher.courses.enrollments', $course->_id) }}"
                                   class="btn btn-info" style="font-size:0.8rem;padding:0.3rem 0.7rem;">
                                    Enrollments
                                </a>
                                <a href="{{ route('teacher.materials.index', $course->_id) }}"
                                   class="btn btn-success" style="font-size:0.8rem;padding:0.3rem 0.7rem;">
                                    Materials
                                </a>
                                <a href="{{ route('teacher.courses.edit', $course->_id) }}"
                                   class="btn btn-warning" style="font-size:0.8rem;padding:0.3rem 0.7rem;">
                                    Edit
                                </a>
                                <form method="POST"
                                      action="{{ route('teacher.courses.destroy', $course->_id) }}"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger"
                                            style="font-size:0.8rem;padding:0.3rem 0.7rem;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
</body>
</html>