<?php

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Course\CourseRepository;

final class InMemoryCourseRepository implements CourseRepository
{
    /** @var array<string, Course> */
    private array $items = [];

    public function find(CourseId $id): ?Course
    {
        return $this->items[(string) $id] ?? null;
    }

    public function save(Course $course): void
    {
        $this->items[(string) $course->id()] = $course;
    }
}
