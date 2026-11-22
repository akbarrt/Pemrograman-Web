<?php

declare(strict_types=1);

namespace FlipPlay\Media;

final class Anime extends Media
{
    public function __construct(int $id, string $title, string $creator, private int $episodes)
    {
        parent::__construct($id, $title, $creator);

        if ($episodes < 1) {
            throw new \InvalidArgumentException('Jumlah episode harus lebih besar dari 0.');
        }
    }

    public function getType(): string
    {
        return 'Anime';
    }

    public function getDetails(): string
    {
        return sprintf(
            '%s | Kreator: %s | Episode: %d',
            $this->getType(),
            $this->getCreator(),
            $this->episodes
        );
    }
}
