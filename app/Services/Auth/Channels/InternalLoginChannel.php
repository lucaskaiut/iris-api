<?php

namespace App\Services\Auth\Channels;

use App\Contracts\Auth\LoginChannelInterface;
use App\DTO\Auth\LoginChannelResult;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class InternalLoginChannel implements LoginChannelInterface
{
    public function key(): string
    {
        return 'internal';
    }

    /**
     * {@inheritdoc}
     */
    public function login(array $payload): LoginChannelResult
    {
        $credentials = Validator::make($payload, [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ])->validate();

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user instanceof User || ! Hash::check($credentials['password'], $user->password)) {
            throw new AuthenticationException('Credenciais inválidas.');
        }

        $token = $user->createToken('internal')->plainTextToken;

        return new LoginChannelResult($user, $token);
    }
}
