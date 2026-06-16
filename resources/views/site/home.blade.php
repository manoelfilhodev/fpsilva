@extends('layouts.site')

@section('content')
@php
    $banner = $banners->first();
    $heroSlides = $banners->isNotEmpty() ? $banners->take(1) : collect([$banner]);
    $clientColumns = [
        ['TECNOVAL LAMINADOS', 'CONSTRUTORA PLENAPLAN', 'ALERCE CONSTRUÇÕES', 'MSE ENGENHARIA', 'NELBEM EMPREENDIMENTOS', 'HABITAT ARQUITETURA', 'RCR AMBIENTAL', 'MESSIAS CONSTRUTORA', 'LECY TAVARES CONSTRUTORA', 'SANKYU LOGISTICS'],
        ['TACHI-S BRASIL', 'GROUPE SEB', 'CARDÃO COMÉRCIO', 'BIMBO', 'IDÉIA ENGENHARIA', 'LOJAS HAVAN', 'INOVA EMPREENDIMENTO', 'MAGAZINE LUIZA', 'CASA DE CHOCOLATE', 'LOJAS ED+'],
        ['BRASEIRO GAÚCHO', 'LOJAS IN CIRCUITO', 'LATICÍNIO PEDRA SELADA', 'TNC CONSTRUTORA', 'FM LOGÍSTICS', 'REAL SEG FIRE', 'CASA DO PAPAI NOEL', 'AGULHASNEC EMPREENDIMENTO'],
    ];
    $clientLogos = ['client-01.png', 'client-02.png', 'client-03.png', 'client-04.jpg', 'client-05.png', 'client-06.png'];
@endphp
<section class="hero hero-slider" data-hero-slider>
    @foreach($heroSlides as $slide)
        @php $heroImage = $slide?->image_path ? asset('storage/'.$slide->image_path) : null; @endphp
        <article class="hero-slide @if($loop->first) active @endif" @if($heroImage) style="--hero-image:url('{{ $heroImage }}')" @endif>
            <div class="container hero-inner">
                <span class="eyebrow">FP Silva Instalações Elétricas</span>
                <h1>{{ $slide?->title ?? $homeHero?->title }}</h1>
                <p>{{ $slide?->subtitle ?? $homeHero?->body }}</p>
                <div class="actions">
                    <a class="button button-primary" href="{{ $slide?->button_url ?: route('budget') }}">{{ $slide?->button_text ?: 'Solicitar orçamento' }}</a>
                    <a class="button button-outline" href="{{ route('services') }}">Conheça nossos serviços</a>
                </div>
                <a class="scroll-cue" href="#sobre-home" aria-label="Ir para o conteúdo">⌄⌄</a>
            </div>
        </article>
    @endforeach
    @if($heroSlides->count() > 1)
        <button class="hero-arrow hero-arrow-prev" type="button" data-hero-prev aria-label="Slide anterior">‹</button>
        <button class="hero-arrow hero-arrow-next" type="button" data-hero-next aria-label="Próximo slide">›</button>
    @endif
    @if($heroSlides->count() > 1)
        <div class="hero-dots" aria-label="Slides da página inicial">
            @foreach($heroSlides as $slide)
                <button type="button" @class(['active' => $loop->first]) data-hero-dot="{{ $loop->index }}" aria-label="Mostrar slide {{ $loop->iteration }}"></button>
            @endforeach
        </div>
    @endif
</section>

<section class="section" id="sobre-home">
    <div class="container split">
        <div class="content-block">
            <span class="eyebrow">A empresa</span>
            <h2>Somos a FP Silva.</h2>
            <p>{{ $about?->body }}</p>
            <div class="actions"><a class="button button-secondary" href="{{ route('about') }}">Conhecer a empresa</a></div>
        </div>
        @if($about?->image_path)
            <div class="media-frame"><img src="{{ asset('storage/'.$about->image_path) }}" alt="{{ $about->title }}"></div>
        @endif
    </div>
</section>

<section class="section section-services">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Conheça nossos serviços</span><h2>Ótima qualidade em cada serviço</h2></div>
            <p>Utilizamos nossa rede de profissionais, experiência, especialização e conhecimento acumulado para gerar valor para nossos clientes.</p>
        </div>
        <div class="grid grid-3">
            @foreach($services as $service)
                <article class="card service-card">
                    @if($service->image_path)<img class="service-image" src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->title }}">@endif
                    <div class="card-body"><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-gallery">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Veja nossa galeria</span><h2>Registros do nosso trabalho</h2></div>
            <a class="button button-outline" href="{{ route('gallery') }}">Ver galeria</a>
        </div>
        <div class="grid grid-4">
            @foreach($galleryImages as $image)
                <img class="gallery-image" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}">
            @endforeach
        </div>
    </div>
</section>

<section class="section parallax-strip" style="--strip-image:url('{{ asset('storage/site/banner-instalacoes.jpg') }}')">
    <div class="container">
        <h2>Projetos, instalações e manutenção elétrica com segurança.</h2>
    </div>
</section>

<section class="section clients-section" id="clientes">
    <div class="container">
        <div class="section-title-center">
            <span class="eyebrow">Nossos clientes</span>
            <h2>Quem confia em nosso trabalho</h2>
        </div>
        <div class="client-columns">
            @foreach($clientColumns as $column)
                <ul>
                    @foreach($column as $client)
                        <li>{{ $client }}</li>
                    @endforeach
                </ul>
            @endforeach
        </div>
        <div class="client-logo-grid">
            @foreach($clientLogos as $logo)
                <div class="client-logo"><img src="{{ asset('storage/site/'.$logo) }}" alt="Cliente FP Silva"></div>
            @endforeach
        </div>
    </div>
</section>

@if($company?->google_maps_embed)
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div><span class="eyebrow">Onde estamos</span><h2>Atendimento em Resende - RJ</h2></div>
            <p>{{ $company?->address }}</p>
        </div>
        <div class="map"><iframe loading="lazy" allowfullscreen src="{{ $company->google_maps_embed }}"></iframe></div>
    </div>
</section>
@endif

<section class="section contact-home" id="contato-home">
    <div class="container contact-home-grid">
        <div>
            <span class="eyebrow">Contato</span>
            <h2>Fale com a FP Silva</h2>
            <div class="contact-list">
                <p><strong>Email</strong><br>{{ $company?->email }}</p>
                <p><strong>Telefones</strong><br>{{ $company?->phone_primary }}<br>{{ $company?->phone_secondary }}</p>
                <p><strong>Horário de funcionamento</strong><br>Segunda à Sexta de 08h00 às 17h30.</p>
                <p><strong>Endereço</strong><br>{{ $company?->address }}</p>
            </div>
        </div>
        <div class="cta">
            <h2>Precisa de uma solução elétrica?</h2>
            <p>Envie sua solicitação e a FP Silva retorna com orientação técnica para o seu projeto.</p>
            <div class="actions"><a class="button button-primary" href="{{ route('budget') }}">Pedir orçamento</a><a class="button button-outline" href="{{ route('contact') }}">Falar com a equipe</a></div>
        </div>
    </div>
</section>
@endsection
