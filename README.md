# Web Tur Mandiri · Unit Ayam Petelur BUMDes Janti Jaya

Program PkM Tiga Serangkai University × BUMDes Janti Jaya. Pengunjung memindai QR di leaflet A3, lalu membaca tur di HP secara mandiri.

## Isi aplikasi

| Alamat | Untuk | Keterangan |
|---|---|---|
| `/` | Pengunjung | Satu halaman tur: hero + diagram kandang–kolam, lalu 8 bagian (Sekilas Unit, Perjalanan Ayam, Dapur Pakan, Kandang & Biosekuriti, Sistem Kolam Patin, Kandang ke Pasar, Tanya Jawab + Kamus Istilah, Kolaborasi & Kontak) |
| `/data` | Akademisi & instansi | Tabel populasi, produksi, perkiraan HDP, parameter teknis, saran sitasi |
| `/data.json` | Peneliti | Data yang sama dalam JSON |
| `/admin` | Dosen/mahasiswa TSU & pengurus BUMDes | Ubah angka, kandang, isi tiap bagian, FAQ, foto, logo, kontak, akun pengelola |

## Mengapa hemat kuota

- Pembukaan pertama hanya **1 permintaan, ±33 KB (±10 KB setelah gzip)**: HTML + CSS + JS inline, diagram SVG inline, font sistem. Tanpa Bootstrap, jQuery, font eksternal, atau video.
- Foto dimuat **lazy** (hanya saat digulir), format **WebP 480/800 px**, ±25–95 KB per foto.
- **Service Worker**: setelah sekali dibuka, `/` dan `/data` tetap bisa dibuka **tanpa sinyal**; foto yang pernah dilihat diambil dari memori HP.
- Halaman publik **tanpa sesi/cookie** dan di-*cache* sebagai HTML jadi. Cache diperbarui otomatis setiap kali admin menyimpan.
- Tombol **A+** untuk memperbesar tulisan (pengunjung lanjut usia).

## Kebutuhan server

PHP 8.3+ dengan ekstensi `gd` (dukungan WebP), `pdo_sqlite` atau `pdo_mysql`, `mbstring`, `fileinfo`, `exif` (opsional, untuk memutar foto HP otomatis). Composer 2. Tidak butuh Node.js.

## Pemasangan di subdomain (contoh `jantijaya.tsu.ac.id`)

Panduan lengkap langkah demi langkah (dengan/tanpa SSH, cPanel, `.env` produksi, pembaruan, backup, dan masalah umum) ada di **[DEPLOY.md](DEPLOY.md)**. Ringkasnya:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env            # sesuaikan APP_URL dan database
php artisan key:generate
# buat database MySQL (default: web_ayam_petelur) dan isi DB_* di .env; untuk SQLite: DB_CONNECTION=sqlite + touch database/database.sqlite
php artisan migrate --force --seed   # membuat tabel + konten awal + 6 foto lapangan
php artisan tur:admin email@tsu.ac.id --nama="Nama Pengelola"   # buat akun admin pertama
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

- Arahkan *document root* subdomain ke folder **`public/`**.
- Pastikan `storage/`, `bootstrap/cache/`, `database/` (jika SQLite), dan `public/uploads/foto/` bisa ditulis oleh web server.
- `public/.htaccess` sudah berisi gzip dan cache foto 1 tahun untuk Apache. Untuk Nginx, aktifkan `gzip on; gzip_types text/html application/json image/svg+xml;`.
- Wajib **HTTPS** (Service Worker hanya berjalan di HTTPS).
- Jika alamat final berbeda dari `jantijaya.tsu.ac.id`, ubah `APP_URL` dan buat ulang QR leaflet.

## Pratinjau statis (GitHub Pages)

Workflow `.github/workflows/pages.yml` membangun salinan statis halaman tur di https://dzikyr.github.io/ayampetelur-BumdesJantiJaya/ setiap kali ada push ke `main`. Isinya diambil dari **`database/konten.json`**, bukan dari database laptop. Setelah mengubah isi lewat admin di laptop (logo, kontak, isi tur, FAQ, foto):

```bash
php artisan tur:ekspor-konten        # tulis ulang database/konten.json (tanpa akun & sesi)
git add database/konten.json public/uploads/foto
git commit -m "Perbarui konten pratinjau"
git push
```

Pratinjau ini hanya untuk melihat tampilan: panel admin, unggah foto, dan mode offline tidak berjalan di GitHub Pages.

## Panduan singkat pengelola

1. Masuk di `/admin/masuk`.
2. **Pengaturan** (dibagi per tab). Kolom kosong tidak ditampilkan.
   - *Identitas*: nama BUMDes, unit, perguruan tinggi mitra, judul & kalimat pembuka.
   - *Tampilan*: 5 warna (utama, gelap, kepala/kaki, aksen, latar) dengan pratinjau langsung dan tombol kembali ke warna awal TSU; logo perguruan tinggi, logo BUMDes, favicon. Warna juga dipakai panel admin.
   - *Angka produksi* dan *Data teknis*.
   - *Kontak*: jam kunjungan, narahubung, WhatsApp (0812… otomatis jadi 62812…), pesan pembuka WA, telepon, email, alamat lengkap, Google Maps, situs web, Instagram, Facebook, YouTube, TikTok, teks kolaborasi.
   - *Lain-lain*: tampilkan/sembunyikan tiap bagian tur (nomor bagian menyesuaikan otomatis), aturan kunjungan, kalimat penutup, teks kaki halaman, judul & deskripsi untuk mesin pencari/pratinjau WhatsApp.
3. **Kandang**: populasi tiap kandang dan kolam di bawahnya. Tandai status "Sedang bertelur" agar `/data` menghitung perkiraan HDP.
4. **Isi Tur**: butir-butir tiap bagian. Pada bagian Sistem Kolam, kolom Label = subjudul (Alur / Manfaat / Tantangan).
5. **FAQ** dan **Foto** (foto HP langsung diunggah, otomatis jadi WebP).
6. Di teks mana pun, tulis `{total_ayam}`, `{produksi_kg}`, `{butir_harian}`, `{butir_per_kg}`, `{umur_datang}`, `{umur_afkir}`, `{jumlah_kandang}`, `{pakan_racikan}` agar angka terisi otomatis. `**tebal**` untuk huruf tebal.

## Data yang masih perlu dikonfirmasi

- Produksi diisi **120 kg/hari** (tafsiran "15 kilo × 8") dari 2 kandang; mohon dicek.
- Status kandang (mana yang bertelur) belum diisi, jadi HDP belum tampil.
- Strain ayam, umur afkir, ukuran kolam, siklus panen patin, jumlah karyawan, kontak, jam kunjungan, logo: kosong, isi lewat admin.
- Penjelasan umum (umur mulai bertelur, puncak produksi, vaksinasi, kualitas air) ditulis sebagai praktik umum; sesuaikan dengan kondisi lapangan.

## Struktur kode

- `app/Http/Controllers/TurController.php` halaman publik + cache + ETag
- `app/Http/Controllers/Admin/*` panel admin (CRUD generik di `CrudController`)
- `app/Support/FotoService.php` konversi WebP dengan GD (tanpa paket tambahan)
- `app/Support/Konten.php` pengumpulan data & angka turunan
- `config/tur.php` daftar pengaturan, bagian foto, kategori FAQ
- `resources/views/tur/*` tampilan publik (`_diagram` = SVG kandang–kolam)
- `public/sw.js` Service Worker offline
- `database/seeders/DatabaseSeeder.php` konten awal; `database/seeders/foto/` foto lapangan
- `tests/Feature/TurTest.php` uji otomatis (`php artisan test`)
