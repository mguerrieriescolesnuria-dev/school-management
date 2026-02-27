<?php

namespace App\Application\AssignStudentCourse;

use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;
use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Student\StudentRepository;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Course\CourseRepository;
use App\Domain\Enrollment\Enrollment;
use App\Domain\Enrollment\EnrollmentRepository;

final class AssignStudentCourseHandler
{
    public function __construct(
        // Inyeccion de repositorios para mantener el caso de uso desacoplado de infraestructura.
        private UserRepository       $userRepository,
        private StudentRepository    $studentRepository,
        private CourseRepository     $courseRepository,
        private EnrollmentRepository $enrollmentRepository
    ) {}

    public function handle(AssignStudentCourseCommand $command): void
    {
        // 1) Cargar/crear User.
        $userId = new UserId($command->userId);
        $user   = $this->userRepository->find($userId);

        if (!$user) {
            $user = new User($userId, $command->userName);
            $this->userRepository->save($user);
        }

        // 2) Cargar/crear Student.
        $studentId = new StudentId($command->studentId);
        $student   = $this->studentRepository->find($studentId);

        if (!$student) {
            $student = new Student($studentId, $user);
        }

        // 3) Cargar/crear Course.
        $courseId = new CourseId($command->courseId);
        $course   = $this->courseRepository->find($courseId);

        if (!$course) {
            $course = new Course($courseId, $command->courseName, $command->courseCapacity);
            $this->courseRepository->save($course);
        }

        // 4) Regla de negocio: matricular aplicando validacion de capacidad del curso.
        $enrollment = Enrollment::enroll($student, $course);

        // 5) Mantener consistencia del agregado Student.
        $student->addEnrollment($enrollment);

        // 6) Persistir cambios.
        $this->enrollmentRepository->save($enrollment);
        $this->studentRepository->save($student);
        $this->courseRepository->save($course);
    }
}
