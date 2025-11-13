<?php

namespace App\Actions\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\Auth\LoginUserData;
use App\Events\Auth\UserLoggedIn;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginUserAction
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ){}

    public function execute(LoginUserData $data, string $ipAddress, string $userAgent): User
    {
        $user = $this->userRepository->findByEmail($data->email);

        if(!$user || !Hash::check($data->password, $user->password)) {
            throw ValidationException::withMessages(['email' => 'Неверный логин или пароль']);
        }

        Auth::login($user);

        if (request()->hasSession()) {
            request()->session()->regenerate();
        }

        event(new UserLoggedIn($user, $ipAddress, $userAgent));

        return $user;
    }
}
