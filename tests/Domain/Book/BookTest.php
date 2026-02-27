<?php

namespace Tests\Domain\Book;

use PHPUnit\Framework\TestCase;

use App\Domain\Book\Book;
use App\Domain\Book\BookId;

#[\PHPUnit\Framework\Attributes\TestDox('Dominio: Libro')]
class BookTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\TestDox('El libro se puede prestar')]
    public function test_book_can_be_borrowed(): void
    {
        $book = new Book(BookId::generate(), 'DDD in PHP');
        $book->borrow();
        $this->assertFalse($book->isAvailable());
    }

    #[\PHPUnit\Framework\Attributes\TestDox('No permite prestar un libro ya prestado')]
    public function test_borrowing_an_already_borrowed_book_throws_exception(): void
    {
        $this->expectException(\DomainException::class);

        $book = new Book(
            BookId::generate(),
            'DDD in PHP'
        );

        $book->borrow();
        $book->borrow(); // ❌ regla de negoci
    }
}
