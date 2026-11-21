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
        }
        header a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            margin-left: 1.25rem;
        }
        header a:hover {
            text-decoration: underline;
        }
        .brand {
            font-size: 1.15rem;
            font-weight: 700;
            margin-left: 0 !important;
        }
        main {
            max-width: 960px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 0.85rem;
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
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-medium { background: #fef3c7; color: #92400e; }
        .badge-low { background: #dcfce7; color: #166534; }
        .badge-open { background: #dbeafe; color: #1e40af; }
        .btn {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            border-radius: 6px;
            font-size: 0.9rem;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            cursor: pointer;
        }
        .btn-primary {
            background: #1b365d;
            color: #ffffff;
            border-color: #1b365d;
        }
        .btn-primary:hover { background: #142847; }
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
        <nav>
            <a href="{{ route('tickets.index') }}">Daftar Tiket</a>
            <a href="{{ route('tickets.profil') }}">Profil Pelapor</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        Sistem Informasi Helpdesk TI Kampus &copy; {{ date('Y') }} Universitas Semarang
    </footer>
</body>
</html>
