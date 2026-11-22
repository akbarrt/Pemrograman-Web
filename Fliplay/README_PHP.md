# Materi PHP — Prototipe Backend FlipPlay

Dokumen ini merangkum materi PHP pada daftar di modul dan menunjukkan penerapannya pada prototipe backend FlipPlay. Prototipe saat ini dijalankan melalui PHP CLI, menyimpan data selama proses berjalan, dan belum menggunakan database atau framework.

## 1. PHP dalam Pengembangan Aplikasi Web

PHP adalah bahasa pemrograman sisi server. Pada aplikasi web, server menjalankan kode PHP untuk memproses permintaan, berinteraksi dengan layanan atau database, lalu mengirimkan respons—umumnya HTML atau JSON—ke browser. PHP juga dapat dijalankan dari terminal (CLI), seperti prototipe FlipPlay.

Jalankan program dari folder proyek:

```bash
php index.php
```

### 1.1 Sintaks Dasar PHP

Kode PHP ditulis di antara tag `<?php` dan biasanya setiap pernyataan diakhiri titik koma. Deklarasi `strict_types` pada berkas PHP FlipPlay membantu menerapkan pemeriksaan tipe yang lebih ketat.

#### Variabel dan tipe data

Nama variabel diawali `$`. PHP memiliki tipe seperti `int`, `float`, `string`, `bool`, `array`, dan `null`.

```php
<?php
declare(strict_types=1);

$title = 'Langit Senja'; // string
$episodes = 12;          // int
$isAvailable = true;     // bool
```

Di FlipPlay, ID dan jumlah episode/chapter berupa integer, sedangkan judul dan kreator berupa string.

#### Kondisional

`if`, `elseif`, dan `else` menjalankan kode berdasarkan kondisi. `switch` cocok untuk memilih satu tindakan dari beberapa pilihan.

```php
if ($title === '') {
    echo "Judul wajib diisi.\n";
} else {
    echo "Judul: {$title}\n";
}
```

`index.php` menggunakan `if` untuk memvalidasi masukan dan `switch` untuk menjalankan pilihan menu.

#### Looping

`while` mengulang selama kondisinya benar, sedangkan `foreach` menelusuri elemen array.

```php
foreach ($library->getAllMedia() as $media) {
    echo $media->getTitle() . PHP_EOL;
}
```

Menu utama FlipPlay berada di dalam `while (true)` dan berakhir ketika pengguna memilih keluar.

#### Fungsi

Fungsi membungkus pekerjaan yang dapat digunakan kembali. Parameter dan nilai kembali dapat diberi tipe.

```php
function isValidTitle(string $title): bool
{
    return trim($title) !== '';
}
```

Contoh fungsi pada `index.php`: `readInput`, `readPositiveInteger`, `printMediaList`, `addMedia`, dan `showMediaDetails`.

#### Array dan fungsi bawaan

Array menyimpan kumpulan nilai. Fungsi bawaan seperti `array_filter`, `array_values`, `max`, `filter_var`, dan `in_array` membantu mengolah data tanpa menulis seluruh logika dari awal.

```php
$titles = ['Langit Senja', 'Jejak Bintang'];
$matchingTitles = array_filter(
    $titles,
    static fn (string $title): bool => stripos($title, 'bintang') !== false
);
```

`MediaLibrary` menyimpan media dalam array, lalu menggunakan `array_filter` untuk pencarian judul. `index.php` memakai `filter_var` untuk memvalidasi masukan angka.

### 1.2 PHP Prosedural dan Keterbatasannya

Gaya prosedural menyusun program sebagai urutan instruksi dan fungsi. Gaya ini mudah digunakan untuk program kecil, tetapi ketika fitur bertambah, data dan logika dapat tersebar, fungsi dapat menjadi terlalu besar, dan perubahan berisiko memengaruhi bagian lain.

FlipPlay menggunakan fungsi prosedural untuk alur menu CLI, tetapi model dan pengelolaan media dipisahkan ke class agar tanggung jawabnya lebih teratur. Untuk aplikasi lebih besar, pemisahan modul, pengujian, penyimpanan persisten, dan pola arsitektur yang konsisten menjadi penting.

## 2. Object-Oriented Programming (OOP) Menggunakan PHP

OOP mengelompokkan data dan perilaku ke dalam objek. Pendekatan ini membantu memodelkan entitas aplikasi dan membagi tanggung jawab antarbagian program.

### 2.1 Mengapa Membutuhkan OOP

Tanpa OOP, data media, validasi, dan operasi pencarian bisa tersebar di banyak fungsi. Dengan OOP, aturan yang berhubungan dapat ditempatkan pada class yang tepat. Pada FlipPlay, `Media` menjadi model dasar, `Anime` dan `Manga` mewakili jenis media, sedangkan `MediaLibrary` mengelola daftar media.

### 2.2 Class dan Object

Class adalah definisi atau cetak biru; object adalah instance yang dibuat dari class.

```php
$anime = new Anime(1, 'Langit Senja', 'Studio Flip', 12);
```

Baris tersebut membuat objek `Anime` dengan ID, judul, kreator, dan jumlah episode.

### 2.3 Property dan Method

Property menyimpan keadaan objek, sedangkan method mendefinisikan perilakunya. `Media` memiliki data seperti ID, judul, dan kreator serta method untuk membacanya. `Anime` menyediakan `getType()` dan `getDetails()`.

### 2.4 Constructor

Constructor `__construct()` berjalan saat objek dibuat. Constructor dapat menerima nilai awal dan memvalidasi nilai tersebut.

```php
public function __construct(int $id, string $title, string $creator)
{
    // Inisialisasi dan validasi data objek.
}
```

Constructor `Media` memeriksa ID, judul, dan kreator. Constructor `Anime` dan `Manga` meneruskan data umum ke constructor induk dan memvalidasi jumlah episode atau chapter.

### 2.5 Encapsulation dan Access Modifier

Enkapsulasi membatasi akses langsung ke keadaan internal objek. PHP menyediakan access modifier `public`, `protected`, dan `private`.

- `public`: dapat diakses dari luar class.
- `protected`: dapat diakses oleh class itu dan turunannya.
- `private`: hanya dapat diakses di dalam class yang mendeklarasikannya.

Property pada `Media` dan jumlah episode/chapter pada turunannya dibuat `private`. Pemanggil menggunakan method publik seperti `getTitle()` dan `getDetails()` untuk mengakses data yang diperlukan.

### 2.6 Inheritance

Inheritance memungkinkan class turunan mewarisi perilaku dan kontrak dari class induk. `Anime` dan `Manga` mewarisi `Media`, memanggil `parent::__construct()`, lalu mengimplementasikan method abstrak `getType()` dan `getDetails()`.

## 3. Mengorganisasi Kode pada PHP

### 3.1 Struktur Project

Prototipe menggunakan pemisahan berkas berdasarkan tanggung jawab:

```text
index.php
app/
├── Library/
│   └── MediaLibrary.php
├── Media/
│   ├── Anime.php
│   ├── Manga.php
│   └── Media.php
└── User/
    └── User.php
```

- `index.php`: entry point, menu CLI, validasi masukan, dan alur program.
- `app/Media/`: model media dan jenis-jenis turunannya.
- `app/Library/`: pengelolaan dan pencarian media.
- `app/User/`: data pengguna dan koleksinya.

Saat ini `index.php` memuat berkas menggunakan `require_once`. Pada aplikasi yang lebih besar, Composer dan autoload PSR-4 dapat mengurangi pemuatan berkas manual.

### 3.2 Namespace

Namespace mengelompokkan nama class dan menghindari benturan nama. Contoh yang digunakan:

```php
namespace FlipPlay\Media;
```

Class tersebut dapat digunakan dari namespace lain melalui `use`, misalnya `use FlipPlay\Media\Anime;` pada `index.php`.

### 3.3 Type Hinting dan Return Type

Type hinting menyatakan tipe parameter dan property; return type menyatakan tipe nilai yang dikembalikan method atau fungsi. Contoh: `findById(int $id): ?Media` menerima integer dan mengembalikan objek `Media` atau `null`.

FlipPlay menggunakan tipe pada parameter, property, dan nilai kembali, serta deklarasi `strict_types=1`. Tipe nullable seperti `?Media` menandakan nilai `null` juga diperbolehkan.

## 4. Perancangan Backend Engine Sederhana

### 4.1 Identifikasi Entitas Sistem

Entitas dan tanggung jawab utama prototipe:

| Entitas | Tanggung jawab |
|---|---|
| `Media` | Data umum media dan kontrak untuk jenis/detail media |
| `Anime` | Data khusus anime, yaitu jumlah episode |
| `Manga` | Data khusus manga, yaitu jumlah chapter |
| `MediaLibrary` | Menambah, menampilkan, dan mencari media berdasarkan ID atau judul |
| `User` | Menyimpan nama pengguna dan koleksi media |

### 4.2 Implementasi Prototype Backend Engine

Alur implementasi pada program:

1. `index.php` memuat class dan membuat `MediaLibrary` serta `User`.
2. Beberapa data contoh ditambahkan ke library.
3. Program menampilkan menu dan membaca pilihan pengguna melalui CLI.
4. Pilihan menu memanggil operasi untuk menambah, menampilkan, mencari, atau melihat detail media.
5. Pengguna dapat menambahkan media ke koleksi; ID duplikat dalam koleksi ditolak.
6. Data disimpan di memori selama program berjalan. Menutup dan menjalankan ulang program akan mengembalikan data contoh awal.

Untuk menjalankan prototipe, gunakan PHP 8.1 atau yang lebih baru:

```bash
php index.php
```

> Prototipe ini merupakan simulasi backend berbasis CLI, bukan endpoint web dan belum menyimpan data secara permanen.

## 5. Kesesuaian dengan Rubrik Penilaian

Berdasarkan implementasi saat ini, prototipe memenuhi ketentuan demo pada rubrik:

| No. | Ketentuan rubrik | Status | Lokasi penerapan |
|---|---|---|---|
| 1 | Minimal tiga class | Terpenuhi: terdapat lima class (`Media`, `Anime`, `Manga`, `MediaLibrary`, dan `User`). | `app/Media/Media.php`, `app/Media/Anime.php`, `app/Media/Manga.php`, `app/Library/MediaLibrary.php`, `app/User/User.php` |
| 2 | Menerapkan constructor (`__construct`) | Terpenuhi; constructor menginisialisasi dan memvalidasi data objek. | `app/Media/Media.php`, `app/Media/Anime.php`, `app/Media/Manga.php`, `app/User/User.php` |
| 3 | Memiliki property dan method | Terpenuhi; contohnya property media dan koleksi, serta method untuk mencari media dan mengelola koleksi. | `app/Media/Media.php`, `app/Library/MediaLibrary.php`, `app/User/User.php` |
| 4 | Menggunakan access modifier secara tepat | Terpenuhi; property internal menggunakan `private`, sedangkan operasi yang dibutuhkan pemanggil tersedia melalui method `public`. | `app/Media/Media.php`, `app/Media/Anime.php`, `app/Media/Manga.php`, `app/Library/MediaLibrary.php`, `app/User/User.php` |
| 5 | Inheritance sederhana atau struktur class rapi | Terpenuhi; `Anime` dan `Manga` mewarisi `Media`, dan class dipisahkan menurut tanggung jawab. | `app/Media/Anime.php`, `app/Media/Manga.php`, `app/Media/Media.php`, `app/Library/MediaLibrary.php`, `app/User/User.php` |
| 6 | Type hinting dan return type pada method | Terpenuhi; digunakan pada parameter dan nilai kembali, misalnya `findById(int $id): ?Media`. | Seluruh class pada folder `app/` |
| 7 | Menggunakan namespace untuk mengorganisasi class | Terpenuhi; namespace `FlipPlay\Media`, `FlipPlay\Library`, dan `FlipPlay\User` digunakan bersama deklarasi `use`. | `app/Media/Media.php`, `app/Media/Anime.php`, `app/Media/Manga.php`, `app/Library/MediaLibrary.php`, `app/User/User.php`, `index.php` |
| 8 | Memiliki file utama `index.php` sebagai entry point | Terpenuhi; file memuat class, membuat data awal, dan menjalankan menu simulasi. | `index.php` |

### Kesesuaian Alur Simulasi

| Proses yang diminta | Status | Lokasi penerapan |
|---|---|---|
| Menambahkan media ke library | Terpenuhi; menu 1 menjalankan `addMedia()` dan menyimpan objek melalui `MediaLibrary::addMedia()`. | `index.php`, `app/Library/MediaLibrary.php` |
| Menampilkan daftar media | Terpenuhi; menu 2 memanggil `getAllMedia()` dan `printMediaList()`. | `index.php`, `app/Library/MediaLibrary.php` |
| Mencari media berdasarkan judul | Terpenuhi; menu 3 menggunakan `findByTitle()`. | `index.php`, `app/Library/MediaLibrary.php` |
| Menampilkan informasi detail media | Terpenuhi; menu 4 mencari ID lalu menampilkan `getDetails()`. | `index.php`, `app/Media/Anime.php`, `app/Media/Manga.php` |
| Menampilkan koleksi media milik pengguna | Terpenuhi; menu 5 menambahkan media ke koleksi dan menu 6 menampilkan koleksi. | `index.php`, `app/User/User.php` |

**Kesimpulan:** berdasarkan poin pada rubrik di atas, struktur class, konsep OOP, dan alur simulasi yang diminta sudah diterapkan. Data prototipe hanya tersimpan di memori selama program berjalan.
