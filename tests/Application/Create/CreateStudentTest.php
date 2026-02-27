<?php

namespace Tests\Application;

use App\Application\CreateStudent\CreateStudentCommand;
use App\Application\CreateStudent\CreateStudentHandler;
use App\Domain\Student\StudentRepository;
use App\Domain\User\UserRepository;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Crear estudiante')]
final class CreateStudentTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    #[\PHPUnit\Framework\Attributes\TestDox('Crea estudiante y usuario si no existen')]
    public function test_create_student_creates_user_and_student_when_missing(): void
    {
        $userRepository = $this->createMock(UserRepository::class);
        $studentRepository = $this->createMock(StudentRepository::class);

        $userRepository->method('find')->willReturn(null);
        $studentRepository->method('find')->willReturn(null);

        $userRepository->expects($this->once())->method('save');
        $studentRepository->expects($this->once())->method('save');

        $handler = new CreateStudentHandler($userRepository, $studentRepository);
        $handler->handle(new CreateStudentCommand('user-200', 'Lara', 'student-200'));

        $this->assertTrue(true);
    }
}
