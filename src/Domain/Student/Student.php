<?php

namespace App\Domain\Student;

use App\Domain\User\User;
use App\Domain\Enrollment\Enrollment;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'students')]
class Student
{
    // ID del estudiante.
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    // Relacion 1:1 con User (identidad personal).
    #[ORM\OneToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    // Historial de matriculas del estudiante.
    #[ORM\OneToMany(
        mappedBy: 'student',
        targetEntity: Enrollment::class,
        cascade: ['persist'],
        orphanRemoval: true
    )]
    private iterable $enrollments;

    public function __construct(StudentId $id, User $user)
    {
        $this->id          = $id->value();
        $this->user        = $user;
        $this->enrollments = [];
    }

    public function id(): StudentId
    {
        return new StudentId($this->id);
    }

    public function user(): User
    {
        return $this->user;
    }

    public function enrollments(): iterable
    {
        return $this->enrollments;
    }

    public function addEnrollment(Enrollment $enrollment): void
    {
        // Mantiene la consistencia del agregado Student.
        $this->enrollments[] = $enrollment;
    }
}
