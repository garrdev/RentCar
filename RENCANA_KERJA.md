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
- Kompilasi C++17 berhasil. Windows Device Guard memblokir eksekusi di PowerShell dan Tinker. Tinker mengembalikan `false` dan keluaran kosong.

## Langkah berikutnya

Setelah administrator mengizinkan program, ulangi pengujian halaman 6.
Masukan `350000 2` seharusnya menghasilkan `700000` di PowerShell dan Tinker.
Masukan `350000 0` seharusnya menghasilkan kode keluar 2 tanpa keluaran.
Hubungkan cabang main ke repositori privat tim setelah alamatnya tersedia.
