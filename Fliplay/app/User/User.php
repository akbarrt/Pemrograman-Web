<?php

declare(strict_types=1);

namespace FlipPlay\User;

use FlipPlay\Media\Media;

final class User
{
    /** @var array<int, Media> */
    private array $collection = [];

    public function __construct(private string $name)
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException('Nama pengguna tidak boleh kosong.');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addToCollection(Media $media): bool
    {
        $id = $media->getId();

        if (isset($this->collection[$id])) {
            return false;
        }

        $this->collection[$id] = $media;

        return true;
    }

    /** @return list<Media> */
    public function getCollection(): array
    {
        return array_values($this->collection);
    }
}
