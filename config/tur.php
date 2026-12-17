<?php

/*
| Skema pengaturan yang bisa diubah lewat /admin/pengaturan.
| 'tipe': teks | panjang | angka | gambar | warna | url | centang
| Nilai kosong = tidak ditampilkan di halaman publik.
*/

return [
    // Alamat yang dipakai QR code & tautan "Bagikan". Kosong = alamat situs yang sedang dibuka.
    // Isi bila halaman dibuat di alamat lain lalu disajikan di alamat publik (mis. pratinjau GitHub Pages).
    'url_publik' => env('TUR_URL_PUBLIK'),

    'grup' => [
        'Identitas' => [
            'bumdes_nama' => ['label' => 'Nama BUMDes', 'tipe' => 'teks', 'awal' => 'BUMDes Janti Jaya'],
            'unit_nama' => ['label' => 'Nama unit usaha', 'tipe' => 'teks', 'awal' => 'Unit Peternakan Ayam Petelur'],
            'kampus_nama' => ['label' => 'Nama perguruan tinggi mitra', 'tipe' => 'teks', 'awal' => 'Tiga Serangkai University'],
            'kampus_singkat' => ['label' => 'Singkatan perguruan tinggi', 'tipe' => 'teks', 'awal' => 'TSU'],
            'alamat' => ['label' => 'Desa / wilayah (ditampilkan di Sekilas Unit)', 'tipe' => 'teks', 'awal' => 'Desa Janti'],
            'hero_judul' => ['label' => 'Judul utama', 'tipe' => 'teks', 'awal' => 'Kandang di Atas Kolam: Satu Lahan, Dua Panen'],
            'hero_sub' => ['label' => 'Kalimat pembuka', 'tipe' => 'panjang', 'awal' => 'Selamat datang! Halaman ini memandu Anda memahami peternakan ayam petelur kami secara mandiri, dari ayam datang sampai telur sampai ke pembeli. Baca berurutan, kira-kira 10 menit.'],
        ],
        'Tampilan' => [
            'warna_utama' => ['label' => 'Warna utama (tombol, judul, tautan)', 'tipe' => 'warna', 'awal' => '#1b5f7c', 'bantuan' => 'Pilih warna yang cukup gelap agar tulisan putih di atasnya tetap terbaca.'],
            'warna_gelap' => ['label' => 'Warna gelap (judul bagian, tabel)', 'tipe' => 'warna', 'awal' => '#123f54'],
            'warna_kepala' => ['label' => 'Warna kepala & kaki halaman', 'tipe' => 'warna', 'awal' => '#0c2e3e'],
            'warna_aksen' => ['label' => 'Warna aksen (sorotan, nomor, tombol Mulai)', 'tipe' => 'warna', 'awal' => '#f5b800', 'bantuan' => 'Warna tulisan di atas aksen dipilih otomatis (gelap/terang).'],
            'warna_latar' => ['label' => 'Warna latar halaman', 'tipe' => 'warna', 'awal' => '#f3f6f7'],
            'logo_tsu' => ['label' => 'Logo perguruan tinggi (PNG/JPG/WebP)', 'tipe' => 'gambar', 'awal' => ''],
            'logo_bumdes' => ['label' => 'Logo BUMDes (PNG/JPG/WebP)', 'tipe' => 'gambar', 'awal' => ''],
            'favicon' => ['label' => 'Ikon tab browser / favicon (persegi)', 'tipe' => 'gambar', 'awal' => ''],
        ],
        'Angka produksi' => [
            'produksi_kg' => ['label' => 'Produksi telur per hari (kg)', 'tipe' => 'angka', 'awal' => '120'],
            'produksi_catatan' => ['label' => 'Keterangan produksi', 'tipe' => 'teks', 'awal' => 'dari kandang yang sedang berproduksi'],
            'butir_per_kg_min' => ['label' => 'Butir per kg (terendah)', 'tipe' => 'angka', 'awal' => '17'],
            'butir_per_kg_max' => ['label' => 'Butir per kg (tertinggi)', 'tipe' => 'angka', 'awal' => '18'],
            'jumlah_karyawan' => ['label' => 'Jumlah karyawan', 'tipe' => 'angka', 'awal' => ''],
            'jumlah_kolam' => ['label' => 'Jumlah kolam patin', 'tipe' => 'angka', 'awal' => '2'],
        ],
        'Data teknis' => [
            'strain' => ['label' => 'Strain / jenis ayam', 'tipe' => 'teks', 'awal' => ''],
            'umur_datang' => ['label' => 'Umur ayam saat datang', 'tipe' => 'teks', 'awal' => '11–15 minggu'],
            'umur_afkir' => ['label' => 'Umur afkir', 'tipe' => 'teks', 'awal' => ''],
            'ukuran_kolam' => ['label' => 'Ukuran kolam', 'tipe' => 'teks', 'awal' => ''],
            'panen_patin' => ['label' => 'Waktu / siklus panen patin', 'tipe' => 'teks', 'awal' => ''],
            'pakan_racikan' => ['label' => 'Bahan pakan racikan', 'tipe' => 'teks', 'awal' => 'Konsentrat, jagung, dan katul'],
            'catatan_data' => ['label' => 'Catatan untuk halaman /data', 'tipe' => 'panjang', 'awal' => 'Angka di halaman ini dicatat oleh pengelola dan dapat berubah. Untuk keperluan penelitian, mohon konfirmasi ke pengelola sebelum dikutip.'],
        ],
        'Kontak' => [
            'jam_kunjungan' => ['label' => 'Jam kunjungan', 'tipe' => 'teks', 'awal' => '', 'bantuan' => 'Contoh: Senin–Sabtu, 08.00–15.00 WIB (dengan janji terlebih dahulu)'],
            'kontak_nama' => ['label' => 'Nama narahubung', 'tipe' => 'teks', 'awal' => ''],
            'kontak_wa' => ['label' => 'Nomor WhatsApp', 'tipe' => 'teks', 'awal' => '', 'bantuan' => 'Boleh ditulis 0812… atau 62812…; otomatis diubah ke format WhatsApp.'],
            'pesan_wa' => ['label' => 'Pesan pembuka WhatsApp', 'tipe' => 'teks', 'awal' => 'Halo, saya ingin bertanya tentang kunjungan ke peternakan ayam petelur BUMDes Janti Jaya.'],
            'kontak_telp' => ['label' => 'Nomor telepon (opsional)', 'tipe' => 'teks', 'awal' => ''],
            'kontak_email' => ['label' => 'Email', 'tipe' => 'teks', 'awal' => ''],
            'alamat_lengkap' => ['label' => 'Alamat lengkap', 'tipe' => 'panjang', 'awal' => ''],
            'maps_url' => ['label' => 'Tautan Google Maps', 'tipe' => 'url', 'awal' => '', 'bantuan' => 'Buka Google Maps > Bagikan > Salin link, lalu tempel di sini.'],
            'web_url' => ['label' => 'Situs web BUMDes / desa', 'tipe' => 'url', 'awal' => ''],
            'instagram' => ['label' => 'Instagram (tautan)', 'tipe' => 'url', 'awal' => ''],
            'facebook' => ['label' => 'Facebook (tautan)', 'tipe' => 'url', 'awal' => ''],
            'youtube' => ['label' => 'YouTube (tautan)', 'tipe' => 'url', 'awal' => ''],
            'tiktok' => ['label' => 'TikTok (tautan)', 'tipe' => 'url', 'awal' => ''],
            'kolaborasi' => ['label' => 'Teks kolaborasi kampus × BUMDes', 'tipe' => 'panjang', 'awal' => 'Halaman tur mandiri ini dikembangkan melalui program Pengabdian kepada Masyarakat (PkM) Tiga Serangkai University bersama BUMDes Janti Jaya, agar pengunjung bisa belajar mandiri dan pengelola dapat fokus bekerja.'],
            'teks_bagikan' => ['label' => 'Info singkat saat halaman dibagikan', 'tipe' => 'teks', 'awal' => 'Tur mandiri peternakan ayam petelur, hasil kolaborasi Tiga Serangkai University × BUMDes Janti Jaya.', 'bantuan' => 'Tampil di jendela "Bagikan halaman ini" dan ikut terkirim saat dibagikan ke WhatsApp, diikuti tautan halaman.'],
        ],
        'Lain-lain' => [
            'tampil_etika' => ['label' => 'Tampilkan kotak "Sebelum mulai, mohon…" di atas', 'tipe' => 'centang', 'awal' => '1'],
            'etika' => ['label' => 'Isi aturan kunjungan (satu aturan per baris)', 'tipe' => 'panjang', 'awal' => "Tetap di jalur pengunjung. Selain karyawan dilarang masuk kandang.\nJangan memberi makan, menyentuh, atau mengagetkan ayam (hindari lampu kilat).\nIkuti arahan ketua rombongan dan petugas."],
            'tampil_sekilas' => ['label' => 'Tampilkan bagian Sekilas Unit', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_perjalanan' => ['label' => 'Tampilkan bagian Perjalanan Ayam', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_pakan' => ['label' => 'Tampilkan bagian Dapur Pakan', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_kandang' => ['label' => 'Tampilkan bagian Kandang & Biosekuriti', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_kolam' => ['label' => 'Tampilkan bagian Sistem Kolam Patin', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_pasar' => ['label' => 'Tampilkan bagian Dari Kandang ke Pasar', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_faq' => ['label' => 'Tampilkan bagian Tanya Jawab', 'tipe' => 'centang', 'awal' => '1'],
            'tampil_data' => ['label' => 'Tampilkan tautan ke halaman Data (akademisi)', 'tipe' => 'centang', 'awal' => '1'],
            'penutup' => ['label' => 'Kalimat penutup tur', 'tipe' => 'teks', 'awal' => 'Terima kasih sudah berkunjung! Selamat belajar.'],
            'teks_kaki' => ['label' => 'Teks kaki halaman', 'tipe' => 'teks', 'awal' => 'Program Pengabdian kepada Masyarakat, Tiga Serangkai University.'],
            'seo_judul' => ['label' => 'Judul di tab browser / mesin pencari', 'tipe' => 'teks', 'awal' => '', 'bantuan' => 'Kosongkan untuk memakai "Nama unit · Nama BUMDes".'],
            'seo_deskripsi' => ['label' => 'Deskripsi untuk mesin pencari & pratinjau tautan WhatsApp', 'tipe' => 'panjang', 'awal' => 'Tur mandiri peternakan ayam petelur BUMDes Janti Jaya: kandang panggung di atas kolam ikan patin. Program PkM Tiga Serangkai University.'],
        ],
    ],

    'bagian_foto' => [
        'sekilas' => 'Sekilas Unit',
        'perjalanan' => 'Perjalanan Ayam',
        'pakan' => 'Dapur Pakan',
        'kandang' => 'Kandang & Biosekuriti',
        'kolam' => 'Sistem Kolam Patin',
        'pasar' => 'Dari Kandang ke Pasar',
    ],

    'grup_tahapan' => [
        'perjalanan' => 'Perjalanan Ayam (timeline)',
        'pakan' => 'Dapur Pakan (bahan)',
        'kandang' => 'Kandang & Biosekuriti',
        'kolam' => 'Sistem Kolam (alur)',
        'pasar' => 'Dari Kandang ke Pasar',
        'istilah' => 'Kamus Istilah',
    ],

    'kategori_faq' => [
        'umum' => 'Umum',
        'teknis' => 'Teknis',
        'kunjungan' => 'Kunjungan',
    ],

    'status_kandang' => [
        '' => 'Belum diisi',
        'produksi' => 'Sedang bertelur',
        'pullet' => 'Masa pullet / belum bertelur',
        'kosong' => 'Kosong / istirahat',
    ],
];
