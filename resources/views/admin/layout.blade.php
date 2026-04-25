<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Education center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            width: 250px; min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e, #16213e);
            position: fixed; top: 0; left: 0; padding-top: 20px;
        }
        .sidebar .logo {
            color: #fff; font-size: 20px; font-weight: bold;
            padding: 15px 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .sidebar a {
            display: block; color: rgba(255,255,255,0.7);
            padding: 12px 20px; text-decoration: none;
            transition: all 0.2s; border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: #fff; border-left-color: #4f8ef7;
        }
        .sidebar a i { width: 20px; margin-right: 8px; }
        .main { margin-left: 250px; padding: 25px; }
        .topbar {
            background: #fff; padding: 15px 25px;
            border-radius: 10px; margin-bottom: 25px;
            display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
        .stat-card { border-radius: 12px; padding: 20px; color: #fff; }
        .badge-new { background: #ff4757; }
        .badge-contacted { background: #ffa502; }
        .badge-enrolled { background: #2ed573; }
        .badge-rejected { background: #747d8c; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🏫 Education center</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Foydalanuvchilar
    </a>
    <a href="{{ route('admin.messages') }}" class="{{ request()->routeIs('admin.messages') ? 'active' : '' }}">
        <i class="fas fa-comment-dots"></i> Xabarlar
    </a>
    <a href="{{ route('admin.courses') }}" class="{{ request()->routeIs('admin.courses') ? 'active' : '' }}">
        <i class="fas fa-book"></i> Kurslar
    </a>
    <a href="{{ route('admin.schedules') }}" class="{{ request()->routeIs('admin.schedules') ? 'active' :'' }}">
        <i class="fas fa-calendar"></i> Jadval
    </a>
    <a href="{{ route('admin.registrations') }}" class="{{ request()->routeIs('admin.registrations') ? 'active' : '' }}">
        <i class="fas fa-clipboard-list"></i> Arizalar
    </a>
    <hr style="border-color: rgba(255,255,255,0.1); margin: 10px 20px;">
    <a href="{{ route('admin.logout') }}">
        <i class="fas fa-sign-out-alt"></i> Chiqish
    </a>
</div>

<div class="main">
    <div class="topbar">
        <h5 class="mb-0 fw-bold">@yield('title')</h5>
        <span class="text-muted"><i class="fas fa-user-circle me-1"></i> {{ session('admin_name') }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="fas fa-times-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
