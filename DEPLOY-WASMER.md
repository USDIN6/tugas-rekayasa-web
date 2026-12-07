# Deploy ke Wasmer Edge (bonus nilai)

Project ini sudah disiapkan untuk deploy ke Wasmer Edge: PHP 8.3 + MySQL terkelola + volume untuk file yang perlu ditulis.

## Yang sudah disiapkan di repo

| File | Fungsi |
| --- | --- |
| `wasmer.toml` | Paket PHP 8.3, mount project ke `/app`, jalankan `php -S localhost:8080` |
| `app.yaml` | Nama app, database MySQL, volume, environment production, health check |
| `deploy/php/php.ini` | Batas upload 20 MB, memory 256 MB, timezone Asia/Jakarta |
| `database/tugas_rekayasa_web.sql` | Dump database MySQL untuk dikumpulkan dan diimpor ke Wasmer |

## Langkah deploy

1. Ganti `owner` di `app.yaml` dengan username Wasmer (`wasmer whoami`).
2. Login CLI:
   ```
   wasmer login
   ```
3. Simpan APP_KEY sebagai secret (jangan taruh di `app.yaml` karena repo publik):
   ```
   wasmer app secrets create APP_KEY "base64:4U2hqNIEJoS9xQ30OA8UpOuBNx0ytbOq7BjhUPwsr/4="
   ```
4. Deploy:
   ```
   wasmer deploy
   ```
   Saat pertama kali deploy, Wasmer membuat database MySQL dan mengisi `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD`.
5. Impor data ke database Wasmer. Ambil kredensial:
   ```
   wasmer app database list --with-password
   ```
   Lalu:
   ```
   mysql -h <DB_HOST> -P <DB_PORT> -u <DB_USERNAME> -p <DB_NAME> < database/tugas_rekayasa_web.sql
   ```
   Alternatif tanpa CLI: buka **Go to DB Explorer** (Adminer) di dashboard app, lalu impor file `.sql` lewat menu Import.
6. Isi folder gambar di volume `uploads` (kalau kosong, foto contoh tidak muncul):
   ```
   wasmer app volume enable-s3
   wasmer app volume credentials
   rclone copy public/gambar edge-volume:/uploads
   ```
7. Buka URL app (`https://fuadi-tech-care.wasmer.app`) dan tes login, CRUD, upload, cetak PDF.

## Catatan teknis

- `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` memakai database karena filesystem app bersifat read-only.
- View Blade dikompilasi ke `/data/views` (volume `data`) supaya bisa ditulis.
- Upload gambar disimpan ke `public/gambar`, yang di-deploy dipetakan ke volume `uploads`.
- Log keluar ke stderr, bukan file, agar tidak gagal tulis.
- `config/database.php` memakai `DB_NAME` sebagai cadangan `DB_DATABASE` karena Wasmer mengirim `DB_NAME`.
