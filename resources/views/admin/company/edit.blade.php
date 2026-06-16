@extends('layouts.admin')
@section('title', 'Dados da empresa')
@section('content')
<form class="panel" method="post" action="{{ route('admin.company.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-2">
        <label>Nome da empresa<input name="company_name" value="{{ old('company_name', $company->company_name) }}" required></label>
        <label>E-mail<input type="email" name="email" value="{{ old('email', $company->email) }}"></label>
        <label>Telefone principal<input name="phone_primary" value="{{ old('phone_primary', $company->phone_primary) }}"></label>
        <label>Telefone secundário<input name="phone_secondary" value="{{ old('phone_secondary', $company->phone_secondary) }}"></label>
        <label>WhatsApp (somente números com DDI)<input name="whatsapp" value="{{ old('whatsapp', $company->whatsapp) }}"></label>
        <label>Site<input name="site_url" value="{{ old('site_url', $company->site_url) }}"></label>
        <label>Cidade<input name="city" value="{{ old('city', $company->city) }}"></label>
        <label>Estado<input name="state" maxlength="2" value="{{ old('state', $company->state) }}"></label>
        <label class="field-full">Endereço<input name="address" value="{{ old('address', $company->address) }}"></label>
        <label>Instagram<input name="instagram_url" value="{{ old('instagram_url', $company->instagram_url) }}"></label>
        <label>Facebook<input name="facebook_url" value="{{ old('facebook_url', $company->facebook_url) }}"></label>
        <label>Logo<input type="file" name="logo" accept="image/jpeg,image/png,image/webp"><small class="help">Use JPG, PNG ou WebP com até 2 MB.</small></label>
        <label>Favicon<input type="file" name="favicon" accept="image/png,image/webp,image/x-icon"><small class="help">Use PNG, WebP ou ICO com até 1 MB.</small></label>
        <label class="field-full">Google Maps Embed<textarea name="google_maps_embed">{{ old('google_maps_embed', $company->google_maps_embed) }}</textarea></label>
    </div>
    <div class="actions" style="margin-top:18px"><button class="button button-primary" type="submit">Salvar</button></div>
</form>
@endsection
