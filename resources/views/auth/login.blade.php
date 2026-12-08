<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Canda Tawa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-box {
            background: #fff;
            padding: 32px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 390px;
        }
        .logo-wrap {
            text-align: center;
            margin-bottom: 16px;
        }
        .logo-wrap img {
            max-width: 190px;
            border-radius: 10px;
            border: 1px solid #e6dccb;
            background: #f4eee4;
        }
        .login-box h1 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 18px;
            text-align: center;
        }
        label {
            display: block;
            margin-top: 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        .checkbox-row { display: flex; align-items: center; gap: 8px; margin-top: 14px; }
        .checkbox-row input { width: auto; margin-top: 0; }
        .checkbox-row label { display: inline; margin-top: 0; font-weight: 400; font-size: 13.5px; color: #475569; }
        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 11px;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn:hover { background: #1e293b; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo-wrap">
            <img src="{{ asset('images/logo.png') }}" alt="Perpustakaan Canda Tawa">
        </div>

        <h1>Login Petugas &amp; Admin</h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label for="email">Email</label>
<input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="admin@puscata.ac.id" autofocus>            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p style="text-align: center; margin: 18px 0 0; padding-top: 14px; border-top: 1px solid #e2e8f0; font-size: 13.5px; color: #64748b;">
            Pengunjung perpustakaan? <a href="{{ route('katalog.index') }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">Lihat Denah &amp; Cari Buku &rarr;</a>
        </p>
    </div>
</body>
</html>