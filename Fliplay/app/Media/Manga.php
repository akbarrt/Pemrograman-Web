<?php

declare(strict_types=1);

namespace FlipPlay\Media;

final class Manga extends Media
{
    public function __construct(int $id, string $title, string $creator, private int $chapters)
    {
        parent::__construct($id, $title, $creator);

        if ($chapters < 1) {
            throw new \InvalidArgumentException('Jumlah chapter harus lebih besar dari 0.');
        }
    }

    public function getType(): string
    {
        return 'Manga';
    }

    public function getDetails(): string
    {
        return sprintf(
            '%s | Kreator: %s | Chapter: %d',
            $this->getType(),
            $this->getCreator(),
            $this->chapters
        );
    }
}
