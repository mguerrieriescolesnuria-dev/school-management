<?php

namespace Tests\Domain\Enrollment;

use PHPUnit\Framework\TestCase;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Enrollment\Enrollment;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Matricula')]
final class EnrollmentTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Matricula estudiante en curso')]
    public function test_student_can_be_enrolled_in_course(): void
    {
        $user    = new User(UserId::generate(), 'Alice');
        $student = new Student(StudentId::generate(), $user);
        $course  = new Course(CourseId::generate(), 'DDD in PHP', 30);

        $enrollment = Enrollment::enroll($student, $course);

        $this->assertEquals(1, $course->enrolled());
        $this->assertEquals($student->id(), $enrollment->studentId());
        $this->assertEquals($course->id(), $enrollment->courseId());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Lanza excepcion al matricular en curso lleno')]
    public function test_enrolling_in_full_course_throws_exception(): void
    {
        $this->expectException(\DomainException::class);

        $user    = new User(UserId::generate(), 'Bob');
        $student = new Student(StudentId::generate(), $user);
        $course  = new Course(CourseId::generate(), 'Full Course', 1);

        $course->enroll(); // omplim el curs

        Enrollment::enroll($student, $course); // ❌ regla de negoci
    }
}
