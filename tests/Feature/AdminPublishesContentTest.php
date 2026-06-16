<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPublishesContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_page_content_update_is_visible_on_public_site(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@fpsilvaeletrica.com.br')->firstOrFail();
        $content = PageContent::where('page', 'services')->where('section', 'intro')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.pages.update', $content), [
            'page' => 'services',
            'section' => 'intro',
            'title' => 'Serviços elétricos atualizados pelo painel',
            'subtitle' => 'Texto publicado diretamente do CMS.',
            'body' => 'Este conteúdo veio do painel administrativo.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('success', 'Conteúdo atualizado.');

        $this->get('/servicos')
            ->assertOk()
            ->assertSee('Serviços elétricos atualizados pelo painel')
            ->assertSee('Texto publicado diretamente do CMS.')
            ->assertSee('Este conteúdo veio do painel administrativo.');
    }
}
