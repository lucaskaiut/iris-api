<?php

namespace Tests\Unit\Auth;

use App\Contracts\Auth\LoginChannelInterface;
use App\DTO\Auth\LoginChannelResult;
use App\Models\User;
use App\Services\Auth\LoginChannelRegistry;
use App\Services\Auth\LoginService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginServiceTest extends TestCase
{
    #[Test]
    public function it_delegates_to_the_channel_resolved_by_registry(): void
    {
        $channel = new class implements LoginChannelInterface
        {
            public function key(): string
            {
                return 'stub';
            }

            public function login(array $payload): LoginChannelResult
            {
                \PHPUnit\Framework\Assert::assertSame(['key' => 'value'], $payload);

                return new LoginChannelResult(User::factory()->make(['id' => 99]), 'plain-token');
            }
        };

        $service = new LoginService(new LoginChannelRegistry([$channel]));

        $result = $service->login('stub', ['key' => 'value']);

        $this->assertSame(99, $result->user->id);
        $this->assertSame('plain-token', $result->token);
    }
}
