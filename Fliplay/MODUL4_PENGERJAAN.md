# Pengerjaan Modul 4 — Demo FlipPlay

Dokumen ini mencatat perubahan yang dikerjakan untuk demo Modul 4 pada proyek FlipPlay. Pengerjaan menggunakan tema FlipPlay dan mengambil data film Studio Ghibli. Dokumen ini bukan catatan codelab peminjaman buku.

`README.md` tidak diubah untuk kebutuhan demo ini. Penjelasan perubahan dan lokasi kode dipisahkan ke berkas Markdown baru ini.

## Ringkasan Pengerjaan

Demo Modul 4 mempraktikkan penggunaan JavaScript pada browser untuk:

- Menangani event pencarian dan klik.
- Mengambil data dari API dengan Fetch API.
- Menampilkan loading state dan error state.
- Merender data API menjadi kartu.
- Melakukan pencarian serta filter.
- Menggunakan template literal.
- Menggunakan array method JavaScript.

## File yang Digunakan

| File | Status | Perubahan |
|---|---|---|
| `vibe-grid.html` | Ditambah/diubah | Halaman demo The Vibe Grid dan seluruh logika Fetch API |
| `index.html` | Sudah terhubung | Memuat tautan navigasi menuju The Vibe Grid |
| `src/main.css` | Digunakan | Menyediakan token warna, animasi, dan utility tampilan |
| `src/output.css` | Dibuild ulang | CSS hasil Tailwind untuk halaman demo |
| `PENYELESAIAN_POINTS.md` | Sudah ada | Pemetaan poin wajib Modul 4 |

## Lokasi Perubahan di `vibe-grid.html`

### State dan elemen DOM

Bagian state berisi:

- `semuaData` untuk menyimpan data film.
- `auraAktif` untuk menyimpan filter skor yang dipilih.
- `kataKunci` untuk menyimpan teks pencarian.
- Referensi elemen loading, error, pencarian, grid, dan jumlah hasil.

Lokasi ini berada pada bagian konfigurasi dan state JavaScript halaman.

### Fetch API

Data diambil dari:

```text
https://ghibli-api.vercel.app/api/films
```

Fungsi `ambilData()` melakukan:

1. Menampilkan loading state.
2. Memeriksa status koneksi melalui `navigator.onLine`.
3. Membuat timeout melalui `AbortController`.
4. Menjalankan `fetch()`.
5. Memeriksa `response.ok`.
6. Mengonversi respons JSON.
7. Menjalankan `tampilkanGrid()` jika berhasil.
8. Menampilkan error state jika gagal.

### Transformasi data

Respons API diproses dengan `map()` pada fungsi `ambilData()`. Hanya data yang dibutuhkan halaman yang disimpan, seperti judul, poster, skor, tahun, durasi, sutradara, sinopsis, dan URL detail.

### Loading dan error state

- Loading ditampilkan saat pengambilan data dimulai.
- Error disembunyikan saat permintaan baru dimulai.
- Grid disembunyikan selama permintaan berlangsung.
- Pesan timeout ditampilkan untuk permintaan yang dibatalkan.
- Pesan offline ditampilkan jika perangkat tidak terhubung.
- Tombol Coba Lagi memanggil `ambilData()` kembali.

### Pencarian dan filter

Fitur pencarian dan filter berada pada:

- Event `input` pada kolom pencarian.
- Event `click` pada tombol filter aura.
- Fungsi `filterData()` untuk menggabungkan pencarian dan filter.
- Fungsi `getAura()` untuk mengelompokkan film berdasarkan skor `rt_score`.

Pembagian aura:

| Aura | Batas skor |
|---|---|
| Tinggi | 90 atau lebih |
| Menengah | 85 hingga 89 |
| Lembut | kurang dari 85 |
| Semua | Semua skor |

### Render kartu

Fungsi `tampilkanGrid()`:

- Menyaring data sesuai pencarian dan filter.
- Memperbarui jumlah hasil.
- Membuat kartu menggunakan template literal.
- Merender semua kartu menggunakan `forEach()`.
- Menampilkan pesan jika tidak ada hasil.

Setiap kartu berisi poster, judul, label jenis film, skor, tahun, durasi, sinopsis singkat, dan tautan detail.

## Pemenuhan Poin Modul 4

| Poin | Implementasi |
|---|---|
| Minimal dua event handling | Event `input` pencarian, `click` filter aura, dan `click` retry |
| Fetch API | Fungsi `ambilData()` |
| Render card/table/list | Grid kartu pada fungsi `tampilkanGrid()` |
| Loading state | Elemen `loading-state` dan pengaturan tampil/sembunyinya |
| Error message | Elemen `error-state` beserta pesan dari `catch` |
| Search/filter | Fungsi `filterData()` dan event pencarian/filter |
| Template literal | Penyusunan HTML kartu dalam backtick |
| Array method | `map()`, `find()`, `filter()`, dan `forEach()` |

Pemetaan nomor poin, fungsi, dan lokasi baris juga tersedia di [PENYELESAIAN_POINTS.md](./PENYELESAIAN_POINTS.md).

## Perubahan API Respons

Implementasi saat ini mendukung format:

```json
{
  "data": [...]
}
```

Kode juga dapat disiapkan untuk mendukung array langsung `[...]` jika API mengubah bentuk respons.

## Cara Menjalankan

1. Jalankan build CSS:

```bash
npm run build:css
```

2. Buka proyek melalui Live Server.
3. Buka `vibe-grid.html` atau pilih menu **Vibe Grid** pada halaman beranda.

Penggunaan Live Server direkomendasikan karena Fetch API sebaiknya dijalankan melalui HTTP/HTTPS, bukan melalui protokol `file://`.
