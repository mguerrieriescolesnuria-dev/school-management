<?php

namespace App\Application\CreateCourse;

use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Course\CourseRepository;

final class CreateCourseHandler
{
    public function __construct(private CourseRepository $courseRepository) {}

    public function handle(CreateCourseCommand $command): void
    {
        $courseId = new CourseId($command->courseId);
        $course = $this->courseRepository->find($courseId);
        if ($course) {
            return;
        }

        $this->courseRepository->save(
            new Course($courseId, $command->courseName, $command->courseCapacity)
        );
    }
}
