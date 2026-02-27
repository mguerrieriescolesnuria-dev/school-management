<?php

use App\Domain\Book\Book;
use App\Domain\User\User;
use App\Domain\Book\BookId;
use App\Domain\User\UserId;
use PHPUnit\Framework\TestCase;
use App\Domain\Book\BookRepository;
use App\Domain\Loan\LoanRepository;
use App\Domain\User\UserRepository;
use App\Application\BorrowBook\BorrowBookHandler;
use App\Application\BorrowBook\BorrowBookCommand;




#[\PHPUnit\Framework\Attributes\TestDox('Caso de uso: Prestar libro')]
final class BorrowBookTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('Permite prestar libro a un usuario')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_user_can_borrow_a_book(): void
    {
        // Arrange
        $book = new Book(new BookId('book-1'), 'DDD in PHP');
        $user = new User(new UserId('user-1'), 'Alice');

        $bookRepository = $this->createMock(BookRepository::class);
        $userRepository = $this->createMock(UserRepository::class);
        $loanRepository = $this->createMock(LoanRepository::class);

        $bookRepository->method('find')->willReturn($book);
        $userRepository->method('find')->willReturn($user);

        $loanRepository->expects($this->once())->method('save');
        $bookRepository->expects($this->once())->method('save');
        $userRepository->expects($this->once())->method('save');

        $handler = new BorrowBookHandler(
            $bookRepository,
            $userRepository,
            $loanRepository
        );

        // Act
        $command = new BorrowBookCommand('book-1', 'user-1');

        $handler->handle($command);

        // Assert
        $this->assertTrue(true); // no exception thrown
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Lanza excepcion si el libro no existe')]
    #[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
    public function test_book_not_found_throws_exception(): void
    {
        // Arrange: libro inexistente.
        $bookRepository = $this->createMock(BookRepository::class);
        $userRepository = $this->createMock(UserRepository::class);
        $loanRepository = $this->createMock(LoanRepository::class);

        $bookRepository->method('find')->willReturn(null);

        $handler = new BorrowBookHandler(
            $bookRepository,
            $userRepository,
            $loanRepository
        );

        // Assert esperado
        $this->expectException(RuntimeException::class);

        // Act
        $handler->handle(new BorrowBookCommand('missing', 'user-1'));
    }
}
