@extends('layouts.site')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Contato</span><h1>{{ $intro?->title }}</h1><p>{{ $intro?->body }}</p></div></section>
<section class="section">
    <div class="container">
        <div class="grid grid-3">
            <div class="contact-card"><h3>Telefones</h3><p>{{ $company?->phone_primary }}<br>{{ $company?->phone_secondary }}</p></div>
            <div class="contact-card"><h3>E-mail</h3><p>{{ $company?->email }}</p></div>
            <div class="contact-card"><h3>Endereço</h3><p>{{ $company?->address }}</p></div>
        </div>
        <div class="actions"><a class="button button-primary" href="{{ route('budget') }}">Solicitar orçamento</a>@if($company?->whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $company->whatsapp) }}" target="_blank" rel="noopener">WhatsApp</a>@endif</div>
    </div>
</section>
@if($company?->google_maps_embed)
<section class="section section-alt"><div class="container map"><iframe loading="lazy" allowfullscreen src="{{ $company->google_maps_embed }}"></iframe></div></section>
@endif
@endsection
