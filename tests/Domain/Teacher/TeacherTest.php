<?php

namespace Tests\Domain\Teacher;

use PHPUnit\Framework\TestCase;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Profesor')]
class TeacherTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('El profesor inicia sin asignatura')]
    public function test_teacher_has_no_subject_by_default(): void
    {
        $user    = new User(UserId::generate(), 'Dr. Smith');
        $teacher = new Teacher(TeacherId::generate(), $user);

        $this->assertFalse($teacher->hasSubject());
        $this->assertNull($teacher->subject());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Permite asignar asignatura al profesor')]
    public function test_teacher_can_be_assigned_a_subject(): void
    {
        $user    = new User(UserId::generate(), 'Dr. Smith');
        $teacher = new Teacher(TeacherId::generate(), $user);
        $subject = new Subject(SubjectId::generate(), 'Physics');

        $teacher->assignSubject($subject);

        $this->assertTrue($teacher->hasSubject());
        $this->assertEquals('Physics', $teacher->subject()->name());
    }
}
