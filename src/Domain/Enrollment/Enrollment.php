<?php

namespace App\Domain\Enrollment;

use App\Domain\Student\Student;
use App\Domain\Course\Course;
use App\Domain\Student\StudentId;
use App\Domain\Course\CourseId;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'enrollments')]
class Enrollment
{
    // ID de la matricula.
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    // Alumno matriculado.
    #[ORM\ManyToOne(targetEntity: Student::class, inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    private Student $student;

    // Curso en el que se matricula.
    #[ORM\ManyToOne(targetEntity: Course::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Course $course;

    // Fecha/hora de la matricula.
    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $enrolledAt;

    public function __construct(
        EnrollmentId $id,
        Student $student,
        Course $course,
        \DateTimeImmutable $enrolledAt
    ) {
        $this->id         = $id->value();
        $this->student    = $student;
        $this->course     = $course;
        $this->enrolledAt = $enrolledAt;
    }

    // Factory de dominio: encapsula la regla de matricular alumno en curso.
    public static function enroll(Student $student, Course $course): self
    {
        // Delega validacion de capacidad al agregado Course.
        $course->enroll();

        return new self(
            EnrollmentId::generate(),
            $student,
            $course,
            new \DateTimeImmutable()
        );
    }

    public function id(): EnrollmentId
    {
        return new EnrollmentId($this->id);
    }

    public function studentId(): StudentId
    {
        return $this->student->id();
    }

    public function courseId(): CourseId
    {
        return $this->course->id();
    }

    public function enrolledAt(): \DateTimeImmutable
    {
        return $this->enrolledAt;
    }
}
