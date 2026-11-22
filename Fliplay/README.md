# README — FlipPlay

## Prototipe Backend PHP (CLI)

Prototipe ini mensimulasikan library media FlipPlay melalui terminal, tanpa database atau framework. Data contoh dan perubahan selama simulasi hanya disimpan di memori, sehingga kembali ke data awal saat program dijalankan ulang. Jalankan dari folder proyek:

```bash
php index.php
```

Menu simulasi menyediakan proses untuk:

1. Menambahkan anime atau manga ke library.
2. Menampilkan daftar media yang tersedia.
3. Mencari media berdasarkan judul.
4. Menampilkan detail media.
5. Menambahkan media ke koleksi pengguna dan menampilkan koleksinya.

### Penerapan OOP

- `Media` adalah class abstrak dengan property privat dan method abstrak.
- `Anime` dan `Manga` mewarisi `Media` serta menyediakan detail sesuai jenisnya.
- `MediaLibrary` mengelola media, pencarian judul, dan pencarian ID.
- `User` menyimpan koleksi media milik pengguna.
- Constructor, access modifier, namespace, parameter dan return type digunakan di class-class tersebut.
- `index.php` menjadi entry point untuk menjalankan simulasi di PHP CLI.

### Struktur file backend

```text
index.php
app/
├── Library/MediaLibrary.php
├── Media/
│   ├── Anime.php
│   ├── Manga.php
│   └── Media.php
└── User/User.php
```

Versi PHP yang digunakan saat implementasi: PHP 8.1 atau lebih baru.

## The Vibe Grid (situs web)

## File yang Ditambahkan / Dimodifikasi

| File | Status | Keterangan |
|------|--------|------------|
| `index.php` | BARU | Entry point simulasi backend PHP berbasis CLI |
| `app/Media/Media.php` | BARU | Class abstrak dasar untuk media |
| `app/Media/Anime.php` | BARU | Class Anime yang mewarisi Media |
| `app/Media/Manga.php` | BARU | Class Manga yang mewarisi Media |
| `app/Library/MediaLibrary.php` | BARU | Pengelolaan, pencarian, dan detail library |
| `app/User/User.php` | BARU | Pengelolaan koleksi media pengguna |
| `vibe-grid.html` | BARU | Halaman The Vibe Grid |
| `index.html` | DIMODIFIKASI | Ditambah link navigasi ke Vibe Grid |
| `src/main.css` | DIMODIFIKASI | Ditambah token warna dark + keyframe animasi |

---

## Fitur yang Diimplementasikan

### 1. Fetch API
Data anime diambil dari Jikan API v4 (Unofficial MyAnimeList API):
```
https://api.jikan.moe/v4/anime?limit=25&order_by=score&sort=desc&sfw=true
```

### 2. Render Card (Grid)
Setiap anime ditampilkan dalam bentuk kartu berisi:
- Poster anime
- Judul
- Tipe (TV, Movie, OVA)
- Skor
- Jumlah episode

### 3. Loading State
Muncul saat data sedang diambil dari API.
```html
<div id="loading-state" class="hidden ...">
```

### 4. Error State + Tombol Retry
Muncul jika fetch gagal (no internet, server error, dll).
```html
<div id="error-state" class="hidden ...">
```

### 5. Unified Search (Real-time)
Filter kartu berdasarkan judul saat user mengetik.

### 6. Aura-Based Discovery
Tiga tombol filter berdasarkan genre:
- High Energy → Action, Sports, Shounen (genre ID: 1, 30, 27)
- Melancholy   → Drama, Slice of Life, Romance (genre ID: 8, 36, 22)
- Binge Mode   → Mystery, Thriller, Psychological (genre ID: 7, 41, 40)

---

## Checklist Ketentuan Pengerjaan

| Ketentuan | Status | Di mana |
|-----------|--------|---------|
| Min. 2 event handling | OK | input (search), click (aura), click (retry) = 3 event |
| Fetch API | OK | fungsi ambilData() |
| Render data (card/table/list) | OK | fungsi tampilkanGrid() |
| Loading state | OK | elLoading.style.display |
| Error message jika gagal | OK | catch(err) + elError.style.display |
| Search / filter | OK | fungsi filterData() |
| Template literal | OK | htmlKartu += `...` di forEach |
| Min. 1 array method | OK | map(), filter(), find(), forEach() |

---

## Kemungkinan Modifikasi dari Pendamping

### A. Ubah URL / Parameter API

Lokasi di kode (baris ~117):
```js
const response = await fetch("https://api.jikan.moe/v4/anime?limit=25&order_by=score&sort=desc&sfw=true");
```

Kemungkinan modifikasi:
```js
// Ambil anime yang sedang tayang
fetch("https://api.jikan.moe/v4/seasons/now?limit=25")

// Ambil anime top all time
fetch("https://api.jikan.moe/v4/top/anime?limit=25")

// Ubah jumlah data (limit)
fetch("https://api.jikan.moe/v4/anime?limit=10&...")
```

---

### B. Ubah Genre di Tiap Aura

Lokasi di kode (baris ~99):
```js
const AURA_GENRE = {
    "high-energy": [1, 30, 27],
    "melancholy":  [8, 36, 22],
    "binge-mode":  [7, 41, 40],
};
```

Kemungkinan modifikasi:
```js
// Tambah genre Fantasy(10) ke High Energy
"high-energy": [1, 30, 27, 10],

// Ubah Melancholy menjadi lebih sad
"melancholy": [8, 36],

// Ganti Binge Mode ke genre lain
"binge-mode": [7, 41, 40, 37], // tambah Horror(37)
```

---

### C. Tambah Aura Baru

Di bagian AURA_GENRE, tambahkan:
```js
const AURA_GENRE = {
    "high-energy": [1, 30, 27],
    "melancholy":  [8, 36, 22],
    "binge-mode":  [7, 41, 40],
    "comedy":      [4],           // TAMBAHAN BARU
};
```

Lalu tambahkan tombol HTML:
```html
<button class="aura-btn ..." data-aura="comedy">😂 Comedy</button>
```

---

### D. Ubah Array Method

Pendamping mungkin minta ganti forEach ke for...of atau sebaliknya:

```js
// Versi forEach (saat ini):
data.forEach(anime => {
    htmlKartu += `...`;
});

// Versi for...of:
for (const anime of data) {
    htmlKartu += `...`;
}

// Versi map + join (alternatif lain):
elGrid.innerHTML = data.map(anime => `...`).join("");
```

---

### E. Ubah Tampilan Kartu (Template Literal)

Lokasi fungsi renderCard (baris ~190):
```js
htmlKartu += `
    <article class="...">
        <img src="${anime.poster}" .../>
        ...
    </article>
`;
```

Kemungkinan modifikasi:
```js
// Tambah tahun tayang
`<p>${anime.tahun || 'N/A'}</p>`

// Tambah sinopsis (perlu ambil dari API)
`<p>${anime.sinopsis}</p>`

// Tambah link ke MyAnimeList
`<a href="https://myanimelist.net/anime/${anime.id}" target="_blank">Lihat di MAL</a>`
```

---

### F. Ubah Event Handling

Kemungkinan pendamping minta tambah event submit:
```js
// Tambah form dan event submit
document.getElementById("search-form").addEventListener("submit", function(e) {
    e.preventDefault();
    kataKunci = document.getElementById("search-input").value;
    tampilkanGrid();
});
```

Atau minta event keyup daripada input:
```js
// Ganti "input" ke "keyup":
elSearch.addEventListener("keyup", function () {
    kataKunci = this.value;
    tampilkanGrid();
});
```

---

### G. Tambah Fitur Reduce

Jika diminta gunakan reduce:
```js
// Hitung total episode semua anime yang tampil
const totalEpisode = semuaData.reduce((total, anime) => {
    return total + (anime.episode || 0);
}, 0);
console.log("Total episode:", totalEpisode);
```

---

### H. Ubah Tampilan Grid ke Tabel / List

Jika diminta tampilkan sebagai tabel:
```html
<!-- Ganti div#anime-grid ke tabel -->
<table id="anime-grid" class="w-full text-sm">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Skor</th>
            <th>Episode</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
```

```js
// Di tampilkanGrid(), ganti htmlKartu ke row tabel:
htmlKartu += `
    <tr>
        <td>${anime.judul}</td>
        <td>${anime.skor}</td>
        <td>${anime.episode}</td>
    </tr>
`;
```

---

## Struktur File

```
Fliplay/
├── index.php           <- Entry point simulasi backend PHP CLI
├── app/                <- Class PHP dengan namespace FlipPlay
├── index.html          <- Halaman utama (dimodifikasi, ada link ke Vibe Grid)
├── vibe-grid.html      <- BARU - Halaman The Vibe Grid
├── README.md           <- File ini
├── src/
│   ├── main.css        <- Dimodifikasi (token warna dark + keyframe)
│   └── output.css      <- Di-generate otomatis oleh Tailwind CLI
└── package.json        <- Tidak diubah
```

---

## Cara Jalankan

```bash
# Build CSS (wajib setelah edit main.css)
npm run build:css

# Buka via Live Server (WAJIB agar fetch API tidak terkena CORS error)
# 1. Install ekstensi "Live Server" di VS Code
# 2. Klik kanan vibe-grid.html → "Open with Live Server"
# 3. Atau jalankan: npx live-server
```
> **Penting:** Jika membuka `vibe-grid.html` langsung lewat klik kanan → Open with browser (protokol `file://`), browser akan menolak `fetch` ke Ghibli API karena pembatasan **CORS**. Muncul pesan `Failed to fetch` di konsol dan halaman menampilkan Error State. Gunakan Live Server agar berjalan normal.

## Troubleshooting "Failed to fetch"

| Gejala | Penyebab | Solusi |
|--------|----------|--------|
| `Failed to fetch` di konsol | File dibuka via `file://`, browser blokir CORS | Buka via Live Server (http://localhost) |
| `Respons server tidak OK: 429` | Terlalu sering memuat (rate limit) | Tunggu ~1 menit, klik "Coba Lagi" |
| `Respons server tidak OK: 4xx/5xx` | Ghibli API sedang down/maintenance | Klik "Coba Lagi" setelah beberapa saat |
| Tidak ada data muncul | Koneksi internet tidak stabil | Periksa internet, coba Lagi |

*Tugas Pemrograman Web - Semester 5 - FlipPlay Project*
