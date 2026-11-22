<?php

declare(strict_types=1);

use FlipPlay\Library\MediaLibrary;
use FlipPlay\Media\Anime;
use FlipPlay\Media\Manga;
use FlipPlay\Media\Media;
use FlipPlay\User\User;

require_once __DIR__ . '/app/Media/Media.php';
require_once __DIR__ . '/app/Media/Anime.php';
require_once __DIR__ . '/app/Media/Manga.php';
require_once __DIR__ . '/app/Library/MediaLibrary.php';
require_once __DIR__ . '/app/User/User.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "Jalankan simulasi ini melalui terminal dengan perintah: php index.php\n";
    exit(1);
}

function readInput(string $prompt): string
{
    echo $prompt;
    $input = fgets(STDIN);

    return $input === false ? '' : trim($input);
}

function readPositiveInteger(string $prompt): ?int
{
    $value = filter_var(readInput($prompt), FILTER_VALIDATE_INT);

    return $value !== false && $value > 0 ? $value : null;
}

/** @param list<Media> $media */
function printMediaList(array $media): void
{
    if ($media === []) {
        echo "Belum ada media yang ditemukan.\n";
        return;
    }

    foreach ($media as $item) {
        printf("[%d] %s — %s\n", $item->getId(), $item->getTitle(), $item->getType());
    }
}

function addMedia(MediaLibrary $library): void
{
    echo "\nJenis media:\n1. Anime\n2. Manga\n";
    $type = readInput('Pilih jenis: ');

    if (!in_array($type, ['1', '2'], true)) {
        echo "Jenis media tidak valid.\n";
        return;
    }

    $title = readInput('Judul: ');
    $creator = readInput('Kreator: ');
    $quantityLabel = $type === '1' ? 'Jumlah episode: ' : 'Jumlah chapter: ';
    $quantity = readPositiveInteger($quantityLabel);

    if ($title === '' || $creator === '' || $quantity === null) {
        echo "Data tidak valid. Judul, kreator, dan jumlah harus diisi dengan benar.\n";
        return;
    }

    $id = $library->getNextId();
    $media = $type === '1'
        ? new Anime($id, $title, $creator, $quantity)
        : new Manga($id, $title, $creator, $quantity);

    $library->addMedia($media);
    printf("Media \"%s\" berhasil ditambahkan dengan ID %d.\n", $title, $id);
}

function showMediaDetails(MediaLibrary $library): void
{
    $id = readPositiveInteger('Masukkan ID media: ');
    $media = $id === null ? null : $library->findById($id);

    if ($media === null) {
        echo "Media dengan ID tersebut tidak ditemukan.\n";
        return;
    }

    printf("[%d] %s\n%s\n", $media->getId(), $media->getTitle(), $media->getDetails());
}

$library = new MediaLibrary();
$library->addMedia(new Anime(1, 'Langit Senja', 'Studio Flip', 12));
$library->addMedia(new Manga(2, 'Petualang Kota', 'R. Akbar', 24));
$library->addMedia(new Anime(3, 'Jejak Bintang', 'Studio Cerita', 10));
$user = new User('Pengguna FlipPlay');

echo "=== Simulasi FlipPlay ===\n";

while (true) {
    echo "\n";
    echo "1. Tambahkan media ke library\n";
    echo "2. Tampilkan semua media\n";
    echo "3. Cari media berdasarkan judul\n";
    echo "4. Tampilkan detail media\n";
    echo "5. Tambahkan media ke koleksi pengguna\n";
    echo "6. Tampilkan koleksi pengguna\n";
    echo "0. Keluar\n";

    $choice = readInput('Pilih menu: ');

    if ($choice === '0' || $choice === '') {
        echo "Sampai jumpa di FlipPlay!\n";
        break;
    }

    switch ($choice) {
        case '1':
            addMedia($library);
            break;
        case '2':
            printMediaList($library->getAllMedia());
            break;
        case '3':
            printMediaList($library->findByTitle(readInput('Masukkan judul yang dicari: ')));
            break;
        case '4':
            showMediaDetails($library);
            break;
        case '5':
            $id = readPositiveInteger('Masukkan ID media yang ingin ditambahkan: ');
            $media = $id === null ? null : $library->findById($id);

            if ($media === null) {
                echo "Media dengan ID tersebut tidak ditemukan.\n";
            } elseif ($user->addToCollection($media)) {
                printf("\"%s\" ditambahkan ke koleksi %s.\n", $media->getTitle(), $user->getName());
            } else {
                echo "Media tersebut sudah ada di koleksi.\n";
            }
            break;
        case '6':
            echo "Koleksi {$user->getName()}:\n";
            printMediaList($user->getCollection());
            break;
        default:
            echo "Pilihan menu tidak valid. Silakan coba lagi.\n";
    }
}
