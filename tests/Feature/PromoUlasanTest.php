<?php

namespace Tests\Feature;

use App\Models\Promo;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PromoUlasanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => 'admin123',
        ]);
    }

    public function test_halaman_promo_publik_hanya_menampilkan_promo_aktif(): void
    {
        Promo::create([
            'judul' => 'Promo Aktif',
            'deskripsi' => 'Deskripsi promo aktif yang cukup panjang.',
            'diskon_label' => 'Diskon 20%',
            'is_aktif' => true,
        ]);
        Promo::create([
            'judul' => 'Promo Nonaktif',
            'deskripsi' => 'Deskripsi promo nonaktif yang cukup panjang.',
            'diskon_label' => 'Diskon 10%',
            'is_aktif' => false,
        ]);

        $response = $this->get(route('promo'));

        $response->assertStatus(200);
        $response->assertSee('Promo Aktif');
        $response->assertDontSee('Promo Nonaktif');
    }

    public function test_admin_bisa_menambah_promo(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $response = $this->post(route('admin.promo.store'), [
            'judul' => 'Paket Hemat Sunda',
            'deskripsi' => 'Paket makan siang hemat dengan lauk khas Sunda.',
            'gambar' => UploadedFile::fake()->image('promo.jpg', 800, 600),
            'kode_promo' => 'HEMAT',
            'diskon_label' => 'Paket Hemat',
            'berlaku_sampai' => now()->addDays(10)->toDateString(),
            'is_aktif' => 1,
        ]);

        $response->assertRedirect(route('admin.promo.index'));
        $this->assertDatabaseHas('promo', ['judul' => 'Paket Hemat Sunda', 'kode_promo' => 'HEMAT']);
        $promo = Promo::first();
        Storage::disk('public')->assertExists($promo->gambar);
    }

    public function test_validasi_promo_gagal_saat_data_tidak_lengkap(): void
    {
        $this->actingAs($this->admin());

        $response = $this->from(route('admin.promo.create'))->post(route('admin.promo.store'), []);

        $response->assertRedirect(route('admin.promo.create'));
        $response->assertSessionHasErrors(['judul', 'deskripsi', 'diskon_label']);
    }

    public function test_admin_bisa_update_dan_hapus_promo(): void
    {
        $this->actingAs($this->admin());
        $promo = Promo::create([
            'judul' => 'Promo Lama',
            'deskripsi' => 'Deskripsi promo lama yang cukup panjang.',
            'diskon_label' => 'Diskon 10%',
            'is_aktif' => true,
        ]);

        $response = $this->put(route('admin.promo.update', $promo), [
            'judul' => 'Promo Baru',
            'deskripsi' => 'Deskripsi promo baru yang sudah diperbarui.',
            'diskon_label' => 'Diskon 25%',
            'kode_promo' => 'BARU25',
            'is_aktif' => 0,
        ]);
        $response->assertRedirect(route('admin.promo.index'));
        $this->assertDatabaseHas('promo', ['id' => $promo->id, 'judul' => 'Promo Baru', 'is_aktif' => 0]);

        $response = $this->delete(route('admin.promo.destroy', $promo));
        $response->assertRedirect(route('admin.promo.index'));
        $this->assertDatabaseMissing('promo', ['id' => $promo->id]);
    }

    public function test_halaman_ulasan_publik_menampilkan_ulasan_dan_form(): void
    {
        Ulasan::create(['nama_pelanggan' => 'Rina', 'rating' => 5, 'komentar' => 'Makanannya enak banget.', 'is_tampil' => true]);
        Ulasan::create(['nama_pelanggan' => 'Budi', 'rating' => 3, 'komentar' => 'Ini disembunyikan.', 'is_tampil' => false]);

        $response = $this->get(route('ulasan'));

        $response->assertStatus(200);
        $response->assertSee('Rina');
        $response->assertDontSee('Budi');
        $response->assertSee('Tulis Ulasan');
    }

    public function test_pengunjung_bisa_mengirim_ulasan(): void
    {
        $response = $this->post(route('ulasan.store'), [
            'nama_pelanggan' => 'Sari',
            'rating' => 5,
            'komentar' => 'Sambalnya mantap dan suasananya nyaman.',
        ]);

        $response->assertRedirect(route('ulasan'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('ulasan', ['nama_pelanggan' => 'Sari', 'rating' => 5, 'is_tampil' => 1]);
    }

    public function test_validasi_ulasan_gagal_saat_data_tidak_valid(): void
    {
        $response = $this->from(route('ulasan'))->post(route('ulasan.store'), [
            'nama_pelanggan' => '',
            'rating' => 6,
            'komentar' => 'ya',
        ]);

        $response->assertRedirect(route('ulasan'));
        $response->assertSessionHasErrors(['nama_pelanggan', 'rating', 'komentar']);
        $this->assertDatabaseCount('ulasan', 0);
    }

    public function test_admin_bisa_membalas_menampilkan_dan_menghapus_ulasan(): void
    {
        $this->actingAs($this->admin());
        $ulasan = Ulasan::create(['nama_pelanggan' => 'Asep', 'rating' => 4, 'komentar' => 'Enak dan murah.', 'is_tampil' => true]);

        $this->get(route('admin.ulasan.index'))->assertStatus(200)->assertSee('Asep')->assertSee('Belum Dibalas');

        $this->patch(route('admin.ulasan.toggleTampil', $ulasan))->assertRedirect(route('admin.ulasan.index'));
        $this->assertDatabaseHas('ulasan', ['id' => $ulasan->id, 'is_tampil' => 0]);

        $this->patch(route('admin.ulasan.reply', $ulasan), [
            'balasan_admin' => 'Hatur nuhun Asep, ditunggu kunjungan berikutnya!',
        ])->assertRedirect(route('admin.ulasan.index'))->assertSessionHas('success');
        $ulasan->refresh();
        $this->assertSame('Hatur nuhun Asep, ditunggu kunjungan berikutnya!', $ulasan->balasan_admin);
        $this->assertNotNull($ulasan->dibalas_pada);

        $this->get(route('admin.ulasan.show', $ulasan))->assertStatus(200)->assertSee('Hatur nuhun Asep');

        $this->patch(route('admin.ulasan.reply', $ulasan), [
            'balasan_admin' => '',
        ])->assertRedirect(route('admin.ulasan.index'));
        $ulasan->refresh();
        $this->assertNull($ulasan->balasan_admin);
        $this->assertNull($ulasan->dibalas_pada);

        $this->delete(route('admin.ulasan.destroy', $ulasan))->assertRedirect(route('admin.ulasan.index'));
        $this->assertDatabaseMissing('ulasan', ['id' => $ulasan->id]);
    }

    public function test_balasan_admin_tampil_di_halaman_ulasan_publik(): void
    {
        Ulasan::create([
            'nama_pelanggan' => 'Dewi',
            'rating' => 5,
            'komentar' => 'Tempatnya nyaman.',
            'is_tampil' => true,
            'balasan_admin' => 'Terima kasih Dewi, kami tunggu kedatangannya lagi.',
            'dibalas_pada' => now(),
        ]);

        $response = $this->get(route('ulasan'));

        $response->assertStatus(200);
        $response->assertSee('Balasan Saung Lembayung');
        $response->assertSee('Terima kasih Dewi, kami tunggu kedatangannya lagi.');
    }
}
