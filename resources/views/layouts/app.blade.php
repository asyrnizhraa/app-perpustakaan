<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Canda Tawa')</title>    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --gold: #d97706;
            --bg: #f1f5f9;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        nav {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 14px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
            position: sticky;
            top: 0;
            z-index: 50;
            flex-wrap: wrap;
            gap: 12px;
        }
        nav .brand {
            color: #fff;
            font-weight: 700;
            font-size: 17px;
            letter-spacing: -0.2px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        nav a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        nav a:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
        nav a.active {
            color: #fff;
            background: rgba(37, 99, 235, 0.35);
            border-bottom: 2px solid #60a5fa;
            font-weight: 600;
        }
        nav .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2e8f0;
            font-size: 13.5px;
        }
        nav .btn-logout {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(203, 213, 225, 0.4);
            color: #f8fafc;
            padding: 5px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }
        nav .btn-logout:hover { background: #dc2626; border-color: #dc2626; color: #fff; }
        main {
            flex: 1;
            width: 100%;
            max-width: 1180px;
            margin: 28px auto;
            padding: 28px 32px;
            background: var(--surface);
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        h1 { font-size: 24px; font-weight: 700; color: var(--primary); margin-top: 0; margin-bottom: 12px; }
        h2 { font-size: 18px; font-weight: 600; color: var(--primary); }
        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-top: 18px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            font-size: 14px;
        }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border); }
        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.4px;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], select, textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s, transform 0.1s;
        }
        .btn:hover { background: var(--accent-hover); }
        form.inline { display: inline; }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 500;
        }
        .stats-grid { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 22px; }
        .stat-card {
            flex: 1;
            min-width: 200px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid var(--border);
            border-top: 4px solid var(--accent);
            border-radius: 12px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .stat-card:nth-child(2) { border-top-color: #0d9488; }
        .stat-card:nth-child(3) { border-top-color: var(--gold); }
        .stat-card .value { font-size: 34px; font-weight: 700; color: var(--primary); }
        .stat-card .label { margin-top: 6px; color: var(--muted); font-size: 14px; font-weight: 500; }
        .pagination { margin-top: 20px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
            font-size: 13.5px;
            text-decoration: none;
        }
        .pagination a { color: var(--accent); background: #fff; }
        .pagination a:hover { background: #eff6ff; }
        .pagination .pagination-current { font-weight: 700; background: var(--accent); color: #fff; border-color: var(--accent); }
        .pagination .pagination-disabled { color: #94a3b8; background: #f8fafc; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; display: inline-block; }
        .badge-dipinjam { background: #fef3c7; color: #92400e; }
        .badge-dikembalikan { background: #dcfce7; color: #166534; }
        .badge-terlambat { background: #fee2e2; color: #991b1b; }
        footer { text-align: center; padding: 20px; color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Perpustakaan Canda Tawa. All rights reserved.
    </footer>
</body>
</html>