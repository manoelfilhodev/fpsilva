<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BudgetRequest;
use App\Models\CompanySetting;
use App\Models\GalleryImage;
use App\Models\PageContent;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', $this->baseData([
            'banners' => Banner::where('is_active', true)->orderBy('sort_order')->get(),
            'homeHero' => $this->content('home', 'hero'),
            'about' => $this->content('home', 'about'),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->limit(9)->get(),
            'galleryImages' => GalleryImage::where('is_active', true)->orderBy('sort_order')->limit(8)->get(),
            'seo' => $this->seo('FP Silva Instalações Elétricas | Resende - RJ', 'Instalações elétricas residenciais, comerciais e industriais em Resende - RJ. Solicite orçamento com a FP Silva.'),
        ]));
    }

    public function about(): View
    {
        return view('site.about', $this->baseData([
            'about' => $this->content('about', 'main'),
            'seo' => $this->seo('Sobre a FP Silva Instalações Elétricas', 'Conheça a FP Silva, empresa de instalações elétricas em Resende - RJ com atuação residencial, comercial e industrial.'),
        ]));
    }

    public function services(): View
    {
        $intro = $this->content('services', 'intro');

        return view('site.services', $this->baseData([
            'intro' => $intro,
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'seo' => $this->seo($intro?->title ?: 'Serviços elétricos | FP Silva', $intro?->subtitle ?: 'Instalações, manutenção, projetos, infraestrutura elétrica, quadros de distribuição e padrão de entrada.'),
        ]));
    }

    public function gallery(): View
    {
        $intro = $this->content('gallery', 'intro');

        return view('site.gallery', $this->baseData([
            'intro' => $intro,
            'galleryImages' => GalleryImage::where('is_active', true)->orderBy('sort_order')->get(),
            'seo' => $this->seo($intro?->title ?: 'Galeria e portfólio | FP Silva', $intro?->subtitle ?: 'Veja registros de serviços e estruturas elétricas executadas pela FP Silva Instalações Elétricas.'),
        ]));
    }

    public function budget(): View
    {
        $intro = $this->content('budget', 'intro');

        return view('site.budget', $this->baseData([
            'intro' => $intro,
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'seo' => $this->seo($intro?->title ?: 'Solicitar orçamento | FP Silva', $intro?->subtitle ?: 'Solicite um orçamento de instalações ou manutenção elétrica com a FP Silva em Resende - RJ.'),
        ]));
    }

    public function storeBudget(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'city' => ['nullable', 'string', 'max:120'],
            'service_type' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        BudgetRequest::create($data);

        return back()->with('success', 'Sua solicitação foi enviada com sucesso. Em breve a FP Silva entrará em contato.');
    }

    public function contact(): View
    {
        return view('site.contact', $this->baseData([
            'intro' => $this->content('contact', 'intro'),
            'seo' => $this->seo('Contato | FP Silva Instalações Elétricas', 'Entre em contato com a FP Silva Instalações Elétricas em Resende - RJ por telefone, WhatsApp ou e-mail.'),
        ]));
    }

    public function robots(): Response
    {
        return response("User-agent: *\nAllow: /\n\nSitemap: https://fpsilvaeletrica.com.br/sitemap.xml\n", 200, ['Content-Type' => 'text/plain']);
    }

    public function sitemap(): Response
    {
        return response()->view('site.sitemap', $this->baseData(), 200, ['Content-Type' => 'application/xml']);
    }

    private function baseData(array $data = []): array
    {
        return array_merge([
            'company' => CompanySetting::first(),
        ], $data);
    }

    private function content(string $page, string $section): ?PageContent
    {
        return PageContent::where('page', $page)->where('section', $section)->where('is_active', true)->first();
    }

    private function seo(string $title, string $description): array
    {
        return [
            'title' => $title,
            'description' => $description,
            'canonical' => url()->current(),
            'image' => asset('storage/site/logo-fp-silva.png'),
        ];
    }
}
