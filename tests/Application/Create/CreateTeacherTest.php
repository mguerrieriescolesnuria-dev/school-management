<?php

namespace Tests\Application;

use App\Application\CreateTeacher\CreateTeacherCommand;
use App\Application\CreateTeacher\CreateTeacherHandler;
use App\Domain\Teacher\TeacherRepository;
use App\Domain\User\UserRepository;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Crear profesor')]
final class CreateTeacherTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    #[\PHPUnit\Framework\Attributes\TestDox('Crea profesor y usuario si no existen')]
    public function test_create_teacher_creates_user_and_teacher_when_missing(): void
    {
        $userRepository = $this->createMock(UserRepository::class);
        $teacherRepository = $this->createMock(TeacherRepository::class);

        $userRepository->method('find')->willReturn(null);
        $teacherRepository->method('find')->willReturn(null);

        $userRepository->expects($this->once())->method('save');
        $teacherRepository->expects($this->once())->method('save');

        $handler = new CreateTeacherHandler($userRepository, $teacherRepository);
        $handler->handle(new CreateTeacherCommand('user-300', 'Nora', 'teacher-300'));

        $this->assertTrue(true);
    }
}
