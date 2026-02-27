<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;
use App\Domain\Subject\SubjectRepository;

final class InMemorySubjectRepository implements SubjectRepository
{
    /** @var array<string, Subject> */
    private array $items = [];

    public function find(SubjectId $id): ?Subject
    {
        return $this->items[(string) $id] ?? null;
    }

    public function save(Subject $subject): void
    {
        $this->items[(string) $subject->id()] = $subject;
    }
}
