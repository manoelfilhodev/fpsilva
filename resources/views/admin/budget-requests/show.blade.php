@extends('layouts.admin')
@section('title', 'Solicitação de orçamento')
@section('content')
<div class="panel">
    <p><strong>Nome:</strong> {{ $budgetRequest->name }}</p>
    <p><strong>Telefone:</strong> {{ $budgetRequest->phone }}</p>
    <p><strong>E-mail:</strong> {{ $budgetRequest->email }}</p>
    <p><strong>Cidade:</strong> {{ $budgetRequest->city }}</p>
    <p><strong>Serviço:</strong> {{ $budgetRequest->service_type }}</p>
    <p><strong>Mensagem:</strong><br>{{ $budgetRequest->message }}</p>
    <form method="post" action="{{ route('admin.budget-requests.update', $budgetRequest) }}" class="actions">
        @csrf @method('PUT')
        <select name="status">
            @foreach(['new' => 'Novo', 'in_progress' => 'Em atendimento', 'done' => 'Concluído', 'archived' => 'Arquivado'] as $value => $label)
                <option value="{{ $value }}" @selected($budgetRequest->status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="button button-primary" type="submit">Atualizar status</button>
        <a class="button button-outline" href="{{ route('admin.budget-requests.index') }}">Voltar</a>
    </form>
</div>
@endsection
