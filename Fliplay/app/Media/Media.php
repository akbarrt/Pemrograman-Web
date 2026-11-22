<?php

declare(strict_types=1);

namespace FlipPlay\Media;

abstract class Media
{
    public function __construct(
        private int $id,
        private string $title,
        private string $creator
    ) {
        if ($id < 1) {
            throw new \InvalidArgumentException('ID media harus lebih besar dari 0.');
        }

        if (trim($title) === '' || trim($creator) === '') {
            throw new \InvalidArgumentException('Judul dan kreator media tidak boleh kosong.');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }

    abstract public function getType(): string;

    abstract public function getDetails(): string;
}
