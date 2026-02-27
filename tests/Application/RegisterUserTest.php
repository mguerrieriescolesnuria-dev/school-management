<?php
namespace Tests\Application;

use App\Application\RegisterUser\RegisterUserCommand;
use App\Application\RegisterUser\RegisterUserHandler;
use App\Domain\User\UserRepository;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Registrar usuario')]
final class RegisterUserTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Permite registrar un usuario')]
    public function test_user_can_be_registered(): void
    {
        // Arrange
        $userRepository = $this->createMock(UserRepository::class);
        $userRepository->expects($this->once())->method('save');

        $handler = new RegisterUserHandler($userRepository);

        // Act
        $command = new RegisterUserCommand('user-1', 'Bob');

        $handler->handle($command);

        // Assert
        $this->assertTrue(true);
    }
}
