<?php

namespace Tests\Unit\Auth;

use App\Services\Auth\Channels\InternalLoginChannel;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InternalLoginChannelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_user_and_sanctum_plain_text_token_on_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'correct-password',
        ]);

        $channel = app(InternalLoginChannel::class);

        $result = $channel->login([
            'email' => 'login@example.com',
            'password' => 'correct-password',
        ]);

        $this->assertTrue($user->is($result->user));
        $this->assertNotEmpty($result->token);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => $user->getMorphClass(),
        ]);
    }

    #[Test]
    public function it_throws_on_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'correct-password',
        ]);

        $channel = app(InternalLoginChannel::class);

        $this->expectException(AuthenticationException::class);

        $channel->login([
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ]);
    }

    #[Test]
    public function it_throws_on_unknown_email(): void
    {
        $channel = app(InternalLoginChannel::class);

        $this->expectException(AuthenticationException::class);

        $channel->login([
            'email' => 'nobody@example.com',
            'password' => 'any',
        ]);
    }
}
