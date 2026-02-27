<?php

namespace App\Domain\Teacher;

use App\Domain\User\User;
use App\Domain\Subject\Subject;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'teachers')]
class Teacher
{
    // Identificador del agregado Teacher (UUID como string).
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    // Relacion 1:1 con User: un teacher representa un usuario del sistema.
    #[ORM\OneToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    // Relacion N:1 con Subject: varios teachers pueden pertenecer a una misma asignatura.
    #[ORM\ManyToOne(targetEntity: Subject::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Subject $subject = null;

    public function __construct(TeacherId $id, User $user)
    {
        $this->id   = $id->value();
        $this->user = $user;
    }

    public function id(): TeacherId
    {
        return new TeacherId($this->id);
    }

    public function user(): User
    {
        return $this->user;
    }

    public function subject(): ?Subject
    {
        return $this->subject;
    }

    public function assignSubject(Subject $subject): void
    {
        // Regla de dominio: asignar/actualizar la asignatura del profesor.
        $this->subject = $subject;
    }

    public function hasSubject(): bool
    {
        // Metodo de conveniencia para consultas del dominio y tests.
        return $this->subject !== null;
    }
}
