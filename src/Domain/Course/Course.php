<?php

namespace App\Domain\Course;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'courses')]
class Course
{
    // ID del curso.
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string')]
    private string $name;

    // Numero maximo de alumnos permitidos.
    #[ORM\Column(type: 'integer')]
    private int $capacity;

    // Numero actual de alumnos matriculados.
    #[ORM\Column(type: 'integer')]
    private int $enrolled = 0;

    public function __construct(CourseId $id, string $name, int $capacity)
    {
        // Invariantes del agregado Course.
        if ($name === '') {
            throw new \InvalidArgumentException('Course name cannot be empty');
        }
        if ($capacity <= 0) {
            throw new \InvalidArgumentException('Capacity must be greater than 0');
        }
        $this->id       = $id->value();
        $this->name     = $name;
        $this->capacity = $capacity;
    }

    public function id(): CourseId
    {
        return new CourseId($this->id);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function capacity(): int
    {
        return $this->capacity;
    }

    public function enrolled(): int
    {
        return $this->enrolled;
    }

    public function hasAvailableSeats(): bool
    {
        // Regla de capacidad: hay plaza solo si inscritos < capacidad.
        return $this->enrolled < $this->capacity;
    }

    public function enroll(): void
    {
        // Regla principal de negocio: no se puede superar la capacidad.
        if (!$this->hasAvailableSeats()) {
            throw new \DomainException('Course is full');
        }
        $this->enrolled++;
    }
}
