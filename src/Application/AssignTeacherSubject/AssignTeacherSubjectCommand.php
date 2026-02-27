<?php

namespace App\Application\AssignTeacherSubject;

final class AssignTeacherSubjectCommand
{
    // DTO inmutable del caso de uso: transporta solo datos de entrada.
    public function __construct(
        public readonly string $userId,
        public readonly string $userName,
        public readonly string $teacherId,
        public readonly string $subjectId,
        public readonly string $subjectName
    ) {}
}
