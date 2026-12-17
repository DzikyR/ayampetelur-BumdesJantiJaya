# Panduan Deploy ke Server

Panduan memasang **Web Tur Ayam Petelur** (Laravel 13, PHP 8.3, MySQL) ke server hosting, misalnya di subdomain `https://ayam-jantijaya.tsu.ac.id`.

Ada dua jalur. Pilih sesuai akses yang diberikan pengelola hosting:

| Jalur | Cocok bila | Yang dipakai |
|---|---|---|
| **A. Dengan terminal (SSH)** | VPS, atau cPanel yang punya menu **Terminal** | Upload kode, lalu jalankan `composer` dan `php artisan` di server |
| **B. Tanpa terminal** | Hanya ada **File Manager** dan **phpMyAdmin** | Semua disiapkan di laptop, lalu file dan database diunggah |

Bagian 1, 2, dan 5 dikerjakan untuk kedua jalur.

---

## 1. Yang perlu ditanyakan ke pengelola hosting kampus

- [ ] **Versi PHP 8.3 atau lebih baru.** Laravel 13 tidak bisa berjalan di PHP 8.2 ke bawah.
- [ ] **Ekstensi PHP** aktif: `gd` (dengan dukungan WebP), `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `xml`, `ctype`, `exif` (opsional, untuk memutar foto HP otomatis).
- [ ] **Database MySQL / MariaDB**: nama database, username, password, dan host (biasanya `localhost`).
- [ ] **Subdomain** dengan *document root* yang bisa diarahkan ke folder **`public/`** aplikasi (lihat bagian 6).
- [ ] **HTTPS / SSL** aktif (wajib: fitur offline, tombol "Bagikan lewat aplikasi lain", dan keamanan login hanya berjalan di HTTPS).
- [ ] Akses **SSH/Terminal** (jalur A) atau minimal **File Manager + phpMyAdmin** (jalur B).
- [ ] Batas PHP yang disarankan (ubah lewat *MultiPHP INI Editor* / *Select PHP Version* di cPanel):

  | Setelan | Minimal | Keterangan |
  |---|---|---|
  | `memory_limit` | `256M` | untuk memproses foto |
  | `upload_max_filesize` | `16M` | per file |
  | `post_max_size` | `64M` | total sekali unggah (maks. 10 foto) |
  | `max_execution_time` | `60` | |

  Foto dan logo sudah otomatis diperkecil di browser sebelum dikirim, jadi angka di atas hanya cadangan.

Aplikasi ini **tidak memerlukan** Node.js, cron job, maupun queue worker.

---

## 2. Persiapan di laptop

### 2.1 Pastikan aplikasi sehat

Buka **Terminal Laragon** (tombol *Terminal* di Laragon) di folder proyek:

```bash
php artisan test
```

Semua tes harus lolos.

### 2.2 Tentukan data awal di server

| Pilihan | Hasil | Cara |
|---|---|---|
| **Bawa data dari laptop** (disarankan bila sudah mengisi logo, kontak, foto, dan akun admin di laptop) | Server sama persis dengan laptop | Ekspor database (2.3) dan ikut unggah folder `public/uploads/foto` |
| **Mulai dari konten awal** (hanya jalur A) | Konten contoh bawaan + 6 foto lapangan | Jalankan `php artisan migrate --seed` di server |

> Jalur B **harus** memakai "Bawa data dari laptop", karena tanpa terminal perintah `artisan` tidak bisa dijalankan di server.

### 2.3 Ekspor database (bila membawa data dari laptop)

Di Terminal Laragon:

```bash
mysqldump -u root --single-transaction --no-tablespaces --default-character-set=utf8mb4 --result-file=web_ayam_petelur.sql web_ayam_petelur
```

(Pakai `--result-file`, bukan tanda `>`: di PowerShell, `>` menyimpan file dalam UTF-16 sehingga gagal diimpor.)

Atau lewat Laragon → **Database** (HeidiSQL) → klik kanan database `web_ayam_petelur` → **Export database as SQL** → centang *Create tables* dan *Insert data*.

Simpan file `web_ayam_petelur.sql`. **Jangan** taruh di dalam folder `public/`.

### 2.4 Buat salinan bersih untuk diunggah

Jalankan di **PowerShell** (bukan di dalam folder proyek). Perintah ini menyalin proyek ke `C:\deploy\web-ayam-petelur` tanpa file rahasia dan file pengembangan:

```powershell
robocopy C:\laragon\www\web-ayam-petelur C:\deploy\web-ayam-petelur /E `
  /XD vendor node_modules tests .github .idea .vscode .phpunit.cache `
  /XF .env akun.md *.log database.sqlite .phpunit.result.cache *.sql
```

Lalu buang atribut *read-only* Windows (bila tidak, PHP menganggap folder tidak bisa ditulis) dan bersihkan cache lokal di salinan tersebut:

```powershell
cd C:\deploy\web-ayam-petelur
Get-ChildItem . -Recurse -Force | ForEach-Object { $_.Attributes = $_.Attributes -band -bnot [IO.FileAttributes]::ReadOnly }
Remove-Item bootstrap\cache\*.php, storage\framework\views\*.php, storage\framework\sessions\*, storage\framework\cache\data\* -Recurse -Force -ErrorAction SilentlyContinue
```

- **Mulai dari konten awal:** kosongkan juga `public\uploads\foto` kecuali file `.gitkeep`.
- **Jalur B saja:** pasang dependensi produksi di salinan ini (folder `vendor/` ikut diunggah):

  ```powershell
  $env:Path = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;" + $env:Path
  composer install --no-dev --optimize-autoloader
  ```

Kompres folder `C:\deploy\web-ayam-petelur` menjadi **`web-ayam-petelur.zip`** (klik kanan → *Compress to ZIP file*).

> **Jangan pernah mengunggah** `.env` laptop, `akun.md`, atau file `.sql` ke folder yang bisa diakses publik.

---

## 3. Jalur A: dengan terminal (SSH / Terminal cPanel)

1. Unggah `web-ayam-petelur.zip` ke folder **di luar** `public_html`, misalnya `/home/USER/web-ayam-petelur`, lalu ekstrak.
2. Masuk terminal, lalu:

   ```bash
   cd ~/web-ayam-petelur
   php -v                                   # pastikan 8.3 atau lebih baru
   chmod -R 775 storage bootstrap/cache public/uploads/foto
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   nano .env                                # isi sesuai bagian 5
   ```

   > Jika perintah `php` di hosting masih versi lama, coba `php8.3` atau `/opt/cpanel/ea-php83/root/usr/bin/php`, dan `composer` jadi `php8.3 $(which composer)`.

3. Isi database:

   - **Mulai dari konten awal:**

     ```bash
     php artisan migrate --force --seed
     php artisan tur:admin email@tsu.ac.id --nama="Nama Pengelola"
     ```

     `--seed` **hanya sekali** di awal. Bila dijalankan lagi, konten contoh akan terduplikasi.

   - **Bawa data dari laptop:** impor `web_ayam_petelur.sql` lewat phpMyAdmin (lihat langkah B.3), lalu:

     ```bash
     php artisan migrate --force             # aman: hanya menjalankan migrasi yang belum ada
     ```

4. Cache produksi (mempercepat aplikasi):

   ```bash
   php artisan optimize
   ```

5. Arahkan *document root* subdomain ke `~/web-ayam-petelur/public` (bagian 6), aktifkan HTTPS, lalu lanjut ke **bagian 8 (cek setelah deploy)**.

---

## 4. Jalur B: tanpa terminal (File Manager + phpMyAdmin)

**B.1 Buat database.** cPanel → *MySQL Databases*: buat database dan user, beri user **ALL PRIVILEGES** ke database tersebut. Catat nama database, user, dan password.

**B.2 Unggah aplikasi.** Lewat *File Manager*, unggah `web-ayam-petelur.zip` (yang sudah berisi `vendor/`) ke `/home/USER/` lalu **Extract**. Hasilnya folder `/home/USER/web-ayam-petelur`.

**B.3 Impor database.** cPanel → *phpMyAdmin* → pilih database dari B.1 → tab **Import** → pilih `web_ayam_petelur.sql` → **Go**. Setelah selesai, buka tab **SQL** dan jalankan:

```sql
TRUNCATE TABLE sessions;
TRUNCATE TABLE cache;
TRUNCATE TABLE cache_locks;
```

(Menghapus sesi login dan cache dari laptop.)

**B.4 Buat `.env`.** Di laptop, buat kunci aplikasi baru:

```bash
php artisan key:generate --show
```

Salin hasilnya (diawali `base64:`). Di File Manager, salin `.env.example` menjadi `.env` di folder `web-ayam-petelur`, lalu **Edit** dan isi sesuai **bagian 5**, termasuk `APP_KEY` tadi.

**B.5 Izin folder.** Di File Manager, klik kanan → *Change Permissions* → **775** untuk folder `storage`, `bootstrap/cache`, dan `public/uploads/foto` (centang *recurse* bila ada).

**B.6 Document root dan HTTPS.** Lihat bagian 6, lalu lanjut ke **bagian 8**.

---

## 5. Isi `.env` di server

```dotenv
APP_NAME="Tur Ayam Petelur"
APP_ENV=production
APP_KEY=base64:........            # dari key:generate, JANGAN pakai kunci laptop
APP_DEBUG=false                     # WAJIB false di server
APP_URL=https://jantijaya.tsu.ac.id

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_STACK=daily                     # log harian, tidak membengkak
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=localhost                   # sesuai info hosting
DB_PORT=3306
DB_DATABASE=namadb_dari_hosting
DB_USERNAME=userdb_dari_hosting
DB_PASSWORD="password_database"     # pakai tanda kutip bila ada karakter khusus

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true          # cookie login hanya lewat HTTPS
CACHE_STORE=file
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MAIL_MAILER=log
```

Bagian lain boleh dibiarkan seperti di `.env.example`.

Setiap kali `.env` diubah di server yang sudah menjalankan `php artisan optimize`, jalankan lagi `php artisan optimize`. Tanpa terminal: hapus file `bootstrap/cache/config.php` bila ada.

---

## 6. Mengarahkan document root ke `public/`

Hanya folder `public/` yang boleh bisa diakses dari internet. File `.env`, kode, dan database **tidak boleh** bisa dibuka lewat browser.

**Cara 1 (disarankan): subdomain langsung ke `public/`.** cPanel → *Domains* / *Subdomains* → `jantijaya.tsu.ac.id` → *Document Root*: `web-ayam-petelur/public`.

**Cara 2: document root tidak bisa diubah (terkunci di `public_html`).** Pilih salah satu:

- *Symlink* (butuh terminal):

  ```bash
  mv ~/public_html ~/public_html.lama
  ln -s ~/web-ayam-petelur/public ~/public_html
  ```

- *Tanpa terminal*: pindahkan **isi** folder `web-ayam-petelur/public/` (termasuk `.htaccess`, `sw.js`, folder `uploads`) ke `public_html/`, lalu ubah `public_html/index.php` menjadi:

  ```php
  <?php

  use Illuminate\Foundation\Application;
  use Illuminate\Http\Request;

  define('LARAVEL_START', microtime(true));

  $aplikasi = __DIR__.'/../web-ayam-petelur';

  if (file_exists($maintenance = $aplikasi.'/storage/framework/maintenance.php')) {
      require $maintenance;
  }

  require $aplikasi.'/vendor/autoload.php';

  /** @var Application $app */
  $app = require_once $aplikasi.'/bootstrap/app.php';
  $app->usePublicPath(__DIR__);   // foto & logo disimpan ke public_html/uploads/foto

  $app->handleRequest(Request::capture());
  ```

  Dengan cara ini, saat memperbarui aplikasi nanti, file di `public/` harus disalin ulang ke `public_html/` (kecuali `index.php` dan folder `uploads`).

**Server Nginx (VPS).** `root /var/www/web-ayam-petelur/public;`, `location / { try_files $uri $uri/ /index.php?$query_string; }`, dan aktifkan `gzip on; gzip_types text/html application/json image/svg+xml text/css application/javascript;`. File `.htaccess` hanya berlaku untuk Apache/LiteSpeed.

---

## 7. HTTPS

- Aktifkan SSL lewat cPanel → *SSL/TLS Status* → **Run AutoSSL**, atau minta pengelola hosting kampus.
- Pastikan `http://` otomatis dialihkan ke `https://` (cPanel → *Domains* → **Force HTTPS Redirect**).
- Bila server berada di belakang *reverse proxy* / Cloudflare dan gambar atau QR code masih memakai `http://`, lihat **bagian 11**.

---

## 8. Cek setelah deploy

Buka di HP **dan** laptop:

- [ ] `https://jantijaya.tsu.ac.id/`: halaman tur tampil, logo TSU & BUMDes di header, foto muncul saat digulir.
- [ ] `https://jantijaya.tsu.ac.id/data` dan `/data.json`: tampil.
- [ ] `https://jantijaya.tsu.ac.id/.env`: **harus 404 / tidak ditemukan**. Bila isinya tampil, *document root* salah (bagian 6), perbaiki segera.
- [ ] `https://jantijaya.tsu.ac.id/admin/masuk`: bisa login.
- [ ] **Segera ganti kata sandi admin** (menu *Pengelola*), terutama bila data dibawa dari laptop. Jangan pakai kata sandi yang ada di `akun.md`.
- [ ] Ubah satu isian di *Pengaturan*, simpan, lalu buka halaman tur: perubahan langsung tampil.
- [ ] Unggah satu foto di menu *Foto*: muncul pratinjau, bisa di-crop, dan tersimpan.
- [ ] Tombol **Bagikan halaman ini**: QR code berisi alamat `jantijaya.tsu.ac.id`, tombol WhatsApp membuka pesan, dan di HP muncul **Bagikan lewat aplikasi lain**.
- [ ] Mode offline: buka halaman tur sekali, nyalakan mode pesawat, buka lagi. Halaman tetap tampil dengan tulisan "Halaman tersimpan di HP Anda".

---

## 9. QR code untuk leaflet / ditempel di kandang

1. Buka **situs produksi** (`https://jantijaya.tsu.ac.id`), **bukan** dari laptop. QR mengikuti alamat situs tempat halaman dibuka.
2. **Bagikan halaman ini** → **Unduh QR code (untuk dicetak)**. Hasilnya PNG 1024×1024 px.
3. Cetak minimal **3 × 3 cm**, dengan ruang putih di sekelilingnya. Uji pindai dengan beberapa HP sebelum dicetak banyak.

Bila alamat situs berubah, QR lama tidak berlaku. Cetak ulang dengan cara yang sama.

---

## 10. Memperbarui aplikasi (deploy versi baru)

1. **Backup dulu** (bagian 12).
2. Di laptop: `php artisan test`, lalu buat salinan bersih seperti **2.4**, tanpa `public/uploads/foto` agar foto di server tidak tertimpa.
3. **Jalur A:**

   ```bash
   cd ~/web-ayam-petelur
   php artisan down                          # mode perawatan sementara
   # unggah & timpa file kode (app, bootstrap/app.php, config, database, public kecuali uploads, resources, routes, composer.json, composer.lock)
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan optimize:clear
   php artisan cache:clear                   # wajib: memuat pengaturan baru & membuang HTML lama
   php artisan optimize
   php artisan up
   ```

4. **Jalur B:** unggah dan timpa file kode yang sama (dengan `vendor/` hasil `composer install --no-dev` di laptop). Lalu, lewat File Manager, hapus isi folder berikut **kecuali** file `.gitignore`:
   - `bootstrap/cache/`
   - `storage/framework/cache/data/`
   - `storage/framework/views/`

   Bila versi baru menambah tabel atau kolom, jalankan perubahan itu di laptop dulu, lalu ekspor dan impor database seperti bagian 2.3 dan B.3. Sebelumnya backup database server, karena isinya akan tertimpa.

---

## 11. Masalah yang sering muncul

| Gejala | Penyebab & solusi |
|---|---|
| `Failed to open stream: vendor/autoload.php` | Folder `vendor/` belum ada. Jalur A: `composer install --no-dev --optimize-autoloader`. Jalur B: pastikan `vendor/` ikut diunggah. |
| `bootstrap/cache directory must be present and writable` | Izin folder: `chmod -R 775 storage bootstrap/cache` (atau 775 lewat File Manager). |
| Layar putih / "500 Server Error" | Lihat `storage/logs/laravel-*.log`. Biasanya: `APP_KEY` kosong, salah isi `DB_*`, atau izin folder. Jangan aktifkan `APP_DEBUG=true` di server publik kecuali sebentar untuk mencari error. |
| `SQLSTATE[HY000] [1045] Access denied` | Username/password database salah, atau user belum diberi hak ke database (B.1). |
| `Unknown collation: 'utf8mb4_0900_ai_ci'` saat impor | Server memakai MySQL/MariaDB lama. Buka file `.sql` dengan editor teks, ganti semua `utf8mb4_0900_ai_ci` menjadi `utf8mb4_unicode_ci`, lalu impor ulang. |
| Perubahan dari admin tidak tampil | Tekan Ctrl+F5. Bila tetap, jalankan `php artisan cache:clear` (jalur B: hapus isi `storage/framework/cache/data/`). |
| Upload gagal "melebihi batas server" / halaman "File terlalu besar" | Naikkan `upload_max_filesize` dan `post_max_size` (bagian 1). |
| Upload gagal "butuh memori server sekitar … MB" | Naikkan `memory_limit` ke `256M`, atau perkecil gambar sebelum diunggah. |
| "Server belum mendukung WebP" | Minta pengelola hosting mengaktifkan `gd` dengan dukungan WebP. |
| Gambar/QR memakai `http://`, gambar tidak muncul (mixed content) | Server di belakang reverse proxy/Cloudflare. Di `bootstrap/app.php`, dalam `withMiddleware`, tambahkan `$middleware->trustProxies(at: '*');`, lalu `php artisan optimize`. Hanya lakukan ini bila memang ada proxy. |
| Tombol "Bagikan lewat aplikasi lain" tidak muncul | Normal di laptop/HTTP. Fitur ini hanya ada di HTTPS dan di browser yang mendukung (umumnya HP). |
| Halaman tidak bisa dibuka offline | Service Worker hanya aktif di HTTPS. Pastikan SSL aktif dan halaman pernah dibuka sekali saat online. |
| Halaman `/admin` dialihkan terus ke login | Pastikan tabel `sessions` ada (`php artisan migrate --force`) dan `SESSION_SECURE_COOKIE=true` hanya dipakai bila situs sudah HTTPS. |

---

## 12. Backup

Lakukan minimal **sebulan sekali** dan **sebelum setiap pembaruan**. Yang perlu disimpan:

1. **Database.** phpMyAdmin → pilih database → **Export** → *Quick*, format SQL. Atau via terminal:

   ```bash
   mysqldump -u USER -p --single-transaction --no-tablespaces NAMADB > backup-$(date +%F).sql
   ```

2. **Foto & logo.** Folder `public/uploads/foto/` (kompres lalu unduh lewat File Manager).
3. **File `.env` server** (simpan di tempat aman, karena berisi password database dan `APP_KEY`).

**Memulihkan:** impor file SQL ke database, salin kembali folder `public/uploads/foto/`, lalu `php artisan cache:clear`.

---

## 13. Ringkasan keamanan

- `APP_DEBUG=false` dan `APP_ENV=production` di server.
- *Document root* = folder `public/`. Cek `https://jantijaya.tsu.ac.id/.env` harus tidak bisa dibuka.
- Kata sandi admin di server berbeda dengan di laptop, minimal 12 karakter.
- `akun.md`, file `.sql`, dan `.env` tidak pernah diunggah ke folder publik.
- HTTPS aktif dan `http://` dialihkan ke `https://`.
- Hapus akun pengelola yang sudah tidak aktif (menu *Pengelola*).
