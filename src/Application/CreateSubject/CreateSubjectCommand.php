<?php

namespace App\Application\CreateSubject;

final class CreateSubjectCommand
{
    // DTO inmutable para crear asignatura.
    public function __construct(
        public readonly string $subjectId,
        public readonly string $subjectName
    ) {}
}
