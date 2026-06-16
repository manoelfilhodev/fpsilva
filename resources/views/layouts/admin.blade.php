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
            <div class="sidebar-brand">
                <span>FP</span>
                <div>
                    <h1>FP Silva Admin</h1>
                    <small>Painel administrativo</small>
                </div>
            </div>
            <nav>
                <a @class(['active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a @class(['active' => request()->routeIs('admin.company.*')]) href="{{ route('admin.company.edit') }}">Dados da empresa</a>
                <a @class(['active' => request()->routeIs('admin.pages.*')]) href="{{ route('admin.pages.index') }}">Textos das páginas</a>
                <a @class(['active' => request()->routeIs('admin.services.*')]) href="{{ route('admin.services.index') }}">Serviços</a>
                <a @class(['active' => request()->routeIs('admin.gallery.*')]) href="{{ route('admin.gallery.index') }}">Galeria</a>
                <a @class(['active' => request()->routeIs('admin.banners.*')]) href="{{ route('admin.banners.index') }}">Banners</a>
                <a @class(['active' => request()->routeIs('admin.budget-requests.*')]) href="{{ route('admin.budget-requests.index') }}">Orçamentos</a>
                <a href="{{ route('home') }}" target="_blank">Ver site</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Sair</button></form>
            </nav>
        </aside>
        <main class="admin-main">
            <div class="topbar">
                <div>
                    <span class="page-kicker">FP Silva Instalações Elétricas</span>
                    <h2>@yield('title', 'Admin')</h2>
                </div>
                <div class="user-pill">{{ auth()->user()->name }}</div>
            </div>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Revise os campos destacados.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
