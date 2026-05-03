<?php

namespace App\DTO\Auth;

use App\Models\User;

readonly class LoginChannelResult
{
    public function __construct(
        public User $user,
        public string $token,
    ) {}
}
