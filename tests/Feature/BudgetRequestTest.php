<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_budget_form_stores_request(): void
    {
        $response = $this->post('/orcamento', [
            'name' => 'Cliente Teste',
            'phone' => '(24) 99999-0000',
            'email' => 'cliente@example.com',
            'city' => 'Resende',
            'service_type' => 'Instalações elétricas residenciais',
            'message' => 'Preciso de uma avaliação elétrica.',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Sua solicitação foi enviada com sucesso. Em breve a FP Silva entrará em contato.');

        $this->assertDatabaseHas('budget_requests', [
            'name' => 'Cliente Teste',
            'phone' => '(24) 99999-0000',
            'status' => 'new',
        ]);
    }
}
