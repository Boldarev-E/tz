<?php

namespace App\Actions\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\Auth\RegisterUserData;
use App\Events\Auth\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterUserAction
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ){}

    public function execute(RegisterUserData $data): User
    {
        return DB::transaction(function () use ($data){
            $user = $this->userRepository->create([
                    'name' => $data->name,
                    'email' => $data->email,
                    'password' => Hash::make($data->password),
            ]);

            event(new UserRegistered($user));

            return $user;
        });
    }
}
