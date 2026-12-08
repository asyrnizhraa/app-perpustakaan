<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Perpustakaan Kampus')</title>
    <style>
        body { font-family: sans-serif; margin: 0; }
        nav { background: #1e293b; padding: 12px 24px; }
        nav a { color: #cbd5e1; text-decoration: none; margin-right: 16px; }
        nav a.active { color: #fff; font-weight: bold; }
        main { padding: 24px 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f3f4f6; }
        .btn { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        form.inline { display: inline; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        footer { text-align: center; padding: 16px; color: #64748b; font-size: 14px; margin-top: 40px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-dipinjam { background: #fef3c7; color: #92400e; }
        .badge-dikembalikan { background: #dcfce7; color: #166534; }
        .badge-terlambat { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Sistem Perpustakaan Digital Kampus
    </footer>
</body>
</html>