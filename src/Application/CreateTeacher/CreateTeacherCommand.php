<?php

namespace App\Application\CreateTeacher;

final class CreateTeacherCommand
{
    // DTO inmutable para crear profesor y su usuario asociado.
    public function __construct(
        public readonly string $userId,
        public readonly string $userName,
        public readonly string $teacherId
    ) {}
}
