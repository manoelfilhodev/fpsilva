@extends('layouts.admin')
@section('title', $pageContent->exists ? 'Editar conteúdo' : 'Novo conteúdo')
@section('content')
<form class="panel" method="post" action="{{ $pageContent->exists ? route('admin.pages.update', $pageContent) : route('admin.pages.store') }}" enctype="multipart/form-data">
    @csrf
    @if($pageContent->exists) @method('PUT') @endif
    <div class="grid grid-2">
        <label>Página<input name="page" value="{{ old('page', $pageContent->page) }}" placeholder="home, about, services, gallery, budget, contact" required></label>
        <label>Seção<input name="section" value="{{ old('section', $pageContent->section) }}" placeholder="hero, about, main, intro, cta" required></label>
        <label>Título<input name="title" value="{{ old('title', $pageContent->title) }}"></label>
        <label>Subtítulo<input name="subtitle" value="{{ old('subtitle', $pageContent->subtitle) }}"></label>
        <label class="field-full">Texto<textarea name="body">{{ old('body', $pageContent->body) }}</textarea></label>
        <label>Imagem<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small class="help">Use JPG, PNG ou WebP com até 2 MB.</small></label>
        <label><span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $pageContent->is_active ?? true))> Ativo</span></label>
    </div>
    <div class="actions" style="margin-top:18px">
        <button class="button button-primary" type="submit">Salvar</button>
        <a class="button button-outline" href="{{ route('admin.pages.index') }}">Cancelar</a>
    </div>
</form>
@endsection
