<?php

namespace App\Http\Controllers\Auth;

use App\DTOs\Auth\LoginUserData;
use App\DTOs\Auth\RegisterUserData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\User\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = RegisterUserData::fromRequest($request);

        $user = $this->authService->register($data);

        return response()->json([
            'message' => 'Регистрация выполнена успешно',
            'user' => new UserResource($user),
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $data = LoginUserData::fromRequest($request);

        $user = $this->authService->login(
            $data,
            $request->ip(),
            $request->userAgent() ?? 'Unknown'
        );

        return response()->json([
            'message' => 'Вход выполнен успешно',
            'user' => new UserResource($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $this->authService->getCurrentUser();

        return response()->json(
            new UserResource($user)
        );
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Выход выполнен успешно',
        ]);
    }
}
