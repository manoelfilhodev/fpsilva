@extends('layouts.admin')
@section('title', 'Editar conteúdo')
@section('content')
<form class="panel" method="post" action="{{ route('admin.pages.update', $pageContent) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-2">
        <label>Página<input name="page" value="{{ old('page', $pageContent->page) }}" required></label>
        <label>Seção<input name="section" value="{{ old('section', $pageContent->section) }}" required></label>
        <label>Título<input name="title" value="{{ old('title', $pageContent->title) }}"></label>
        <label>Subtítulo<input name="subtitle" value="{{ old('subtitle', $pageContent->subtitle) }}"></label>
        <label class="field-full">Texto<textarea name="body">{{ old('body', $pageContent->body) }}</textarea></label>
        <label>Imagem<input type="file" name="image" accept="image/*"></label>
        <label><span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $pageContent->is_active))> Ativo</span></label>
    </div>
    <div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Salvar</button></div>
</form>
@endsection
