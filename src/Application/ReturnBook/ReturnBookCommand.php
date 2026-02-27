<?php

namespace App\Application\ReturnBook;

final class ReturnBookCommand
{
    // DTO inmutable para devolver un libro por su identificador.
    public function __construct(
        public readonly string $bookId
    ) {}
}
