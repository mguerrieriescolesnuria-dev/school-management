<?php

namespace App\Application\CreateSubject;

use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;
use App\Domain\Subject\SubjectRepository;

final class CreateSubjectHandler
{
    public function __construct(private SubjectRepository $subjectRepository) {}

    public function handle(CreateSubjectCommand $command): void
    {
        $subjectId = new SubjectId($command->subjectId);
        $subject = $this->subjectRepository->find($subjectId);
        if ($subject) {
            return;
        }

        $this->subjectRepository->save(new Subject($subjectId, $command->subjectName));
    }
}
