<?php

namespace Tests\Application;

use App\Application\CreateSubject\CreateSubjectCommand;
use App\Application\CreateSubject\CreateSubjectHandler;
use App\Domain\Subject\SubjectRepository;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Crear asignatura')]
final class CreateSubjectTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    #[\PHPUnit\Framework\Attributes\TestDox('Crea asignatura cuando no existe')]
    public function test_create_subject_when_missing(): void
    {
        $subjectRepository = $this->createMock(SubjectRepository::class);

        $subjectRepository->method('find')->willReturn(null);
        $subjectRepository->expects($this->once())->method('save');

        $handler = new CreateSubjectHandler($subjectRepository);
        $handler->handle(new CreateSubjectCommand('subject-700', 'Historia'));

        $this->assertTrue(true);
    }
}
