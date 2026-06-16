<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] ?? 'FP Silva Instalações Elétricas' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Instalações elétricas em Resende - RJ.' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'FP Silva Instalações Elétricas' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Instalações elétricas em Resende - RJ.' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('storage/site/logo-fp-silva.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'FP Silva Instalações Elétricas' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'Instalações elétricas em Resende - RJ.' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? asset('storage/site/logo-fp-silva.png') }}">
    @if($company?->favicon_path)
        <link rel="icon" href="{{ asset('storage/'.$company->favicon_path) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ route('home') }}" aria-label="FP Silva Instalações Elétricas">
                <img src="{{ $company?->logo_path ? asset('storage/'.$company->logo_path) : asset('favicon.ico') }}" alt="FP Silva Instalações Elétricas">
            </a>
            <nav class="nav-links" aria-label="Menu principal">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('budget') }}" @if(request()->routeIs('budget')) aria-current="page" @endif>Orçamento</a>
                <a href="{{ route('home') }}#clientes">Nossos Clientes</a>
                <a href="{{ route('gallery') }}" @if(request()->routeIs('gallery')) aria-current="page" @endif>Galeria</a>
                <a href="{{ route('services') }}" @if(request()->routeIs('services')) aria-current="page" @endif>Serviços</a>
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>A Empresa</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contato</a>
            </nav>
            <div class="social-links" aria-label="Redes sociais">
                <a href="{{ $company?->facebook_url ?: '#' }}" @if($company?->facebook_url) target="_blank" rel="noopener" @endif aria-label="Facebook">f</a>
                <a href="{{ $company?->instagram_url ?: '#' }}" @if($company?->instagram_url) target="_blank" rel="noopener" @endif aria-label="Instagram">◎</a>
                <a href="#" aria-label="LinkedIn">in</a>
                @if($company?->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $company->whatsapp) }}" target="_blank" rel="noopener" aria-label="WhatsApp">☏</a>
                @endif
                <span aria-label="Português">BR</span>
            </div>
            <button class="menu-toggle" type="button" data-menu-toggle aria-label="Abrir menu" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </header>

    <main>
        @if(session('success'))<div class="container flash-wrap"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
        @if(session('error'))<div class="container flash-wrap"><div class="alert alert-error">{{ session('error') }}</div></div>@endif
        @if($errors->any())
            <div class="container flash-wrap">
                <div class="alert alert-error">
                    <strong>Confira os campos do formulário.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                @if($company?->logo_path)
                    <img class="footer-logo" src="{{ asset('storage/'.$company->logo_path) }}" alt="FP Silva Instalações Elétricas">
                @endif
                <h2>{{ $company?->company_name ?? 'FP Silva Instalações Elétricas' }}</h2>
                <p>Instalações, manutenção, projetos e infraestrutura elétrica com segurança e responsabilidade técnica.</p>
            </div>
            <div>
                <h3>Menu</h3>
                <div class="footer-links">
                    <a href="{{ route('about') }}">Sobre</a>
                    <a href="{{ route('services') }}">Serviços</a>
                    <a href="{{ route('gallery') }}">Galeria</a>
                    <a href="{{ route('budget') }}">Orçamento</a>
                </div>
            </div>
            <div>
                <h3>Contato</h3>
                <p>{{ $company?->phone_primary }}<br>{{ $company?->phone_secondary }}<br>{{ $company?->email }}</p>
                <p>{{ $company?->address }}</p>
            </div>
        </div>
        <div class="container footer-bottom">© {{ date('Y') }} {{ $company?->company_name ?? 'FP Silva Instalações Elétricas' }}. Créditos: Systex.</div>
    </footer>

    @if($company?->whatsapp)
        <a class="whatsapp-float" href="https://wa.me/{{ preg_replace('/\D+/', '', $company->whatsapp) }}" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">WA</a>
    @endif
    <script src="{{ asset('assets/js/site.js') }}"></script>
</body>
</html>
