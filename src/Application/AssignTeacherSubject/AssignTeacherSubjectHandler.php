<?php

namespace App\Application\AssignTeacherSubject;

use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\UserRepository;
use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\Teacher\TeacherRepository;
use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;
use App\Domain\Subject\SubjectRepository;

final class AssignTeacherSubjectHandler
{
    public function __construct(
        // Repositorios inyectados para no acoplar la logica a Doctrine/DB concreta.
        private UserRepository    $userRepository,
        private TeacherRepository $teacherRepository,
        private SubjectRepository $subjectRepository
    ) {}

    public function handle(AssignTeacherSubjectCommand $command): void
    {
        // 1) Cargar/crear User.
        $userId = new UserId($command->userId);
        $user   = $this->userRepository->find($userId);

        if (!$user) {
            $user = new User($userId, $command->userName);
            $this->userRepository->save($user);
        }

        // 2) Cargar/crear Teacher.
        $teacherId = new TeacherId($command->teacherId);
        $teacher   = $this->teacherRepository->find($teacherId);

        if (!$teacher) {
            $teacher = new Teacher($teacherId, $user);
        }

        // 3) Cargar/crear Subject.
        $subjectId = new SubjectId($command->subjectId);
        $subject   = $this->subjectRepository->find($subjectId);

        if (!$subject) {
            $subject = new Subject($subjectId, $command->subjectName);
            $this->subjectRepository->save($subject);
        }

        // 4) Regla de negocio: asociar asignatura al profesor.
        $teacher->assignSubject($subject);

        // 5) Persistir cambios del agregado Teacher.
        $this->teacherRepository->save($teacher);
    }
}
