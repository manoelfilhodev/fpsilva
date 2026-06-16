@extends('layouts.admin')
@section('title', 'Banners')
@section('content')
<div class="actions" style="margin-bottom:16px"><a class="button button-primary" href="{{ route('admin.banners.create') }}">Novo banner</a></div>
<div class="panel"><table><thead><tr><th>Ordem</th><th>Imagem</th><th>Título</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($banners as $banner)
    <tr><td>{{ $banner->sort_order }}</td><td>@if($banner->image_path)<img class="thumb" src="{{ asset('storage/'.$banner->image_path) }}" alt="">@endif</td><td>{{ $banner->title }}</td><td>{{ $banner->is_active ? 'Ativo' : 'Inativo' }}</td><td class="actions"><a class="button button-outline" href="{{ route('admin.banners.edit', $banner) }}">Editar</a><form method="post" action="{{ route('admin.banners.destroy', $banner) }}">@csrf @method('DELETE')<button class="button button-danger" onclick="return confirm('Remover banner?')">Excluir</button></form></td></tr>
@endforeach
</tbody></table></div>
@endsection
