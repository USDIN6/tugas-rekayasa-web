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
| Report PDF (DomPDF) | Selesai, sudah diuji |
| Dashboard admin (ringkasan jumlah data) | Selesai |
| Validasi form (Laravel) | Selesai |
| Upload file/gambar | Selesai |

## Berkas yang harus dikumpulkan

- [x] Source code project (folder ini)
- [x] File database: `database/tugas_rekayasa_web.sql`
- [x] Lembar identitas: `LEMBAR-IDENTITAS-PENGUMPULAN.pdf`
- [ ] Repo GitHub public: https://github.com/USDIN6/tugas-rekayasa-web
- [ ] Video screen recording (lihat urutan di bawah)
- [ ] Video diunggah ke Google Drive, akses "siapa saja yang punya link"
- [ ] Link Drive diisi di lembar identitas
- [ ] Link Wasmer (bonus) diisi di lembar identitas

## Urutan rekaman video

1. Buka halaman utama website
2. Login ke halaman admin
3. Tunjukkan dashboard (ringkasan jumlah data)
4. Tambah data (artikel atau layanan) + upload gambar
5. Ubah data
6. Hapus data
7. Buka menu laporan, klik cetak PDF
8. Logout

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
