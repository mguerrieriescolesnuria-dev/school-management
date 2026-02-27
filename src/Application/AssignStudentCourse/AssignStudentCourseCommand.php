<?php

namespace App\Application\AssignStudentCourse;

final class AssignStudentCourseCommand
{
    // DTO inmutable con los datos de entrada del caso de uso de matriculacion.
    public function __construct(
        public readonly string $userId,
        public readonly string $userName,
        public readonly string $studentId,
        public readonly string $courseId,
        public readonly string $courseName,
        public readonly int    $courseCapacity
    ) {}
}
