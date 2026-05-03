<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function logout_returns_401_when_not_authenticated(): void
    {
        $response = $this->postJson('/api/logout');

        $response->assertUnauthorized();
    }

    #[Test]
    public function logout_deletes_current_token_and_subsequent_requests_fail(): void
    {
        $user = User::factory()->create();
        $plainToken = $user->createToken('web')->plainTextToken;
        $tokenId = $user->tokens()->first()->id;

        $logout = $this->postJson('/api/logout', [], [
            'Authorization' => 'Bearer '.$plainToken,
        ]);

        $logout->assertNoContent();

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);

        $this->getJson('/api/me', [
            'Authorization' => 'Bearer '.$plainToken,
        ])->assertUnauthorized();
    }
}
