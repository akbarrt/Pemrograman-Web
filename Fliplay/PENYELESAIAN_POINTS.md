# Penyelesaian Poin Wajib — `vibe-grid.html`

Berkas ini memetakan masing-masing poin wajib tugas ke lokasi baris di file
`vibe-grid.html` (proyek FlipPlay, halaman The Vibe Grid yang mengambil data dari
`https://ghibli-api.vercel.app/api/films`).

---

## Daftar Poin dan Lokasi Kode

| No | Poin Wajib | Terpenuhi? | Lokasi di `vibe-grid.html` | Keterangan |
|---|---|:---:|---|---|
| 1 | Minimal **dua** event handling (klik, input, atau submit) | ✅ | Baris 244–247 (`input` pencarian)<br>Baris 250–266 (`click` tombol aura)<br>Baris 269–271 (`click` tombol Coba Lagi) | Terdapat 3 event: `input`, `click` (aura), dan `click` (retry). |
| 2 | Pengambilan data menggunakan **Fetch API** | ✅ | Baris 134 | `await fetch("https://ghibli-api.vercel.app/api/films")` dalam fungsi `ambilData()`. |
| 3 | Render data dalam bentuk **card, table, atau list** | ✅ | Baris 210–234 | Render sebagai **card** (`<article>` + gambar poster + judul + info + sinopsis + tautan detail) melalui `tampilkanGrid()`. |
| 4 | **Loading state** saat data sedang diambil | ✅ | Baris 64–67 (HTML), baris 129 & 159 (JS) | `<div id="loading-state">` ditampilkan saat fetch berjalan dan disembunyikan setelah selesai. |
| 5 | **Error message** jika pengambilan data gagal | ✅ | Baris 70–77 (HTML), baris 158–163 (JS) | `<div id="error-state">` ditampilkan saat `catch`, pesan error ditulis ke `#error-message`. |
| 6 | **Search atau filter** sederhana pada data yang ditampilkan | ✅ | Baris 181–188 (`filterData`), baris 244–247 (search input), baris 250–266 (aura filter) | Filter pencarian judul + filter aura berdasarkan `rt_score`. |
| 7 | Penggunaan **template literal** untuk tampilan dinamis | ✅ | Baris 212–234 | Kartu film disusun dengan template literal (backtick `` ` ``) di dalam `forEach`. |
| 8 | Minimal **satu** array method (`forEach`, `map`, `filter`, `find`, atau `reduce`) | ✅ | Baris 143 (`map`), baris 172 (`find`), baris 183 (`filter`), baris 210 (`forEach`) | Terdapat **empat** array method dalam proses pengolahan data. |

---

## Ringkasan Implementasi per Poin

### 1. Event Handling (minimal 2)
- **Input pencarian** (baris 244–247): memicu `tampilkanGrid()` setiap kali pengguna mengetik.
- **Klik tombol aura** (baris 250–266): mengubah `auraAktif` dan merender ulang grid.
- **Klik tombol Coba Lagi** (baris 269–271): memanggil `ambilData()` ulang.

### 2. Fetch API (baris 134)
```js
const response = await fetch("https://ghibli-api.vercel.app/api/films");
```

### 3. Render Card (baris 210–234)
Setiap film dirender sebagai `<article>` berisi poster (`<img>`), judul, skor, tahun, durasi, sinopsis, dan tautan detail.

### 4. Loading State (baris 129, 159)
```js
elLoading.style.display = "block";   // sebelum fetch
elLoading.style.display = "none";    // setelah fetch selesai
```

### 5. Error Message (baris 171–180)
```js
} catch (err) {
    elLoading.style.display = "none";
    elError.style.display = "block";

    if (err.name === "AbortError") {
        document.getElementById("error-message").textContent = "Permintaan melebihi waktu tunggu (timeout). Periksa koneksi internet Anda.";
    } else {
        document.getElementById("error-message").textContent = err.message;
    }
}
```
Tambahan penanganan **offline & timeout**:
- Baris 136–138: jika `navigator.onLine` bernilai `false`, langsung melempar error *"Anda sedang offline..."* tanpa menunggu fetch gagal.
- Baris 141–142 & 144–146: `AbortController` dengan timeout 10 detik, sehingga saat internet mati atau jaringan sangat lemah, permintaan akan dibatalkan dan error state akan muncul alih-alih loading selamanya.


### 6. Search & Filter (baris 181–188)
```js
return semuaData.filter(film => {
    const cocokSearch = film.judul.toLowerCase().includes(kataKunci.toLowerCase());
    const cocokAura = auraAktif === "semua" || getAura(film) === auraAktif;
    return cocokSearch && cocokAura;
});
```

### 7. Template Literal (baris 212–234)
```js
htmlKartu += `
<article class="...">
  <img src="${film.poster}" ... />
  <div class="p-3">
    <h2>${film.judul}</h2>
    ...
  </div>
</article>
`;
```

### 8. Array Method (baris 143, 172, 183, 210)
- `map()` — baris 143: mengubah data mentah API menjadi objek film yang diperlukan.
- `find()` — baris 172: menentukan aura dari `rt_score` film.
- `filter()` — baris 183: menyaring data berdasarkan pencarian + aura.
- `forEach()` — baris 210: membangun HTML kartu untuk setiap film.

---

## File yang Terlibat

- `vibe-grid.html` — halaman utama yang memenuhi semua poin di atas.
- `src/main.css` — variabel warna dan utilitas (sudah ada, tidak diubah untuk poin ini).
- `src/output.css` — hasil build Tailwind (sudah ada).

## Cara Menjalankan

1. Pastikan sudah menjalankan `npm install` (di folder proyek).
2. Build CSS: `npm run build:css`
3. Buka `vibe-grid.html` melalui **Live Server** (karena `fetch` membutuhkan HTTP, tidak bisa lewat `file://` karena CORS).
