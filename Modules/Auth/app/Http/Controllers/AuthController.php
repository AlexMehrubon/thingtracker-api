<?php
declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\AuthService;

class AuthController
{
    public function __construct(
        public AuthService $authService
    )
    {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dto = $request->toDto();
        $token = $this->authService->login($dto);

        return response()->json([
            'message' => __('Login success'),
            'token' => $token
        ]);
    }

    public function register(
        RegisterRequest $request,
    ): JsonResponse
    {
        return response()->json([
            'message' => __('User registered successfully'),
            'token' => $this->authService->register($request->toDto())
        ]);
    }
}
