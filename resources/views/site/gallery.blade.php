@extends('layouts.site')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Galeria</span><h1>{{ $intro?->title ?? 'Portfólio FP Silva' }}</h1><p>{{ $intro?->subtitle ?? 'Imagens de serviços e estruturas elétricas preservadas do acervo atual.' }}</p></div></section>
@if($intro?->body)
<section class="section section-alt">
    <div class="container content-block"><p>{{ $intro->body }}</p></div>
</section>
@endif
<section class="section">
    <div class="container grid grid-4">
        @foreach($galleryImages as $image)
            <article class="card"><img class="gallery-image" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}"><div class="card-body"><h3>{{ $image->title }}</h3><p>{{ $image->description }}</p></div></article>
        @endforeach
    </div>
</section>
@endsection
