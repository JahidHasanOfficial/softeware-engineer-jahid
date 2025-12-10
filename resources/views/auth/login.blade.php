<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 400px; }
        h1 { margin-bottom: 16px; font-size: 22px; text-align: center; }
        label { display: block; margin-top: 12px; font-weight: 600; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; margin-top: 6px; }
        .actions { margin-top: 16px; display: flex; align-items: center; justify-content: space-between; }
        button { background: #2563eb; color: white; padding: 10px 14px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .error { color: #b91c1c; margin-top: 6px; font-size: 13px; }
        .remember { display: flex; align-items: center; gap: 6px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Login</h1>
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label class="remember">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
            </label>

            <div class="actions">
                <span></span>
                <button type="submit">Login</button>
            </div>
        </form>
    </div>
</body>
</html>

