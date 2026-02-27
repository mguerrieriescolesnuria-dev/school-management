<?php

namespace Tests\Domain\Student;

use PHPUnit\Framework\TestCase;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Enrollment\Enrollment;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Estudiante')]
class StudentTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('El estudiante puede acumular matriculas')]
    public function test_student_can_have_enrollments(): void
    {
        $user    = new User(UserId::generate(), 'Alice');
        $student = new Student(StudentId::generate(), $user);
        $course  = new Course(CourseId::generate(), 'Clean Architecture', 30);

        $enrollment = Enrollment::enroll($student, $course);
        $student->addEnrollment($enrollment);

        $this->assertCount(1, $student->enrollments());
    }
}
