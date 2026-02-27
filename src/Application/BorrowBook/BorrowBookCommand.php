<?php

namespace App\Application\BorrowBook;

final class BorrowBookCommand
{
    // DTO inmutable del caso de uso de prestamo.
    public function __construct(
        public readonly string $bookId,
        public readonly string $userId
    ) {}
}
