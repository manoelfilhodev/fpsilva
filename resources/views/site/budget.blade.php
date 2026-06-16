@extends('layouts.site')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Orçamento</span><h1>{{ $intro?->title ?? 'Solicite uma avaliação da FP Silva' }}</h1><p>{{ $intro?->subtitle ?? 'Preencha o formulário para registrar sua solicitação no painel administrativo.' }}</p></div></section>
<section class="section section-alt">
    <div class="container split">
        <div class="content-block"><h2>Conte sobre sua necessidade</h2><p>{{ $intro?->body ?? 'Após o envio, sua solicitação ficará disponível para a equipe no painel. Você também pode continuar a conversa pelo WhatsApp.' }}</p></div>
        <form class="form-card" method="post" action="{{ route('budget.store') }}">
            @csrf
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
                @if($company?->whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $company->whatsapp) }}" target="_blank" rel="noopener">Continuar pelo WhatsApp</a>@endif
            @endif
            <div class="form-grid">
                <label>Nome<input name="name" value="{{ old('name') }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</label>
                <label>Telefone/WhatsApp<input name="phone" value="{{ old('phone') }}" required>@error('phone')<span class="error">{{ $message }}</span>@enderror</label>
                <label>E-mail<input type="email" name="email" value="{{ old('email') }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
                <label>Cidade<input name="city" value="{{ old('city') }}">@error('city')<span class="error">{{ $message }}</span>@enderror</label>
                <label class="field-full">Tipo de serviço<select name="service_type"><option value="">Selecione</option>@foreach($services as $service)<option @selected(old('service_type') === $service->title)>{{ $service->title }}</option>@endforeach</select></label>
                <label class="field-full">Mensagem<textarea name="message">{{ old('message') }}</textarea>@error('message')<span class="error">{{ $message }}</span>@enderror</label>
            </div>
            <div class="actions"><button class="button button-primary" type="submit">Enviar solicitação</button></div>
        </form>
    </div>
</section>
@endsection
