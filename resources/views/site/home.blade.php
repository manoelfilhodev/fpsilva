@extends('layouts.site')

@section('content')
@php
    $banner = $banners->first();
    $heroImage = $banner?->image_path ? asset('storage/'.$banner->image_path) : null;
@endphp
<section class="hero" @if($heroImage) style="--hero-image:url('{{ $heroImage }}')" @endif>
    <div class="container hero-inner">
        <span class="eyebrow">{{ $company?->city }} - {{ $company?->state }}</span>
        <h1>{{ $banner?->title ?? $homeHero?->title }}</h1>
        <p>{{ $banner?->subtitle ?? $homeHero?->body }}</p>
        <div class="actions">
            <a class="button button-primary" href="{{ $banner?->button_url ?: route('budget') }}">{{ $banner?->button_text ?: 'Solicitar orçamento' }}</a>
            <a class="button button-outline" href="{{ route('services') }}">Ver serviços</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="content-block">
            <span class="eyebrow">Sobre</span>
            <h2>{{ $about?->title }}</h2>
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
            <p>Atuação residencial, comercial e industrial com foco em segurança, eficiência e acabamento técnico.</p>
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
            <div><span class="eyebrow">Veja nossa galeria</span><h2>Serviços realizados</h2></div>
            <a class="button button-outline" href="{{ route('gallery') }}">Ver galeria</a>
        </div>
        <div class="grid grid-4">
            @foreach($galleryImages as $image)
                <img class="gallery-image" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}">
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

<section class="section section-deep">
    <div class="container cta">
        <h2>Precisa de uma solução elétrica para seu imóvel ou empresa?</h2>
        <p>Envie sua solicitação e a FP Silva retorna com orientação técnica para o seu projeto.</p>
        <div class="actions"><a class="button button-primary" href="{{ route('budget') }}">Pedir orçamento</a><a class="button button-outline" href="{{ route('contact') }}">Falar com a equipe</a></div>
    </div>
</section>
@endsection
