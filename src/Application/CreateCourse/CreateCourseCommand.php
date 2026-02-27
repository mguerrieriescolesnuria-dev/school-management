<?php

namespace App\Application\CreateCourse;

final class CreateCourseCommand
{
    // DTO inmutable para crear curso.
    public function __construct(
        public readonly string $courseId,
        public readonly string $courseName,
        public readonly int $courseCapacity
    ) {}
}
