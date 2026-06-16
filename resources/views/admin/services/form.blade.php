@extends('layouts.admin')
@section('title', $service->exists ? 'Editar serviço' : 'Novo serviço')
@section('content')
<form class="panel" method="post" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data">
    @csrf @if($service->exists) @method('PUT') @endif
    <div class="grid grid-2">
        <label>Título<input name="title" value="{{ old('title', $service->title) }}" required></label>
        <label>Slug<input name="slug" value="{{ old('slug', $service->slug) }}"></label>
        <label>Ícone<input name="icon" value="{{ old('icon', $service->icon) }}"></label>
        <label>Ordem<input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}"></label>
        <label class="field-full">Descrição<textarea name="description">{{ old('description', $service->description) }}</textarea></label>
        <label>Imagem<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small class="help">Use JPG, PNG ou WebP com até 2 MB.</small></label>
        <label><span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Ativo</span></label>
    </div>
    <div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Salvar</button><a class="button button-outline" href="{{ route('admin.services.index') }}">Cancelar</a></div>
</form>
@endsection
