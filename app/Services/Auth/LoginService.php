<?php

namespace App\Services\Auth;

use App\DTO\Auth\LoginChannelResult;

class LoginService
{
    public function __construct(
        private LoginChannelRegistry $channels,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function login(string $channelKey, array $payload): LoginChannelResult
    {
        return $this->channels->resolve($channelKey)->login($payload);
    }
}
