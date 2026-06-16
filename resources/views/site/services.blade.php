@extends('layouts.site')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Serviços</span><h1>{{ $intro?->title ?? 'Instalações, manutenção e projetos elétricos' }}</h1><p>{{ $intro?->subtitle ?? 'Serviços para residências, comércios e indústrias em Resende e região.' }}</p></div></section>
@if($intro?->body)
<section class="section">
    <div class="container content-block"><p>{{ $intro->body }}</p></div>
</section>
@endif
<section class="section section-alt">
    <div class="container grid grid-3">
        @foreach($services as $service)
            <article class="card service-card">
                @if($service->image_path)<img class="service-image" src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->title }}">@endif
                <div class="card-body"><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p></div>
            </article>
        @endforeach
    </div>
</section>
@endsection
