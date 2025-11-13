<?php

namespace Tests\Unit\Actions\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\DTOs\Auth\RegisterUserData;
use App\Events\Auth\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tests\TestCase;

class RegisterUserActionTest extends TestCase
{
    public function test_executes_user_registration(): void
    {
        Event::fake();

        // Мокируем Repository
        $this->mock(UserRepositoryInterface::class, function (MockInterface $mock) {
            $mock->shouldReceive('create')
                ->once()
                ->with(\Mockery::type('array'))
                ->andReturn(User::factory()->make([
                    'id' => 1,
                    'email' => 'test@example.com',
                ]));
        });

        $action = app(RegisterUserAction::class);

        $data = new RegisterUserData(
            name: 'Test User',
            email: 'test@example.com',
            password: 'Password123',
        );

        $user = $action->execute($data);

        $this->assertEquals('test@example.com', $user->email);
        Event::assertDispatched(UserRegistered::class);
    }
}
