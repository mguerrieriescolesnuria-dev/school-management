<?php

namespace Tests\Domain\Course;

use PHPUnit\Framework\TestCase;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Curso')]
class CourseTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('El curso permite matricular estudiantes')]
    public function test_course_can_enroll_a_student(): void
    {
        $course = new Course(CourseId::generate(), 'Mathematics 101', 30);

        $course->enroll();

        $this->assertEquals(1, $course->enrolled());
        $this->assertTrue($course->hasAvailableSeats());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('No permite matricular cuando el curso esta lleno')]
    public function test_enrolling_in_a_full_course_throws_exception(): void
    {
        $this->expectException(\DomainException::class);

        $course = new Course(CourseId::generate(), 'Small Class', 2);

        $course->enroll();
        $course->enroll();
        $course->enroll(); // ❌ regla de negoci
    }

    #[\PHPUnit\Framework\Attributes\TestDox('La capacidad del curso no puede ser cero')]
    public function test_course_capacity_cannot_be_zero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Course(CourseId::generate(), 'Bad Course', 0);
    }
}
