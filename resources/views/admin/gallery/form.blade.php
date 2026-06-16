@extends('layouts.admin')
@section('title', $image->exists ? 'Editar imagem' : 'Nova imagem')
@section('content')
<form class="panel" method="post" action="{{ $image->exists ? route('admin.gallery.update', $image) : route('admin.gallery.store') }}" enctype="multipart/form-data">
    @csrf @if($image->exists) @method('PUT') @endif
    <div class="grid grid-2">
        <label>Título<input name="title" value="{{ old('title', $image->title) }}" required></label>
        <label>Ordem<input type="number" name="sort_order" value="{{ old('sort_order', $image->sort_order ?? 0) }}"></label>
        <label class="field-full">Descrição<textarea name="description">{{ old('description', $image->description) }}</textarea></label>
        <label>Imagem<input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $image->exists)><small class="help">Use JPG, PNG ou WebP com até 2 MB.</small></label>
        <label><span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $image->is_active ?? true))> Ativo</span></label>
    </div>
    <div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Salvar</button><a class="button button-outline" href="{{ route('admin.gallery.index') }}">Cancelar</a></div>
</form>
@endsection
