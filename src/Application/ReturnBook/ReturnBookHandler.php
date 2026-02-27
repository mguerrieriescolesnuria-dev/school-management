<?php

namespace App\Application\ReturnBook;

use App\Domain\Book\BookId;
use App\Domain\Book\BookRepository;

final class ReturnBookHandler
{
    public function __construct(
        // Dependencia por interfaz para desacoplar la logica de la base de datos.
        private BookRepository $bookRepository
    ) {}


    public function handle(ReturnBookCommand $command): void
    {
        // 1) Buscar libro por ID.
        $book = $this->bookRepository->find(new BookId($command->bookId));


        // 2) Regla de aplicacion: si no existe, se corta el caso de uso.
        if (!$book) {
            throw new \RuntimeException('Book not found');
        }

        // 3) Regla de dominio: volver a disponible.
        $book->return();

        // 4) Persistir estado actualizado.
        $this->bookRepository->save($book);
    }
}
