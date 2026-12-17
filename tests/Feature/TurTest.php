<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Foto;
use App\Models\Kandang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TurTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_tur_ringan_tanpa_cookie(): void
    {
        $r = $this->get('/');
        $r->assertOk()->assertSee('4.000')->assertSee('Kandang 3')->assertSee('Sistem Kolam Patin');
        $this->assertEmpty($r->headers->getCookies(), 'Halaman publik tidak boleh membuat sesi/cookie');
        $this->assertLessThan(100 * 1024, strlen($r->getContent()), 'HTML harus < 100 KB');
        $this->assertStringNotContainsString('<link rel="stylesheet"', $r->getContent());
    }

    public function test_foto_dimuat_lazy(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/foto', ['bagian' => 'kolam', 'foto' => [UploadedFile::fake()->image('a.jpg', 900, 600)]]);
        $this->get('/')->assertOk()->assertSee('loading="lazy"', false);
        $f = Foto::first();
        $this->delete("/admin/foto/{$f->id}");
    }

    public function test_jendela_bagikan_berisi_qr_kolaborasi_dan_whatsapp(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('id="bagikan"', false)
            ->assertSee('<svg xmlns="http://www.w3.org/2000/svg" class="qr-svg qr"', false)
            ->assertSee('Tiga Serangkai University × BUMDes Janti Jaya')
            ->assertSee('https://wa.me/?text='.rawurlencode('Tur mandiri peternakan ayam petelur, hasil kolaborasi Tiga Serangkai University × BUMDes Janti Jaya.'."\n".url('/')), false);
    }

    public function test_ekspor_impor_konten_tanpa_akun(): void
    {
        $file = 'storage/framework/testing/konten-uji.json';
        \App\Models\Pengaturan::simpan('jam_kunjungan', 'Senin–Sabtu 08.00');
        User::factory()->create(['email' => 'rahasia@contoh.test']);
        $this->artisan('tur:ekspor-konten', ['file' => $file])->assertSuccessful();
        $this->assertStringNotContainsString('rahasia@contoh.test', file_get_contents(base_path($file)));

        \App\Models\Pengaturan::simpan('jam_kunjungan', 'Diubah');
        Kandang::query()->delete();
        $this->artisan('tur:impor-konten', ['file' => $file])->assertSuccessful();
        $this->assertSame('Senin–Sabtu 08.00', \App\Models\Pengaturan::semua()['jam_kunjungan']);
        $this->assertSame(3, Kandang::count());
        $this->get('/')->assertSee('Senin–Sabtu 08.00');
        @unlink(base_path($file));
    }

    public function test_halaman_data_dan_json(): void
    {
        $this->get('/data')->assertOk()->assertSee('Hen-day production')->assertSee('Belum bisa dihitung');
        $this->getJson('/data.json')->assertOk()->assertJsonPath('total_ayam', 4000)->assertJsonPath('perkiraan_butir_per_hari', [2040, 2160]);
    }

    public function test_admin_wajib_masuk(): void
    {
        $this->get('/admin')->assertRedirect('/admin/masuk');
        $this->post('/admin/masuk', ['email' => 'x@contoh.test', 'password' => 'salah'])->assertSessionHasErrors('email');
    }

    public function test_admin_ubah_angka_langsung_tampil(): void
    {
        $u = User::factory()->create();
        $this->get('/')->assertSee('±120 kg');
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Angka produksi', 'produksi_kg' => '130', 'jumlah_karyawan' => '4', 'butir_per_kg_min' => '17', 'butir_per_kg_max' => '18'])->assertSessionHas('ok');
        $this->get('/')->assertSee('±130 kg')->assertSee('karyawan');

        $k = Kandang::first();
        $this->actingAs($u)->put("/admin/kandang/{$k->id}", ['nama' => 'Kandang 1', 'populasi' => 1100, 'status' => 'produksi', 'kolam' => 'Kolam 1'])->assertRedirect();
        $this->get('/')->assertSee('4.100');
        $this->get('/data')->assertSee('dari 1.100 ekor');
    }

    public function test_admin_crud_faq_dan_halaman_admin(): void
    {
        $u = User::factory()->create();
        foreach (['/admin', '/admin/pengaturan', '/admin/kandang', '/admin/tahapan', '/admin/tahapan?grup=kolam', '/admin/faq', '/admin/faq/create', '/admin/foto', '/admin/pengguna', '/admin/kandang/1/edit'] as $url) {
            $this->actingAs($u)->get($url)->assertOk();
        }
        $this->actingAs($u)->post('/admin/faq', ['kategori' => 'umum', 'pertanyaan' => 'Apakah ada wifi?', 'jawaban' => 'Tidak ada.', 'aktif' => '1'])->assertRedirect();
        $this->get('/')->assertSee('Apakah ada wifi?');
        $this->actingAs($u)->delete('/admin/faq/'.Faq::latest('id')->first()->id);
        $this->get('/')->assertDontSee('Apakah ada wifi?');
    }

    public function test_unggah_foto_jadi_webp(): void
    {
        $u = User::factory()->create();
        $file = UploadedFile::fake()->image('kandang.jpg', 2000, 1500);
        $this->actingAs($u)->post('/admin/foto', ['bagian' => 'pasar', 'foto' => [$file], 'keterangan' => 'Rak telur'])->assertSessionHas('ok');
        $f = Foto::where('bagian', 'pasar')->first();
        $this->assertSame(800, $f->lebar);
        $this->assertFileExists(public_path("uploads/foto/{$f->file}-480.webp"));
        $this->get('/')->assertSee('Rak telur');
        $this->actingAs($u)->delete("/admin/foto/{$f->id}");
        $this->assertFileDoesNotExist(public_path("uploads/foto/{$f->file}-800.webp"));
    }

    public function test_admin_ubah_warna_kontak_dan_bagian(): void
    {
        $u = User::factory()->create();
        foreach (['identitas', 'tampilan', 'angka-produksi', 'data-teknis', 'kontak', 'lain-lain'] as $tab) {
            $this->actingAs($u)->get('/admin/pengaturan?tab='.$tab)->assertOk();
        }
        $this->get('/')->assertSee('--p:#1b5f7c', false);
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'warna_utama' => '#2E7D32', 'warna_gelap' => '#1b5e20', 'warna_kepala' => '#0d3311', 'warna_aksen' => '#ffeb3b', 'warna_latar' => '#f5f5f5'])->assertSessionHas('ok');
        $this->get('/')->assertSee('--p:#2e7d32', false)->assertSee('--yt:#0d3311', false);
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'warna_utama' => 'merah'])->assertSessionHasErrors('warna_utama');
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'reset_warna' => '1']);
        $this->get('/')->assertSee('--p:#1b5f7c', false);

        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Kontak', 'kontak_wa' => '0812-3456-789', 'kontak_nama' => 'Pak Budi', 'maps_url' => 'https://maps.app.goo.gl/contoh', 'instagram' => 'https://instagram.com/contoh', 'alamat_lengkap' => 'Jl. Contoh No. 1'])->assertSessionHas('ok');
        $this->get('/')->assertSee('wa.me/628123456789', false)->assertSee('Pak Budi')->assertSee('Google Maps')->assertSee('Instagram')->assertSee('Jl. Contoh No. 1');
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Kontak', 'maps_url' => 'bukan tautan'])->assertSessionHasErrors('maps_url');

        $this->get('/')->assertSee('id="pakan"', false)->assertSee('Sebelum mulai');
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Lain-lain', 'tampil_pakan' => '0', 'tampil_etika' => '0', 'tampil_data' => '0', 'teks_kaki' => 'Kaki uji', 'seo_judul' => 'Judul Uji'])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('id="pakan"', false)->assertDontSee('Sebelum mulai')->assertDontSee('📊')->assertSee('Kaki uji')->assertSee('<title>Judul Uji</title>', false)->assertSee('id="sekilas"', false);
    }

    public function test_unggah_logo_dan_favicon(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'logo_bumdes' => UploadedFile::fake()->image('logo.png', 600, 300), 'favicon' => UploadedFile::fake()->image('ikon.png', 256, 256)])->assertSessionHas('ok');
        $s = \App\Models\Pengaturan::semua();
        $this->assertFileExists(public_path('uploads/foto/'.$s['logo_bumdes']));
        $this->get('/')->assertSee($s['logo_bumdes'])->assertSee($s['favicon']);
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'hapus_logo_bumdes' => '1', 'hapus_favicon' => '1']);
        $this->assertFileDoesNotExist(public_path('uploads/foto/'.$s['logo_bumdes']));
    }

    public function test_logo_terlalu_besar_ditolak_dan_logo_lama_tetap(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'logo_tsu' => UploadedFile::fake()->image('lama.png', 300, 100)]);
        $lama = \App\Models\Pengaturan::semua()['logo_tsu'];

        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'logo_tsu' => UploadedFile::fake()->image('raksasa.png', 4100, 10)])
            ->assertSessionHasErrors(['logo_tsu' => 'Logo perguruan tinggi (PNG/JPG/WebP): Ukuran gambar terlalu besar (4100×10 px). Maksimal 4000 px pada sisi terpanjang. Perkecil dulu gambarnya, lalu unggah ulang.']);
        $this->assertSame($lama, \App\Models\Pengaturan::semua()['logo_tsu']);
        $this->assertFileExists(public_path('uploads/foto/'.$lama));

        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'logo_tsu' => UploadedFile::fake()->create('bukan.png', 10, 'image/png')])
            ->assertSessionHasErrors('logo_tsu');
        $this->actingAs($u)->put('/admin/pengaturan', ['tab' => 'Tampilan', 'hapus_logo_tsu' => '1']);
    }

    public function test_unggah_foto_sebagian_gagal_tetap_menyimpan_yang_lain(): void
    {
        $awal = Foto::count();
        $this->actingAs(User::factory()->create())->from('/admin/foto')->followingRedirects()->post('/admin/foto', ['bagian' => 'kolam', 'foto' => [
            UploadedFile::fake()->image('bagus.jpg', 900, 600),
            UploadedFile::fake()->image('raksasa.jpg', 5000, 20),
        ]])->assertOk()
            ->assertSee('1 foto berhasil diunggah, 1 gagal')
            ->assertSee('<div class="galat">raksasa.jpg: Ukuran gambar terlalu besar (5000×20 px)', false);
        $this->assertSame($awal + 1, Foto::count());
        $this->delete('/admin/foto/'.Foto::latest('id')->first()->id);
    }
}
