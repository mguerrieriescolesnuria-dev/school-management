<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Student\StudentRepository;

final class InMemoryStudentRepository implements StudentRepository
{
    /** @var array<string, Student> */
    private array $items = [];

    public function find(StudentId $id): ?Student
    {
        return $this->items[(string) $id] ?? null;
    }

    public function save(Student $student): void
    {
        $this->items[(string) $student->id()] = $student;
    }
}
