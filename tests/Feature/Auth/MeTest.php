<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function me_returns_401_when_not_authenticated(): void
    {
        $response = $this->getJson('/api/me');

        $response->assertUnauthorized();
    }

    #[Test]
    public function me_returns_200_with_user_payload_matching_login_contract_without_token(): void
    {
        $user = User::factory()->create([
            'email' => 'me@example.com',
        ]);

        Sanctum::actingAs($user, [], 'sanctum');

        $response = $this->getJson('/api/me');

        $response->assertOk()
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonPath('data.user.email', 'me@example.com')
            ->assertJsonStructure([
                'data' => [
                    'user' => ['id', 'name', 'email', 'email_verified_at'],
                ],
            ]);

        $this->assertArrayNotHasKey('token', $response->json('data'));
    }

    #[Test]
    public function me_accepts_bearer_token_like_login_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'bearer@example.com',
        ]);

        $plainToken = $user->createToken('test-device')->plainTextToken;

        $response = $this->getJson('/api/me', [
            'Authorization' => 'Bearer '.$plainToken,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.user.email', 'bearer@example.com');

        $this->assertArrayNotHasKey('token', $response->json('data'));
    }
}
