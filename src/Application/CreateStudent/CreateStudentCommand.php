<?php

namespace App\Application\CreateStudent;

final class CreateStudentCommand
{
    // DTO inmutable para crear estudiante y su usuario asociado.
    public function __construct(
        public readonly string $userId,
        public readonly string $userName,
        public readonly string $studentId
    ) {}
}
