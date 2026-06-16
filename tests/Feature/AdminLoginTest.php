<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_can_login(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'admin@fpsilvaeletrica.com.br',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs(User::where('email', 'admin@fpsilvaeletrica.com.br')->first());
    }
}
