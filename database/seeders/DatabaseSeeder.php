<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CompanySetting;
use App\Models\GalleryImage;
use App\Models\PageContent;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->copySeedImages();

        User::updateOrCreate(
            ['email' => 'admin@fpsilvaeletrica.com.br'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ]
        );

        CompanySetting::updateOrCreate(['id' => 1], [
            'company_name' => 'FP Silva Instalações Elétricas',
            'phone_primary' => '(24) 99921-0413',
            'phone_secondary' => '(24) 99947-5253',
            'whatsapp' => '5524999210413',
            'email' => 'contato@fpsilva.com.br',
            'address' => 'Av. General Afonseca, 1110 - Manejo, Resende - RJ',
            'city' => 'Resende',
            'state' => 'RJ',
            'site_url' => 'https://fpsilvaeletrica.com.br',
            'instagram_url' => 'https://www.instagram.com/fpsilvaresende/',
            'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3686.7318681889624!2d-44.466158485241266!3d-22.476708185232148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9e7ec52cc365c3%3A0x5e79dd02c8a1d9c4!2sAv.%20Gal.%20Afonseca%2C%201110%20-%20Manejo%2C%20Resende%20-%20RJ%2C%2027520-175!5e0!3m2!1spt-BR!2sbr!4v1643978868857!5m2!1spt-BR!2sbr',
            'logo_path' => 'site/logo-fp-silva.png',
            'favicon_path' => 'site/favicon.png',
        ]);

        $contents = [
            ['home', 'hero', 'Instalações elétricas com segurança, eficiência e responsabilidade', 'Atendimento em Resende e região', 'Soluções residenciais, comerciais e industriais com equipe técnica, planejamento e compromisso com prazos.', 'site/hero-eletrica-1.jpg'],
            ['home', 'about', 'Sobre a FP Silva', 'Experiência e transparência no setor elétrico', 'Estamos há anos no mercado com muito trabalho, competência e transparência. Atuamos de instalações residenciais a empreendimentos maiores da construção civil e industrial, sempre com foco em qualidade, eficiência e segurança.', 'site/sobre-fp-silva.png'],
            ['about', 'main', 'Uma empresa séria, técnica e próxima do cliente', 'FP Silva Instalações Elétricas', 'Nossa empresa se compromete com os clientes com máxima preocupação em atendê-los com qualidade, eficiência e segurança em eletricidade. Buscamos atualização constante conforme o avanço do setor elétrico.', 'site/banner-instalacoes.jpg'],
            ['services', 'intro', 'Instalações, manutenção e projetos elétricos', 'Serviços para residências, comércios e indústrias em Resende e região.', 'Atendemos demandas de baixa, média e alta tensão com planejamento, segurança e acompanhamento técnico.', null],
            ['gallery', 'intro', 'Portfólio FP Silva', 'Imagens de serviços e estruturas elétricas preservadas do acervo atual.', 'Acompanhe registros de instalações, quadros, infraestrutura e adequações executadas pela FP Silva.', null],
            ['budget', 'intro', 'Solicite uma avaliação da FP Silva', 'Preencha o formulário para registrar sua solicitação no painel administrativo.', 'Após o envio, sua solicitação ficará disponível para a equipe no painel. Você também pode continuar a conversa pelo WhatsApp.', null],
            ['contact', 'intro', 'Fale com a FP Silva', 'Solicite uma visita técnica ou tire dúvidas', 'Entre em contato pelos telefones, WhatsApp ou e-mail. Será um prazer entender sua necessidade e orientar o melhor caminho técnico.', null],
        ];

        foreach ($contents as [$page, $section, $title, $subtitle, $body, $imagePath]) {
            PageContent::updateOrCreate(
                ['page' => $page, 'section' => $section],
                compact('title', 'subtitle', 'body') + ['image_path' => $imagePath, 'is_active' => true]
            );
        }

        $services = [
            ['Instalações elétricas residenciais', 'Projetos e execuções para casas, apartamentos e reformas.', 'home', 'site/servico-residencial.png'],
            ['Projeto, instalação e laudo SPDA', 'Soluções para proteção contra descargas atmosféricas com documentação técnica.', 'zap', 'site/servico-eletrica.jpg'],
            ['Instalação residencial, predial e industrial', 'Execução elétrica para obras, reformas e ambientes produtivos.', 'factory', 'site/servico-industrial.jpg'],
            ['Projetos elétricos', 'Planejamento técnico para baixa, média e alta tensão.', 'file', 'site/servico-manutencao.jpg'],
            ['Manutenção em baixa e média tensão', 'Diagnóstico, correção de falhas e prevenção de paradas.', 'tool', 'site/banner-instalacoes.jpg'],
            ['Projeto e instalação de padrão de entrada', 'Adequação de entrada de energia conforme necessidade do imóvel.', 'plug', 'site/portfolio-02.png'],
            ['Projeto e instalação de medição agrupada', 'Organização de medição e distribuição para condomínios e empreendimentos.', 'panel', 'site/portfolio-01.png'],
            ['Projeto e instalação de subestação', 'Infraestrutura elétrica para demandas de maior porte.', 'building', 'site/hero-eletrica-2.jpg'],
            ['Usinas solares', 'Infraestrutura e adequações elétricas para geração solar.', 'sun', 'site/portfolio-03.png'],
        ];

        foreach ($services as $index => [$title, $description, $icon, $imagePath]) {
            Service::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'description' => $description,
                    'icon' => $icon,
                    'image_path' => $imagePath,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }

        Banner::updateOrCreate(['id' => 1], [
            'title' => 'FP Silva Instalações Elétricas',
            'subtitle' => 'Projetos, instalações e manutenção elétrica em Resende - RJ.',
            'button_text' => 'Solicitar orçamento',
            'button_url' => '/orcamento',
            'image_path' => 'site/hero-eletrica-1.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::updateOrCreate(['id' => 2], [
            'title' => 'Segurança e eficiência em eletricidade',
            'subtitle' => 'Atuação residencial, predial e industrial com equipe técnica qualificada.',
            'button_text' => 'Conhecer serviços',
            'button_url' => '/servicos',
            'image_path' => 'site/hero-eletrica-2.jpg',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        foreach (range(1, 8) as $index) {
            $extension = $index >= 7 ? 'jpg' : 'png';
            GalleryImage::updateOrCreate(
                ['title' => sprintf('Portfólio FP Silva %02d', $index)],
                [
                    'description' => 'Registro de serviço e estrutura elétrica executada pela FP Silva.',
                    'image_path' => sprintf('site/portfolio-%02d.%s', $index, $extension),
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }

    private function copySeedImages(): void
    {
        $target = storage_path('app/public/site');
        File::ensureDirectoryExists($target);

        $images = [
            'legacy/Repositorio/8487/Logo/LogoFPSILVA2.png' => 'logo-fp-silva.png',
            'legacy/Repositorio/8487/Logo/favicon.png' => 'favicon.png',
            'legacy/Repositorio/8487/Slides/25eed108-6.jpg' => 'hero-eletrica-1.jpg',
            'legacy/Repositorio/8487/Slides/8af2c5c6-0.jpg' => 'hero-eletrica-2.jpg',
            'legacy/Repositorio/8487/Slides/32850f6d-7.jpg' => 'banner-instalacoes.jpg',
            'legacy/Repositorio/8487/Slides/7ee9b42f-4.png' => 'sobre-fp-silva.png',
            'legacy/Repositorio/8169/Conteudos/41304/3.png' => 'servico-residencial.png',
            'legacy/Repositorio/8169/Conteudos/41304/raio.jpg' => 'servico-eletrica.jpg',
            'legacy/Repositorio/8169/Conteudos/41304/6.jpg' => 'servico-industrial.jpg',
            'legacy/Repositorio/8169/Conteudos/41304/7.jpg' => 'servico-manutencao.jpg',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161349.png' => 'portfolio-01.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161721.png' => 'portfolio-02.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161415.png' => 'portfolio-03.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161622.png' => 'portfolio-04.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161646.png' => 'portfolio-05.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Capturadetela2022-05-04161257.png' => 'portfolio-06.png',
            'legacy/Repositorio/8487/Publicacoes/285138/Designsemnome13.jpg' => 'portfolio-07.jpg',
            'legacy/Repositorio/8487/Publicacoes/285138/Designsemnome12.jpg' => 'portfolio-08.jpg',
            'legacy/Repositorio/8487/Slides/bad338ec-6.png' => 'client-01.png',
            'legacy/Repositorio/8487/Slides/8c2e265e-3.png' => 'client-02.png',
            'legacy/Repositorio/8487/Slides/09b72f09-2.png' => 'client-03.png',
            'legacy/Repositorio/8487/Conteudos/43747/1603374044267.jpg' => 'client-04.jpg',
            'legacy/Repositorio/8487/Slides/dbf9f74a-9.png' => 'client-05.png',
            'legacy/Repositorio/8487/Slides/2ea8342c-d.png' => 'client-06.png',
        ];

        foreach ($images as $source => $filename) {
            $sourcePath = base_path($source);
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $target.'/'.$filename);
            }
        }
    }
}
