<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Materials</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        h1 { color: #1e293b; }
        .upload-box { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .upload-box h3 { margin-bottom: 1rem; color: #1e293b; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; color: #475569; font-size: 0.9rem; }
        input[type=text], input[type=file] { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; }
        .btn-blue { background: #3b82f6; color: white; }
        .btn-red { background: #dc2626; color: white; }
        .btn-gray { background: #e2e8f0; color: #333; }
        table { width: 100%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse; }
        th, td { padding: 0.9rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        .badge { background: #eff6ff; color: #1d4ed8; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-family: monospace; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #16a34a; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <span>📚 Teacher Portal</span>
    <a href="{{ route('teacher.dashboard') }}">← Back to Dashboard</a>
</nav>
<div class="container">
    <div class="header">
        <h1>📁 {{ $course->title }} — Materials</h1>
    </div>

    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif

    <!-- Upload Form -->
    <div class="upload-box">
        <h3>Upload New Material</h3>
        @if($errors->any())
            <div class="alert-error">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
        @endif
        <form method="POST" action="{{ route('teacher.materials.store', $course->_id) }}" enctype="multipart/form-data">
            @csrf
            <label>Material Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Week 1 Lecture Notes" required>

            <label>File (PDF, DOC, PPT, Image, etc. — max 10MB)</label>
            <input type="file" name="file" required>

            <button type="submit" class="btn btn-blue">Upload Material</button>
        </form>
    </div>

    <!-- Materials List -->
    <table>
        <thead>
            <tr><th>#</th><th>Title</th><th>File</th><th>Type</th><th>Uploaded</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($materials as $i => $material)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $material->title }}</td>
                <td>
                    <a href="{{ Storage::url($material->file_path) }}" target="_blank" style="color:#3b82f6;">
                        {{ $material->file_name }}
                    </a>
                </td>
                <td><span class="badge">{{ strtoupper($material->file_type) }}</span></td>
                <td style="color:#94a3b8;font-size:0.8rem;">{{ $material->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('teacher.materials.edit', [$course->_id, $material->_id]) }}" class="btn btn-gray" style="padding:0.3rem 0.7rem;">Edit</a>
                    <form method="POST" action="{{ route('teacher.materials.destroy', [$course->_id, $material->_id]) }}" style="display:inline;" onsubmit="return confirm('Delete this material?')">
                        @csrf
                        <button type="submit" class="btn btn-red" style="padding:0.3rem 0.7rem;">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:2rem;">No materials uploaded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>