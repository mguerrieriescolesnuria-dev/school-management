<?php

namespace Tests\Application;

use PHPUnit\Framework\TestCase;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;
use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\Teacher\TeacherRepository;
use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;
use App\Domain\Subject\SubjectRepository;
use App\Application\AssignTeacherSubject\AssignTeacherSubjectCommand;
use App\Application\AssignTeacherSubject\AssignTeacherSubjectHandler;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Asignar profesor a asignatura')]
final class AssignTeacherSubjectTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Asignar asignatura a profesor')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_teacher_can_be_assigned_to_subject(): void
    {
        // Arrange
        $user    = new User(new UserId('user-1'), 'Dr. Smith');
        $teacher = new Teacher(new TeacherId('teacher-1'), $user);
        $subject = new Subject(new SubjectId('subject-1'), 'Mathematics');

        $userRepository    = $this->createMock(UserRepository::class);
        $teacherRepository = $this->createMock(TeacherRepository::class);
        $subjectRepository = $this->createMock(SubjectRepository::class);

        $userRepository->method('find')->willReturn($user);
        $teacherRepository->method('find')->willReturn($teacher);
        $subjectRepository->method('find')->willReturn($subject);

        $teacherRepository->expects($this->once())->method('save');

        $handler = new AssignTeacherSubjectHandler(
            $userRepository,
            $teacherRepository,
            $subjectRepository
        );

        // Act
        $command = new AssignTeacherSubjectCommand('user-1', 'Dr. Smith', 'teacher-1', 'subject-1', 'Mathematics');
        $handler->handle($command);

        // Assert
        $this->assertTrue($teacher->hasSubject());
        $this->assertEquals('Mathematics', $teacher->subject()->name());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Crea usuario para profesor cuando no existe')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_user_not_found_creates_new_user(): void
    {
        // Arrange: user no existe.
        $teacher = new Teacher(new TeacherId('teacher-2'), new User(new UserId('user-2'), 'Dr. Jones'));
        $subject = new Subject(new SubjectId('subject-2'), 'Physics');

        $userRepository    = $this->createMock(UserRepository::class);
        $teacherRepository = $this->createMock(TeacherRepository::class);
        $subjectRepository = $this->createMock(SubjectRepository::class);

        $userRepository->method('find')->willReturn(null); // user no existeix
        $teacherRepository->method('find')->willReturn($teacher);
        $subjectRepository->method('find')->willReturn($subject);

        $userRepository->expects($this->once())->method('save');
        $teacherRepository->expects($this->once())->method('save');

        $handler = new AssignTeacherSubjectHandler(
            $userRepository,
            $teacherRepository,
            $subjectRepository
        );

        // Act
        $command = new AssignTeacherSubjectCommand('user-2', 'Dr. Jones', 'teacher-2', 'subject-2', 'Physics');
        $handler->handle($command);

        $this->assertTrue(true); // sense excepcions
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Crea asignatura cuando no existe')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_subject_not_found_creates_new_subject(): void
    {
        // Arrange: subject no existe.
        $user    = new User(new UserId('user-3'), 'Prof. Brown');
        $teacher = new Teacher(new TeacherId('teacher-3'), $user);

        $userRepository    = $this->createMock(UserRepository::class);
        $teacherRepository = $this->createMock(TeacherRepository::class);
        $subjectRepository = $this->createMock(SubjectRepository::class);

        $userRepository->method('find')->willReturn($user);
        $teacherRepository->method('find')->willReturn($teacher);
        $subjectRepository->method('find')->willReturn(null); // subject no existeix

        $subjectRepository->expects($this->once())->method('save');
        $teacherRepository->expects($this->once())->method('save');

        $handler = new AssignTeacherSubjectHandler(
            $userRepository,
            $teacherRepository,
            $subjectRepository
        );

        // Act
        $command = new AssignTeacherSubjectCommand('user-3', 'Prof. Brown', 'teacher-3', 'subject-3', 'History');
        $handler->handle($command);

        $this->assertTrue(true);
    }
}
