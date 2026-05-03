<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginResponseResource;
use App\Services\Auth\LoginService;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginService $loginService): LoginResponseResource
    {
        $result = $loginService->login(
            $request->validated('channel'),
            $request->validated('payload'),
        );

        return new LoginResponseResource($result);
    }
}
