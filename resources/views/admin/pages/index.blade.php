@extends('layouts.admin')
@section('title', 'Textos das páginas')
@section('content')
<div class="actions" style="margin-bottom:16px"><a class="button button-primary" href="{{ route('admin.pages.create') }}">Novo conteúdo</a></div>
<div class="panel"><table><thead><tr><th>Página</th><th>Seção</th><th>Título</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($contents as $content)
    <tr>
        <td>{{ $content->page }}</td>
        <td>{{ $content->section }}</td>
        <td>{{ $content->title }}</td>
        <td>{{ $content->is_active ? 'Ativo' : 'Inativo' }}</td>
        <td class="actions">
            <a class="button button-outline" href="{{ route('admin.pages.edit', $content) }}">Editar</a>
            <form method="post" action="{{ route('admin.pages.destroy', $content) }}">@csrf @method('DELETE')<button class="button button-danger" onclick="return confirm('Remover conteúdo?')">Excluir</button></form>
        </td>
    </tr>
@endforeach
</tbody></table></div>
@endsection
