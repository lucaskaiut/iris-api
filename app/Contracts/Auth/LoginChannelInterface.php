<?php

namespace App\Contracts\Auth;

use App\DTO\Auth\LoginChannelResult;

interface LoginChannelInterface
{
    /**
     * Identificador estável do canal (ex.: internal, google).
     */
    public function key(): string;

    /**
     * Executa o login para este canal e retorna usuário autenticado + token de API.
     *
     * @param  array<string, mixed>  $payload
     */
    public function login(array $payload): LoginChannelResult;
}
