<?php

namespace App\Domain\Subject;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'subjects')]
class Subject
{
    // ID de la asignatura.
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    // Nombre visible de la asignatura.
    #[ORM\Column(type: 'string')]
    private string $name;

    public function __construct(SubjectId $id, string $name)
    {
        // Invariante de dominio: nombre obligatorio.
        if ($name === '') {
            throw new \InvalidArgumentException('Subject name cannot be empty');
        }
        $this->id    = $id->value();
        $this->name  = $name;
    }

    public function id(): SubjectId
    {
        return new SubjectId($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }
}
