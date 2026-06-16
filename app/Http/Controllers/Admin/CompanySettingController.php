<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.company.edit', [
            'company' => CompanySetting::firstOrCreate(['id' => 1], ['company_name' => 'FP Silva Instalações Elétricas']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $company = CompanySetting::firstOrCreate(['id' => 1], ['company_name' => 'FP Silva Instalações Elétricas']);
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:180'],
            'phone_primary' => ['nullable', 'string', 'max:60'],
            'phone_secondary' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:180'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:2'],
            'google_maps_embed' => ['nullable', 'string', 'max:3000'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'site_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:1024'],
        ]);

        $data['logo_path'] = ImageUploader::upload($request->file('logo'), 'site', $company->logo_path);
        $data['favicon_path'] = ImageUploader::upload($request->file('favicon'), 'site', $company->favicon_path);
        unset($data['logo'], $data['favicon']);
        $company->update($data);

        return back()->with('success', 'Dados da empresa atualizados.');
    }
}
