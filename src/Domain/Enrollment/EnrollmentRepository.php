<?php

namespace App\Domain\Enrollment;

interface EnrollmentRepository
{
    public function save(Enrollment $enrollment): void;
}
