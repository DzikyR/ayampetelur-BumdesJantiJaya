<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Foto;
use App\Models\Kandang;
use App\Models\Tahapan;
use App\Support\FotoService;
use App\Support\PageCache;
use Illuminate\Database\Seeder;

/**
 * Konten awal. Angka khusus unit (populasi, produksi, umur datang) berasal dari
 * pengelola. Penjelasan umum ditulis dengan kata "umumnya" dan bisa diubah di admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Kandang 1', 1000, 'Kolam 1'],
            ['Kandang 2', 1400, 'Kolam 2'],
            ['Kandang 3', 1600, 'Kolam 2'],
        ] as $i => [$nama, $pop, $kolam]) {
            Kandang::create(['nama' => $nama, 'populasi' => $pop, 'kolam' => $kolam, 'status' => '', 'urutan' => $i + 1]);
        }

        $tahap = [
            'perjalanan' => [
                ['Umur {umur_datang}', 'Pullet datang', 'Ayam dara (pullet) dibeli dari pembibit dalam keadaan sehat dan sudah divaksin dasar. Peternak tidak perlu merawat anak ayam (DOC) yang rawan mati.'],
                ['Minggu awal', 'Adaptasi kandang', 'Ayam dibiasakan dengan kandang baterai, tempat pakan, dan air minum. Pada masa ini ayam mudah stres, karena itu pengunjung diminta tidak berisik.'],
                ['Umumnya ±18–20 minggu', 'Mulai bertelur', 'Ayam mulai bertelur. Telur pertama biasanya masih kecil, lalu ukurannya bertambah dari minggu ke minggu.'],
                ['Umumnya ±6–8 bulan', 'Puncak produksi', 'Ayam sehat bertelur hampir setiap hari. Pada masa ini pakan, air, dan kebersihan kandang harus dijaga paling ketat.'],
                ['Akhir masa produksi', 'Afkir', 'Ketika produksi telur menurun dan tidak lagi menutup biaya pakan, ayam dijual sebagai ayam afkir (ayam pedaging tua). Kandang dibersihkan lalu diisi pullet baru.'],
            ],
            'pakan' => [
                ['Sumber energi', 'Jagung', 'Jagung giling adalah bahan terbanyak dalam pakan. Jagung memberi energi dan membantu warna kuning telur.'],
                ['Protein, vitamin, mineral', 'Konsentrat', 'Pakan pabrikan berprotein tinggi yang dicampur dengan bahan lokal. Protein dan kalsium penting agar telur banyak dan kerabangnya kuat.'],
                ['Energi & serat', 'Katul (bekatul)', 'Hasil samping penggilingan padi yang mudah didapat di desa. Katul membantu menekan biaya pakan.'],
                ['Selalu tersedia', 'Air minum bersih', 'Ayam petelur minum lebih banyak daripada makan. Kekurangan air langsung menurunkan produksi telur.'],
            ],
            'kandang' => [
                ['Kandang baterai', 'Satu sangkar, sedikit ayam', 'Ayam dipelihara di sangkar kawat bertingkat. Lantai sangkar dibuat miring sehingga telur menggelinding ke depan dan mudah diambil dalam keadaan bersih.'],
                ['Kandang panggung', 'Dibangun di atas kolam', 'Kandang berdiri di atas tiang. Udara mengalir dari bawah sehingga kandang lebih sejuk, dan kotoran jatuh langsung ke kolam tanpa menumpuk.'],
                ['Biosekuriti', 'Mencegah penyakit masuk', 'Akses kandang dibatasi hanya untuk karyawan. Kendaraan, tamu, dan barang dari luar dijauhkan dari kandang karena bisa membawa bibit penyakit.'],
                ['Kesehatan', 'Vaksin dan kebersihan', 'Umumnya ayam petelur mendapat vaksinasi ulang sesuai program, serta tempat pakan dan minum dibersihkan rutin. Ayam yang sakit segera dipisahkan.'],
            ],
            'kolam' => [
                ['Alur', 'Ayam makan dan bertelur', 'Ayam di kandang baterai makan pakan racikan setiap hari. Sebagian pakan tercecer ke bawah.'],
                ['Alur', 'Sisa pakan dan kotoran jatuh ke kolam', 'Lantai kandang berlubang, sehingga sisa pakan dan kotoran ayam jatuh langsung ke air.'],
                ['Alur', 'Menjadi pakan alami', 'Sisa pakan dimakan langsung oleh ikan. Kotoran menyuburkan air sehingga tumbuh plankton yang juga menjadi makanan ikan.'],
                ['Alur', 'Patin tumbuh, lalu dipanen', 'Ikan patin dipilih karena tahan terhadap air yang keruh dan kaya bahan organik. Hasilnya, satu lahan menghasilkan telur dan ikan.'],
                ['Manfaat', 'Hemat biaya dan lahan', 'Kebutuhan pakan ikan berkurang, lahan dipakai dua kali, dan kotoran ayam tidak menumpuk sehingga bau dan lalat lebih sedikit.'],
                ['Tantangan', 'Kualitas air harus dijaga', 'Jika kotoran terlalu banyak, kadar amonia naik dan oksigen di air turun. Karena itu jumlah ikan perlu disesuaikan dan air diganti atau dialirkan secara berkala.'],
            ],
            'pasar' => [
                ['Setiap hari', 'Panen telur', 'Telur diambil dari depan sangkar, dikumpulkan di rak atau ember, lalu dibawa ke ruang penyimpanan.'],
                ['', 'Sortir', 'Telur dipisahkan antara yang utuh, retak, dan kotor. Telur kotor dibersihkan dengan lap kering, bukan dicuci, agar pori kerabang tidak terbuka.'],
                ['1 kg ≈ {butir_per_kg} butir', 'Timbang dan kemas', 'Telur ditimbang dan dijual per kilogram, ditata di rak telur (tray) agar tidak pecah.'],
                ['', 'Dipasarkan', 'Telur dijual kepada pembeli dan pedagang. Ayam afkir dan ikan patin hasil panen kolam menjadi sumber pendapatan tambahan.'],
            ],
            'istilah' => [
                ['', 'Pullet', 'Ayam dara, yaitu ayam betina muda yang belum bertelur.'],
                ['', 'Layer', 'Sebutan untuk ayam petelur, ayam ras yang dipelihara khusus untuk diambil telurnya.'],
                ['', 'Kandang baterai', 'Sangkar kawat bertingkat berisi satu sampai beberapa ekor ayam per petak.'],
                ['', 'Afkir', 'Ayam yang sudah tidak produktif dan dijual sebagai ayam potong.'],
                ['', 'Biosekuriti', 'Semua upaya mencegah bibit penyakit masuk dan menyebar di peternakan.'],
                ['', 'HDP (hen-day production)', 'Persentase ayam yang bertelur dalam satu hari. Contoh: 900 butir dari 1.000 ayam berarti HDP 90%.'],
                ['', 'Kerabang', 'Kulit telur. Kuat atau rapuhnya dipengaruhi kalsium dalam pakan dan umur ayam.'],
            ],
        ];
        foreach ($tahap as $grup => $daftar) {
            foreach ($daftar as $i => [$label, $judul, $isi]) {
                Tahapan::create(compact('grup', 'label', 'judul', 'isi') + ['urutan' => $i + 1]);
            }
        }

        $faq = [
            ['umum', 'Berapa jumlah ayam di sini?', 'Saat ini ada {total_ayam} ekor ayam petelur di {jumlah_kandang} kandang.'],
            ['umum', 'Berapa banyak telur yang dihasilkan setiap hari?', 'Sekitar {produksi_kg} kg per hari, atau kira-kira {butir_harian} butir. Satu kilogram berisi {butir_per_kg} butir.'],
            ['umum', 'Mengapa kandang dibangun di atas kolam?', 'Agar sisa pakan dan kotoran ayam langsung menjadi makanan ikan patin di bawahnya. Lahan terpakai dua kali, biaya pakan ikan lebih hemat, dan kotoran tidak menumpuk.'],
            ['umum', 'Apakah telur ini bisa menetas?', 'Tidak. Di kandang ini tidak ada ayam jantan, sehingga telurnya tidak dibuahi. Telur seperti ini disebut telur konsumsi.'],
            ['umum', 'Mengapa kulit telurnya berwarna coklat?', 'Warna kerabang ditentukan oleh jenis (genetik) ayamnya, bukan oleh kualitas atau gizi telur. Telur coklat dan putih sama bergizinya.'],
            ['umum', 'Bisakah saya membeli telur di sini?', 'Silakan tanyakan kepada pengelola atau narahubung di bagian Kontak.'],
            ['teknis', 'Umur berapa ayam datang ke kandang?', 'Ayam datang sebagai pullet berumur {umur_datang}, lalu umumnya mulai bertelur sekitar umur 18–20 minggu.'],
            ['teknis', 'Apa saja bahan pakannya?', 'Pakan diracik dari {pakan_racikan}. Jagung menjadi sumber energi, konsentrat menyumbang protein, vitamin, dan mineral, sedangkan katul membantu menekan biaya.'],
            ['teknis', 'Apakah ikan tidak sakit karena kotoran ayam?', 'Patin termasuk ikan yang tahan terhadap air kaya bahan organik. Meski begitu, kualitas air tetap harus dijaga dengan mengatur jumlah ikan dan mengganti atau mengalirkan air secara berkala.'],
            ['teknis', 'Kapan ayam diafkir?', 'Ayam diafkir {umur_afkir}, lalu dijual sebagai ayam potong dan kandang diisi pullet baru.'],
            ['kunjungan', 'Bolehkah pengunjung masuk ke dalam kandang?', 'Tidak. Selain karyawan dilarang masuk kandang demi biosekuriti, yaitu mencegah penyakit terbawa dari luar. Silakan mengamati dari jalur pengunjung.'],
            ['kunjungan', 'Bolehkah memotret?', 'Boleh, tetapi matikan lampu kilat (flash) agar ayam tidak kaget dan stres.'],
            ['kunjungan', 'Saya dari kampus atau instansi dan butuh data. Ke mana?', 'Buka halaman Data untuk akademisi dan instansi (tautan di bagian Kontak), lalu hubungi pengelola untuk data yang lebih rinci.'],
        ];
        foreach ($faq as $i => [$kategori, $pertanyaan, $jawaban]) {
            Faq::create(compact('kategori', 'pertanyaan', 'jawaban') + ['aktif' => true, 'urutan' => $i + 1]);
        }

        // foto awal (dari kunjungan lapangan), dikonversi ke WebP oleh FotoService
        foreach ([
            ['kandang-kolam.jpg', 'kolam', 'Kandang panggung berdiri di atas kolam ikan patin.'],
            ['kolam-samping.jpg', 'kolam', 'Tiang-tiang kandang tertanam di dalam kolam.'],
            ['lorong-kandang.jpg', 'sekilas', 'Lorong kandang baterai dengan sangkar bertingkat di kiri dan kanan.'],
            ['papan-kandang-1.jpg', 'kandang', 'Papan nama Kandang 1 dan tanda larangan masuk selain karyawan.'],
            ['ayam-baterai.jpg', 'kandang', 'Ayam di sangkar baterai. Telur menggelinding ke depan sangkar.'],
            ['tempat-pakan.jpg', 'pakan', 'Tempat pakan memanjang di depan sangkar.'],
        ] as $i => [$file, $bagian, $ket]) {
            $src = database_path('seeders/foto/'.$file);
            if (is_file($src) && ! app()->runningUnitTests()) {
                Foto::create(FotoService::simpan($src) + ['bagian' => $bagian, 'keterangan' => $ket, 'urutan' => $i + 1]);
            }
        }

        PageCache::flush();
    }
}
