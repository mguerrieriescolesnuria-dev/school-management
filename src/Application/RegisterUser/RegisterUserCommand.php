<?php
namespace App\Application\RegisterUser;

final class RegisterUserCommand
{
    // DTO inmutable del alta de usuario.
    public function __construct(
        public readonly string $userId,
        public readonly string $name
    ) {}
}
