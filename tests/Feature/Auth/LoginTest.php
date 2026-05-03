<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function login_internal_channel_returns_user_and_token(): void
    {
        $user = User::factory()->create([
            'email' => 'person@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->postJson('/api/login', [
            'channel' => 'internal',
            'payload' => [
                'email' => 'person@example.com',
                'password' => 'secret123',
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('data.user.email', 'person@example.com')
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonStructure(['data' => ['user' => ['id', 'name', 'email'], 'token']]);

        $this->assertNotEmpty($response->json('data.token'));
    }

    #[Test]
    public function login_rejects_invalid_channel(): void
    {
        $response = $this->postJson('/api/login', [
            'channel' => 'google',
            'payload' => [],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['channel']);
    }

    #[Test]
    public function login_internal_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'person@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->postJson('/api/login', [
            'channel' => 'internal',
            'payload' => [
                'email' => 'person@example.com',
                'password' => 'wrong',
            ],
        ]);

        $response->assertUnauthorized();
    }

    #[Test]
    public function login_requires_channel_and_payload(): void
    {
        $response = $this->postJson('/api/login', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['channel', 'payload']);
    }
}
