<?php

namespace App\Services\Auth;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\Auth\LoginUserData;
use App\DTOs\Auth\RegisterUserData;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly RegisterUserAction $registerAction,
        private readonly LoginUserAction $loginAction,
    ){}

    public function register(RegisterUserData $data): User
    {
        if ($this->userRepository->existsByEmail($data->email)) {
            throw ValidationException::withMessages([
                'email' => ['Пользователь с таким email уже существует.'],
            ]);
        }

        $user = $this->registerAction->execute($data);

        Auth::login($user);

        return $user;
    }

    public function login(LoginUserData $data, string $ipAddress, string $userAgent): User
    {
        return $this->loginAction->execute($data, $ipAddress, $userAgent);
    }

    public function getCurrentUser(): User
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            throw new AuthenticationException('Пользователь не аутентифицирован');
        }

        return $user;
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();

        if (request()->hasSession()) {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
    }

    public function userExists(string $email): bool
    {
        return $this->userRepository->existsByEmail($email);
    }

    public function findUserByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }
}
