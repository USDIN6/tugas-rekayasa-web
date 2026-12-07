# Checklist Pengumpulan Tugas Sebelum UAS

## Identitas
- Nama: Fithran Fuadi
- NIM: 251011700556
- Kelas: 03SIFM003
- Judul: Pengembangan Backend Company Profile Berbasis Laravel (Fuadi Tech Care)

## Status fitur wajib

| Fitur | Status |
| --- | --- |
| Login/Logout manual (session + hash + middleware) | Selesai |
| CRUD Artikel, Layanan, Galeri, Profil | Selesai |
| Modul Order & Transaksi (form publik + kelola admin) | Selesai |
| Report PDF (DomPDF) — laporan transaksi & layanan | Selesai, sudah diuji |
| Dashboard admin (ringkasan jumlah data) | Selesai |
| Validasi form (Laravel) | Selesai |
| Upload file/gambar | Selesai |

## Berkas yang harus dikumpulkan

- [x] Source code project (folder ini)
- [x] File database: `database/tugas_rekayasa_web.sql`
- [x] Lembar identitas: `LEMBAR-IDENTITAS-PENGUMPULAN.pdf`
- [x] Repo GitHub public: https://github.com/USDIN6/tugas-rekayasa-web
- [ ] Video screen recording (lihat urutan di bawah)
- [ ] Video diunggah ke Google Drive, akses "siapa saja yang punya link"
- [ ] Link Drive diisi di lembar identitas
- [x] Link Wasmer (bonus) diisi di lembar identitas: https://fuadi-tech-care.wasmer.app

## Urutan rekaman video

1. Buka halaman utama website
2. Buka halaman Order dan kirim satu order (opsional, menunjukkan form publik)
3. Login ke halaman admin
4. Tunjukkan dashboard (ringkasan jumlah data + order terbaru)
5. Tambah data (artikel atau layanan) + upload gambar
6. Ubah data
7. Hapus data
8. Buka menu laporan, klik cetak PDF
9. Logout

## Menjalankan project di lokal

1. Nyalakan **MySQL** dari Laragon (database `tugas_rekayasa_web`).
2. Jalankan:
   ```
   php artisan serve
   ```
3. Buka http://127.0.0.1:8000

Kalau ingin kembali memakai SQLite, salin `.env.sqlite.bak` menjadi `.env`.

## Deploy Wasmer (bonus)

Ikuti `DEPLOY-WASMER.md`.
