<?php

namespace App\Http\Controllers\Auth;

use App\DTO\Auth\LoginChannelResult;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\LoginResponseResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $token = $user->createToken('register')->plainTextToken;

        $result = new LoginChannelResult($user->fresh(), $token);

        return LoginResponseResource::make($result)
            ->response()
            ->setStatusCode(201);
    }
}
