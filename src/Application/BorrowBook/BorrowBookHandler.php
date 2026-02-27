<?php
namespace App\Application\BorrowBook;


use App\Domain\Loan\Loan;
use App\Domain\Book\BookId;
use App\Domain\Loan\LoanId;
use App\Domain\User\UserId;
use App\Domain\Book\BookRepository;
use App\Domain\Loan\LoanRepository;
use App\Domain\User\UserRepository;
use App\Application\BorrowBook\BorrowBookCommand;


final class BorrowBookHandler
{
    public function __construct(
        // Dependencias por abstraccion para facilitar tests unitarios.
        private BookRepository $bookRepository,
        private UserRepository $userRepository,
        private LoanRepository $loanRepository
    ) {}


    public function handle(BorrowBookCommand $command): void
    {
        // 1) Validar existencia del libro.
        $book = $this->bookRepository->find(new BookId($command->bookId));
        if (!$book) {
            throw new \RuntimeException('Book not found');
        }


        // 2) Validar existencia del usuario.
        $user = $this->userRepository->find(new UserId($command->userId));
        if (!$user) {
            throw new \RuntimeException('User not found');
        }


        // 3) Regla de dominio: al prestar, el libro pasa a no disponible.
        $book->borrow();

        // 4) Crear la entidad Loan que representa el prestamo.
        $loan = new Loan(
            new LoanId(uniqid('loan_', true)),
            $book,
            $user,
            new \DateTimeImmutable()
        );


        // 5) Asociar el prestamo al usuario.
        $user->addLoan($loan);


        // 6) Persistir cambios.
        $this->loanRepository->save($loan);
        $this->bookRepository->save($book);
        $this->userRepository->save($user);
    }
}
