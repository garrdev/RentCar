# Rencana kerja RentCar

## Pembagian file

- `resources/views/` untuk halaman pelanggan dan admin.
- `app/Services/` untuk penghubung Laravel dan C++.
- `database/migrations/` untuk struktur tabel.
- `cpp/src/` untuk pengecekan bentrok (Bay), rekomendasi (anggota 2), biaya (anggota 3), dan denda (anggota 4).
- `cpp/cek.cpp` hanya untuk pengujian komunikasi.

## Hasil pemeriksaan

- Ketiga migrasi bawaan MySQL berstatus Ran.
- Build Vite berhasil. Di Chrome, tombol pada `/cek-tampilan` menampilkan “Bootstrap aktif.” dan warna latar sesuai `#eef5ff`.
- Git mengabaikan `.env`, dependensi, hasil build Vite dan executable C++.
- C++17 berhasil dijalankan melalui WSL dari PowerShell dan Laravel Tinker. Kedua pengujian menghasilkan `700000` (kode 0) untuk `350000 2` dan keluaran kosong (kode 2) untuk `350000 0`. Eksekusi langsung `cek.exe` di Windows sebelumnya diblokir.

## Uji komunikasi lewat WSL

Jalankan dari direktori proyek di PowerShell.

```powershell
wsl.exe --exec g++ -std=c++17 cpp/cek.cpp -o storage/app/cek-wsl
'350000 2' | wsl.exe --exec ./storage/app/cek-wsl
php artisan tinker
```

Di Tinker, ulangi dengan jumlah hari 0 untuk menguji validasi.

```php
$r = Illuminate\Support\Facades\Process::path(base_path())->input('350000 2')->run(['wsl.exe', '--exec', './storage/app/cek-wsl']);
dump($r->exitCode(), $r->output(), $r->errorOutput());
```

## Langkah berikutnya

Hubungkan cabang main ke repositori privat tim setelah alamatnya tersedia.
