<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 420px; }
        h2 { text-align: center; margin-bottom: 0.5rem; color: #333; }
        p.subtitle { text-align: center; color: #e67e22; font-size: 0.9rem; margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: bold; color: #555; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; margin-bottom: 1rem; }
        button { width: 100%; padding: 0.8rem; background: #16a34a; color: white; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        .error { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 0.7rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem; }
        .rules { font-size:0.8rem; color:#888; margin-top:-0.5rem; margin-bottom:1rem; }
    </style>
</head>
<body>
<div class="card">
    <h2>🔐 Change Password</h2>
    <p class="subtitle">⚠️ You must change your password before continuing</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <label>New Password</label>
        <input type="password" name="password" placeholder="Enter new password" required>
        <p class="rules">Min 8 characters, 1 uppercase, 1 number</p>

        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm new password" required>

        <button type="submit">Set New Password →</button>
    </form>
</div>
</body>
</html>