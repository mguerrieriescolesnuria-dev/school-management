<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;

final class InMemoryUserRepository implements UserRepository
{
    /** @var array<string, User> */
    private array $items = [];

    public function find(UserId $id): ?User
    {
        return $this->items[(string) $id] ?? null;
    }

    public function save(User $user): void
    {
        $this->items[(string) $user->id()] = $user;
    }
}
