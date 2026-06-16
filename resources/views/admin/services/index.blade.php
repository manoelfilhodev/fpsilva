@extends('layouts.admin')
@section('title', 'Serviços')
@section('content')
<div class="actions" style="margin-bottom:16px"><a class="button button-primary" href="{{ route('admin.services.create') }}">Novo serviço</a></div>
<div class="panel"><table><thead><tr><th>Ordem</th><th>Imagem</th><th>Título</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($services as $service)
    <tr>
        <td>{{ $service->sort_order }}</td>
        <td>@if($service->image_path)<img class="thumb" src="{{ asset('storage/'.$service->image_path) }}" alt="">@endif</td>
        <td>{{ $service->title }}</td>
        <td>{{ $service->is_active ? 'Ativo' : 'Inativo' }}</td>
        <td class="actions"><a class="button button-outline" href="{{ route('admin.services.edit', $service) }}">Editar</a><form method="post" action="{{ route('admin.services.destroy', $service) }}">@csrf @method('DELETE')<button class="button button-danger" onclick="return confirm('Remover serviço?')">Excluir</button></form></td>
    </tr>
@endforeach
</tbody></table></div>
@endsection
