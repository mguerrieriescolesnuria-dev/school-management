<?php

namespace App\Application\CreateTeacher;

use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\Teacher\TeacherRepository;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;

final class CreateTeacherHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private TeacherRepository $teacherRepository
    ) {}

    public function handle(CreateTeacherCommand $command): void
    {
        $userId = new UserId($command->userId);
        $user = $this->userRepository->find($userId);

        if (!$user) {
            $user = new User($userId, $command->userName);
            $this->userRepository->save($user);
        }

        $teacherId = new TeacherId($command->teacherId);
        $teacher = $this->teacherRepository->find($teacherId);
        if ($teacher) {
            return;
        }

        $this->teacherRepository->save(new Teacher($teacherId, $user));
    }
}
