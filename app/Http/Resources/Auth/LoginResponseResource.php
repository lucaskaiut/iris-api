<?php

namespace App\Http\Resources\Auth;

use App\DTO\Auth\LoginChannelResult;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin LoginChannelResult
 */
class LoginResponseResource extends JsonResource
{
    public static $wrap = 'data';

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LoginChannelResult $result */
        $result = $this->resource;

        return [
            'user' => UserResource::make($result->user)->resolve(),
            'token' => $result->token,
        ];
    }
}
