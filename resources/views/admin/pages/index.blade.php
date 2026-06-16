@extends('layouts.admin')
@section('title', 'Textos das páginas')
@section('content')
<div class="panel"><table><thead><tr><th>Página</th><th>Seção</th><th>Título</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($contents as $content)
    <tr><td>{{ $content->page }}</td><td>{{ $content->section }}</td><td>{{ $content->title }}</td><td>{{ $content->is_active ? 'Ativo' : 'Inativo' }}</td><td><a class="button button-outline" href="{{ route('admin.pages.edit', $content) }}">Editar</a></td></tr>
@endforeach
</tbody></table></div>
@endsection
