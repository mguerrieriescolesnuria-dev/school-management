<?php

namespace Tests\Application;

use PHPUnit\Framework\TestCase;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;
use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Student\StudentRepository;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Course\CourseRepository;
use App\Domain\Enrollment\EnrollmentRepository;
use App\Application\AssignStudentCourse\AssignStudentCourseCommand;
use App\Application\AssignStudentCourse\AssignStudentCourseHandler;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Matricular estudiante en curso')]
final class AssignStudentCourseTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Matricular estudiante en curso')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_student_can_be_enrolled_in_course(): void
    {
        // Arrange: entidades y mocks de repositorio.
        $user    = new User(new UserId('user-10'), 'Alice');
        $student = new Student(new StudentId('student-1'), $user);
        $course  = new Course(new CourseId('course-1'), 'Introduction to Programming', 30);

        $userRepository       = $this->createMock(UserRepository::class);
        $studentRepository    = $this->createMock(StudentRepository::class);
        $courseRepository     = $this->createMock(CourseRepository::class);
        $enrollmentRepository = $this->createMock(EnrollmentRepository::class);

        $userRepository->method('find')->willReturn($user);
        $studentRepository->method('find')->willReturn($student);
        $courseRepository->method('find')->willReturn($course);

        $enrollmentRepository->expects($this->once())->method('save');
        $studentRepository->expects($this->once())->method('save');
        $courseRepository->expects($this->once())->method('save');

        $handler = new AssignStudentCourseHandler(
            $userRepository,
            $studentRepository,
            $courseRepository,
            $enrollmentRepository
        );

        // Act: ejecutar caso de uso.
        $command = new AssignStudentCourseCommand('user-10', 'Alice', 'student-1', 'course-1', 'Introduction to Programming', 30);
        $handler->handle($command);

        // Assert: se actualiza estado de curso y estudiante.
        $this->assertEquals(1, $course->enrolled());
        $this->assertCount(1, $student->enrollments());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Lanza excepcion cuando el curso esta lleno')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_course_not_found_throws_exception_when_full(): void
    {
        // Arrange: curso con capacidad 1 ya ocupado.
        $user    = new User(new UserId('user-11'), 'Charlie');
        $student = new Student(new StudentId('student-2'), $user);
        $course  = new Course(new CourseId('course-2'), 'Full Course', 1);
        $course->enroll(); // curs ple

        $userRepository       = $this->createMock(UserRepository::class);
        $studentRepository    = $this->createMock(StudentRepository::class);
        $courseRepository     = $this->createMock(CourseRepository::class);
        $enrollmentRepository = $this->createMock(EnrollmentRepository::class);

        $userRepository->method('find')->willReturn($user);
        $studentRepository->method('find')->willReturn($student);
        $courseRepository->method('find')->willReturn($course);

        // Assert esperado: matricular en curso lleno lanza excepcion de dominio.
        $this->expectException(\DomainException::class);

        $handler = new AssignStudentCourseHandler(
            $userRepository,
            $studentRepository,
            $courseRepository,
            $enrollmentRepository
        );

        $command = new AssignStudentCourseCommand('user-11', 'Charlie', 'student-2', 'course-2', 'Full Course', 1);
        $handler->handle($command);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Crea usuario cuando no existe')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_user_not_found_creates_new_user(): void
    {
        // Arrange: user inexistente, resto de entidades no encontradas.
        $userRepository       = $this->createMock(UserRepository::class);
        $studentRepository    = $this->createMock(StudentRepository::class);
        $courseRepository     = $this->createMock(CourseRepository::class);
        $enrollmentRepository = $this->createMock(EnrollmentRepository::class);

        $userRepository->method('find')->willReturn(null); // user no existeix
        $studentRepository->method('find')->willReturn(null);
        $courseRepository->method('find')->willReturn(null);

        $userRepository->expects($this->once())->method('save');

        $handler = new AssignStudentCourseHandler(
            $userRepository,
            $studentRepository,
            $courseRepository,
            $enrollmentRepository
        );

        // Act
        $command = new AssignStudentCourseCommand('user-12', 'Dave', 'student-3', 'course-3', 'New Course', 20);
        $handler->handle($command);

        // Assert: sin excepciones y con guardado de user.
        $this->assertTrue(true); // sense excepcions
    }
}
