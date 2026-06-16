@extends('layouts.site')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Sobre</span><h1>{{ $about?->title }}</h1><p>{{ $about?->subtitle }}</p></div></section>
<section class="section">
    <div class="container split">
        <div class="content-block"><h2>{{ $company?->company_name }}</h2><p>{{ $about?->body }}</p><p>Trabalhamos com baixa, média e alta tensão nos campos residencial, predial e industrial, além de projetos de diferentes áreas do setor elétrico.</p></div>
        @if($about?->image_path)<div class="media-frame"><img src="{{ asset('storage/'.$about->image_path) }}" alt="{{ $about->title }}"></div>@endif
    </div>
</section>
@endsection
