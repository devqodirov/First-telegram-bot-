<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff; border-radius: 16px;
            padding: 40px; width: 380px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-card h3 { font-weight: bold; color: #1a1a2e; }
        .btn-login { background: linear-gradient(135deg, #4f8ef7, #1a1a2e); color: #fff; border: none; }
        .btn-login:hover { opacity: 0.9; color: #fff; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div style="font-size:48px;">🏫</div>
        <h3>Education center Admin</h3>
        <p class="text-muted">Tizimga kiring</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" placeholder="admin@gmail.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Parol</label>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-login w-100 btn-lg">Kirish</button>
    </form>
</div>
</body>
</html>
