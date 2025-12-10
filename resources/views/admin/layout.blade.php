<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #0f172a;
            --panel: #0b1220;
            --muted: #94a3b8;
            --accent: #2563eb;
            --accent-2: #22c55e;
            --text: #e2e8f0;
            --card: #111827;
            --border: rgba(255,255,255,0.06);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 20% 20%, rgba(37,99,235,0.08), transparent 20%),
                        radial-gradient(circle at 80% 0%, rgba(34,197,94,0.08), transparent 18%),
                        var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }
        a { color: inherit; text-decoration: none; }
        .sidebar {
            width: 240px;
            background: var(--panel);
            border-right: 1px solid var(--border);
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .brand {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand .dot {
            width: 10px; height: 10px; border-radius: 50%; background: var(--accent);
            box-shadow: 0 0 12px rgba(37,99,235,0.8);
        }
        .nav { display: grid; gap: 8px; }
        .nav a {
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            font-weight: 500;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .nav a:hover { background: rgba(255,255,255,0.04); color: #fff; border-color: var(--border); }
        .nav a.active { background: rgba(37,99,235,0.12); color: #fff; border-color: rgba(37,99,235,0.3); }
        .main {
            flex: 1;
            padding: 28px;
            display: grid;
            gap: 20px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .search {
            flex: 1;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 12px;
            color: #fff;
        }
        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 12px;
        }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #3b82f6);
            display: grid; place-items: center;
            font-weight: 700; color: #fff;
        }
        .badge { color: var(--muted); font-size: 13px; }
        .logout {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .muted { color: var(--muted); }
        .btn {
            display:inline-flex;align-items:center;gap:8px;
            padding:10px 14px;border-radius:10px;border:1px solid var(--border);
            background:var(--accent);color:white;font-weight:600;cursor:pointer;
        }
        .btn.secondary{background:transparent;color:var(--text);}
        @media (max-width: 960px) {
            body { flex-direction: column; }
            .sidebar { position: static; height: auto; width: 100%; flex-direction: row; flex-wrap: wrap; }
            .main { padding: 16px; }
            .topbar { flex-direction: column; align-items: flex-start; }
            .user { width: 100%; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <span class="dot"></span>
            Portfolio Admin
        </div>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">Projects</a>
            <a href="#">Posts</a>
            <a href="#">Clients</a>
            <a href="#">Services</a>
            <a href="#">Settings</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <input class="search" type="text" placeholder="Search...">
            <div class="user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                <div>
                    <div>{{ auth()->user()->name ?? 'User' }}</div>
                    <div class="badge">{{ auth()->user()->email ?? '' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">Logout</button>
                </form>
            </div>
        </div>

        @yield('content')
    </main>
</body>
</html>

