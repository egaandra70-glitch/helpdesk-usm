<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Helpdesk TI Kampus - USM')</title>
    <style>
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        header {
            background-color: #1b365d;
            color: #ffffff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        header a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            margin-left: 1.1rem;
        }
        header a:hover {
            text-decoration: underline;
        }
        .brand {
            font-size: 1.15rem;
            font-weight: 700;
            margin-left: 0 !important;
        }
        .nav-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.35rem;
        }
        .user-pill {
            background: rgba(255,255,255,0.16);
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.85rem;
            margin-left: 1rem;
        }
        .btn-logout {
            background: #ef4444;
            color: #ffffff;
            border: none;
            padding: 0.32rem 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 0.5rem;
        }
        .btn-logout:hover { background: #dc2626; }
        main {
            max-width: 1020px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            margin-bottom: 1.25rem;
        }
        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 0.85rem 1.1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
            font-weight: 500;
        }
        .alert-danger {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 0.85rem 1.1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #334155;
        }
        tr:hover td {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-medium { background: #fef3c7; color: #92400e; }
        .badge-low { background: #dcfce7; color: #166534; }
        .badge-open { background: #dbeafe; color: #1e40af; }
        .badge-in_progress { background: #fef3c7; color: #b45309; }
        .badge-closed { background: #e2e8f0; color: #334155; }
        .btn {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.88rem;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            cursor: pointer;
            font-family: inherit;
        }
        .btn:hover { background: #f1f5f9; }
        .btn-primary {
            background: #1b365d;
            color: #ffffff;
            border-color: #1b365d;
        }
        .btn-primary:hover { background: #142847; }
        .btn-warning {
            background: #f59e0b;
            color: #ffffff;
            border-color: #d97706;
        }
        .btn-warning:hover { background: #d97706; }
        .btn-danger {
            background: #dc2626;
            color: #ffffff;
            border-color: #b91c1c;
        }
        .btn-danger:hover { background: #b91c1c; }
        .action-group {
            display: flex;
            gap: 0.35rem;
            align-items: center;
            flex-wrap: wrap;
        }
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            align-items: center;
        }
        .filter-bar input, .filter-bar select {
            padding: 0.45rem 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #334155;
        }
        .form-control {
            width: 100%;
            box-sizing: border-box;
            padding: 0.55rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .form-control.is-invalid {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
        .error-text {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        .pagination-wrap {
            margin-top: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .pagination-wrap nav svg {
            width: 18px;
            height: 18px;
            vertical-align: middle;
        }
        footer {
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            padding: 1.5rem;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('tickets.index') }}" class="brand">Helpdesk TI Kampus — FTIK USM</a>
        <nav class="nav-right">
            <a href="{{ route('tickets.index') }}">Daftar Tiket</a>
            @auth
                <a href="{{ route('tickets.create') }}">+ Buat Tiket</a>
                <a href="{{ route('tickets.profil') }}">Profil</a>
                <span class="user-pill">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0; display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        Sistem Informasi Helpdesk TI Kampus &copy; {{ date('Y') }} Universitas Semarang
    </footer>
</body>
</html>
