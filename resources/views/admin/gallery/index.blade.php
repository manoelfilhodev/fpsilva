@extends('layouts.admin')
@section('title', 'Galeria')
@section('content')
<div class="actions" style="margin-bottom:16px"><a class="button button-primary" href="{{ route('admin.gallery.create') }}">Nova imagem</a></div>
<div class="panel"><table><thead><tr><th>Ordem</th><th>Imagem</th><th>Título</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($images as $image)
    <tr><td>{{ $image->sort_order }}</td><td><img class="thumb" src="{{ asset('storage/'.$image->image_path) }}" alt=""></td><td>{{ $image->title }}</td><td>{{ $image->is_active ? 'Ativo' : 'Inativo' }}</td><td class="actions"><a class="button button-outline" href="{{ route('admin.gallery.edit', $image) }}">Editar</a><form method="post" action="{{ route('admin.gallery.destroy', $image) }}">@csrf @method('DELETE')<button class="button button-danger" onclick="return confirm('Remover imagem?')">Excluir</button></form></td></tr>
@endforeach
</tbody></table></div>
@endsection
