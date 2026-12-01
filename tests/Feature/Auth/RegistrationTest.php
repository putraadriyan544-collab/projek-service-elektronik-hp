<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_closed_until_stage_three(): void
    {
        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'pelanggan@example.com',
            'whatsapp' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertNotFound();
    }
}
