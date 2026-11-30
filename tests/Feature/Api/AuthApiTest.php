<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_request_sanctum_token(): void
    {
        User::create([
            'name' => 'Pelanggan API',
            'email' => 'zahraayu2218@gmail.com',
            'password' => 'Aamiin21',
            'role' => 'customer',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'zahraayu2218@gmail.com',
            'password' => 'Aamiin21',
            'device_name' => 'Postman',
        ]);

        $response->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure([
                'access_token',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                ],
            ]);
    }
}