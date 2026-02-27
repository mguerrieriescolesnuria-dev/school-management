<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Enrollment\Enrollment;
use App\Domain\Enrollment\EnrollmentRepository;

final class InMemoryEnrollmentRepository implements EnrollmentRepository
{
    /** @var array<string, Enrollment> */
    private array $items = [];

    public function save(Enrollment $enrollment): void
    {
        $this->items[(string) $enrollment->id()] = $enrollment;
    }
}
