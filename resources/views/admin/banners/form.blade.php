@extends('layouts.admin')
@section('title', $banner->exists ? 'Editar banner' : 'Novo banner')
@section('content')
<form class="panel" method="post" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data">
    @csrf @if($banner->exists) @method('PUT') @endif
    <div class="grid grid-2">
        <label>Título<input name="title" value="{{ old('title', $banner->title) }}" required></label>
        <label>Subtítulo<input name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"></label>
        <label>Texto do botão<input name="button_text" value="{{ old('button_text', $banner->button_text) }}"></label>
        <label>URL do botão<input name="button_url" value="{{ old('button_url', $banner->button_url) }}"></label>
        <label>Ordem<input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"></label>
        <label>Imagem<input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $banner->exists)><small class="help">Use JPG, PNG ou WebP com até 2 MB. Para banners, prefira imagem horizontal.</small></label>
        <label><span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))> Ativo</span></label>
    </div>
    <div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Salvar</button><a class="button button-outline" href="{{ route('admin.banners.index') }}">Cancelar</a></div>
</form>
@endsection
