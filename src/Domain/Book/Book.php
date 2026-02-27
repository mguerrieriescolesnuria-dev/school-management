<?php
namespace App\Domain\Book;


use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'books')]
final class Book
{
    // ID del libro.
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;


    // Titulo mostrado del libro.
    #[ORM\Column(type: 'string')]
    private string $title;

    // Estado de disponibilidad del libro.
    #[ORM\Column(type: 'boolean')]
    private bool $available = true;


    public function __construct(BookId $id, string $title)
    {
        $this->id = $id->value();
        $this->title = $title;
    }

    public function borrow(): void
    {
        // Regla de negocio: no prestar un libro que ya esta prestado.
        if (!$this->available) {
            throw new \DomainException('Book not available');
        }


        $this->available = false;
    }
    public function id(): BookId
    {
        return new BookId($this->id);
    }

    public function return(): void
    {
        // Al devolver, el libro vuelve a estar disponible.
        $this->available = true;
    }
    public function isAvailable(): bool
    {
        return $this->available;
    }   
}
