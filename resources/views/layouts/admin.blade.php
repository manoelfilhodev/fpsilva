<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | FP Silva</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <h1>FP Silva Admin</h1>
            <nav>
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.company.edit') }}">Dados da empresa</a>
                <a href="{{ route('admin.pages.index') }}">Textos das páginas</a>
                <a href="{{ route('admin.services.index') }}">Serviços</a>
                <a href="{{ route('admin.gallery.index') }}">Galeria</a>
                <a href="{{ route('admin.banners.index') }}">Banners</a>
                <a href="{{ route('admin.budget-requests.index') }}">Orçamentos</a>
                <a href="{{ route('home') }}" target="_blank">Ver site</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Sair</button></form>
            </nav>
        </aside>
        <main class="admin-main">
            <div class="topbar"><div><h2>@yield('title', 'Admin')</h2></div><div>{{ auth()->user()->name }}</div></div>
            @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
            @yield('content')
        </main>
    </div>
</body>
</html>
