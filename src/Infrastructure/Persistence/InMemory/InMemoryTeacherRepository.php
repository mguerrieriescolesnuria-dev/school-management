<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\Teacher\TeacherRepository;

final class InMemoryTeacherRepository implements TeacherRepository
{
    /** @var array<string, Teacher> */
    private array $items = [];

    public function find(TeacherId $id): ?Teacher
    {
        return $this->items[(string) $id] ?? null;
    }

    public function save(Teacher $teacher): void
    {
        $this->items[(string) $teacher->id()] = $teacher;
    }
}
