<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RentalHp - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root{ --bg:linear-gradient(135deg,#f7f9fc,#eef6ff); --card:#ffffff; --muted:#64748b; --accent:#3b82f6; --success:#56C568; --glass:rgba(255,255,255,0.6); }
        html,body{ height:100%; font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; background:var(--bg); color:#0f172a; }
        .site-header{ display:flex; align-items:center; justify-content:space-between; padding:0.75rem 1.25rem; max-width:1100px; margin:0 auto; }
        .site-header .logo{ font-weight:700; font-family:Poppins, Inter; color:var(--accent); text-decoration:none; font-size:1.05rem; }
        .site-footer{ margin-top:3rem; padding:1.25rem; text-align:center; color:#475569; font-size:0.95rem; }
        .container{ padding:0 1rem; }
        /* subtle page ornaments */
        .page-decor{ position:fixed; inset:auto 0 0 -40vw; width:60vw; height:60vh; pointer-events:none; z-index:0; opacity:0.08; background:radial-gradient(circle at 20% 20%, rgba(59,130,246,0.22), transparent 12%), radial-gradient(circle at 80% 80%, rgba(88,199,104,0.12), transparent 12%); transform:rotate(8deg);} 
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header container">
        <a href="{{ route('admin.dashboard') }}" class="logo">RentalHp - Admin</a>
    </header>

    <div class="page-decor" aria-hidden="true"></div>

    @yield('content')

    <footer class="site-footer">
        <div class="container">© {{ date('Y') }} RentalHp — Sewa HP mudah dan terpercaya.</div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
