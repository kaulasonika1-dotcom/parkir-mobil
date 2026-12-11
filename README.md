# Kaula Auto — Sistem Pengelolaan Parkir Mobil di bengkel

Ujian Akhir Semester **Pemrograman Web 2** (SIF63004) · Tema nomor 2 · Laravel 12.

Aplikasi untuk mencatat kendaraan masuk, menghitung biaya saat keluar, mencetak struk, dan melihat riwayat transaksi. Tampilan hijau pinus dan emas, minimalis.

## Menjalankan

Prasyarat: PHP 8.2+, Composer.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000. Menjalankan pengujian: `php artisan test`.

## Pemenuhan ketentuan soal

| Ketentuan | Lokasi |
|---|---|
| Minimal 3 controller dan view | 4 controller di `app/Http/Controllers` (Dashboard, Masuk, Keluar, Riwayat); 5 view di `resources/views` |
| Percabangan, minimal 3 logika (if-then dan switch-case) | `app/Services/TarifService.php`: switch-case tarif per jenis, if-else tarif jam, if-elseif diskon, if denda; validasi plat ganda dan slot penuh di `MasukController` |
| Perulangan | `for`/`foreach` pembuatan slot, `while` pemisah hari penuh (`TarifService`), `foreach` rekap (`RiwayatController`), `@foreach` di view |
| Input, proses, output | Input: form kendaraan masuk. Proses: hitung tarif. Output: tabel, rincian biaya, struk |
| Bootstrap | Tidak dipakai; styling kustom di `public/css/style.css` |
| Git dan GitHub | Repository sudah punya riwayat commit. Lihat bagian di bawah |

## Mengunggah ke GitHub

```bash
git remote add origin https://github.com/USERNAME/parkir-mobil.git
git push -u origin main
```

## Aturan tarif

| Jenis | Jam pertama | Jam berikutnya | Maksimal per hari |
|---|---|---|---|
| Sedan | Rp 8.000 | Rp 5.000 | Rp 60.000 |
| SUV / MPV | Rp 10.000 | Rp 6.000 | Rp 75.000 |
| Premium | Rp 20.000 | Rp 12.000 | Rp 150.000 |

Durasi dibulatkan ke atas per jam. Member mendapat diskon 15%, non-member 5% untuk parkir 6 jam atau lebih. Tiket hilang dikenai denda Rp 50.000.
