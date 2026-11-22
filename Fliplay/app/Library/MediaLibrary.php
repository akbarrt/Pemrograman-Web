<?php

declare(strict_types=1);

namespace FlipPlay\Library;

use FlipPlay\Media\Media;
use InvalidArgumentException;

final class MediaLibrary
{
    /** @var array<int, Media> */
    private array $media = [];

    public function addMedia(Media $media): void
    {
        $id = $media->getId();

        if (isset($this->media[$id])) {
            throw new InvalidArgumentException(sprintf('Media dengan ID %d sudah tersedia.', $id));
        }

        $this->media[$id] = $media;
    }

    /** @return list<Media> */
    public function getAllMedia(): array
    {
        return array_values($this->media);
    }

    /** @return list<Media> */
    public function findByTitle(string $query): array
    {
        $query = trim($query);

        if ($query === '') {
            return [];
        }

        return array_values(array_filter(
            $this->media,
            static fn (Media $media): bool => stripos($media->getTitle(), $query) !== false
        ));
    }

    public function findById(int $id): ?Media
    {
        return $this->media[$id] ?? null;
    }

    public function getNextId(): int
    {
        return $this->media === [] ? 1 : max(array_keys($this->media)) + 1;
    }
}
