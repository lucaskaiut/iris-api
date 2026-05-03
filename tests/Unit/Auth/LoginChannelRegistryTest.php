<?php

namespace Tests\Unit\Auth;

use App\Contracts\Auth\LoginChannelInterface;
use App\DTO\Auth\LoginChannelResult;
use App\Models\User;
use App\Services\Auth\LoginChannelRegistry;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginChannelRegistryTest extends TestCase
{
    #[Test]
    public function it_resolves_channel_by_key_without_conditional_per_channel(): void
    {
        $alpha = new class implements LoginChannelInterface
        {
            public function key(): string
            {
                return 'alpha';
            }

            public function login(array $payload): LoginChannelResult
            {
                return new LoginChannelResult(User::factory()->make(['id' => 1]), 'token-alpha');
            }
        };

        $beta = new class implements LoginChannelInterface
        {
            public function key(): string
            {
                return 'beta';
            }

            public function login(array $payload): LoginChannelResult
            {
                return new LoginChannelResult(User::factory()->make(['id' => 2]), 'token-beta');
            }
        };

        $registry = new LoginChannelRegistry([$alpha, $beta]);

        $this->assertSame('token-alpha', $registry->resolve('alpha')->login([])->token);
        $this->assertSame('token-beta', $registry->resolve('beta')->login([])->token);
    }

    #[Test]
    public function it_lists_registered_channel_keys(): void
    {
        $ch = new class implements LoginChannelInterface
        {
            public function key(): string
            {
                return 'only';
            }

            public function login(array $payload): LoginChannelResult
            {
                return new LoginChannelResult(User::factory()->make(), 't');
            }
        };

        $registry = new LoginChannelRegistry([$ch]);

        $this->assertSame(['only'], $registry->keys());
    }

    #[Test]
    public function it_throws_when_channel_is_unknown(): void
    {
        $registry = new LoginChannelRegistry([]);

        $this->expectException(ValidationException::class);

        $registry->resolve('missing');
    }
}
