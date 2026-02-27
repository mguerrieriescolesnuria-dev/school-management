<?php

namespace App\Application\CreateStudent;

use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Student\StudentRepository;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;

final class CreateStudentHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private StudentRepository $studentRepository
    ) {}

    public function handle(CreateStudentCommand $command): void
    {
        $userId = new UserId($command->userId);
        $user = $this->userRepository->find($userId);

        if (!$user) {
            $user = new User($userId, $command->userName);
            $this->userRepository->save($user);
        }

        $studentId = new StudentId($command->studentId);
        $student = $this->studentRepository->find($studentId);
        if ($student) {
            return;
        }

        $this->studentRepository->save(new Student($studentId, $user));
    }
}
