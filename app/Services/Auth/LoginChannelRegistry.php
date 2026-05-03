<?php

namespace App\Services\Auth;

use App\Contracts\Auth\LoginChannelInterface;
use Illuminate\Validation\ValidationException;

class LoginChannelRegistry
{
    /**
     * @var array<string, LoginChannelInterface>
     */
    private array $channels = [];

    /**
     * @param  iterable<int, LoginChannelInterface>  $channels
     */
    public function __construct(iterable $channels)
    {
        foreach ($channels as $channel) {
            $this->channels[$channel->key()] = $channel;
        }
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_keys($this->channels);
    }

    public function resolve(string $key): LoginChannelInterface
    {
        if (! isset($this->channels[$key])) {
            throw ValidationException::withMessages([
                'channel' => ['O canal de autenticação informado é inválido.'],
            ]);
        }

        return $this->channels[$key];
    }
}
