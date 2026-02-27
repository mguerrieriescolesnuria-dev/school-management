<?php

namespace Tests\Domain\Subject;

use PHPUnit\Framework\TestCase;
use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Asignatura')]
class SubjectTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Permite crear asignatura con nombre valido')]
    public function test_subject_can_be_created(): void
    {
        $subject = new Subject(SubjectId::generate(), 'Mathematics');

        $this->assertEquals('Mathematics', $subject->name());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('No permite nombre de asignatura vacio')]
    public function test_subject_name_cannot_be_empty(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Subject(SubjectId::generate(), ''); // ❌ regla de validació
    }
}
