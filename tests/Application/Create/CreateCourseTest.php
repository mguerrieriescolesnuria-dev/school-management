<?php

namespace Tests\Application;

use App\Application\CreateCourse\CreateCourseCommand;
use App\Application\CreateCourse\CreateCourseHandler;
use App\Domain\Course\CourseRepository;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Crear curso')]
final class CreateCourseTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    #[\PHPUnit\Framework\Attributes\TestDox('Crea curso cuando no existe')]
    public function test_create_course_when_missing(): void
    {
        $courseRepository = $this->createMock(CourseRepository::class);

        $courseRepository->method('find')->willReturn(null);
        $courseRepository->expects($this->once())->method('save');

        $handler = new CreateCourseHandler($courseRepository);
        $handler->handle(new CreateCourseCommand('course-500', 'Algoritmos', 20));

        $this->assertTrue(true);
    }
}
