<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuCrudTest extends TestCase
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

    public function test_guest_diarahkan_ke_login_saat_akses_admin(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));

        $this->get(route('admin.menu.index'))->assertRedirect(route('login'));
    }

    public function test_halaman_publik_bisa_diakses_tanpa_login(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Saung Lembayung');
        $response->assertSee('Rasa Autentik Parahyangan');

        $this->get(route('menu'))->assertStatus(200);
        $this->get(route('kontak'))->assertStatus(200);
        $this->get(route('tentang'))->assertStatus(200);
    }

    public function test_halaman_menu_publik_menampilkan_data_menu_dengan_pagination(): void
    {
        Menu::factory()->count(12)->create(['kategori' => 'Makanan Utama']);

        $response = $this->get(route('menu'));

        $response->assertStatus(200);
        $response->assertSee('Menu Kami');
        $response->assertViewHas('menu', function ($menu) {
            return $menu->count() === 10 && $menu->total() === 12;
        });
    }

    public function test_login_berhasil_dengan_username_dan_password_benar(): void
    {
        $user = $this->admin();

        $response = $this->post(route('login.submit'), [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->admin();

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'username' => 'admin',
            'password' => 'salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_bisa_melihat_daftar_menu(): void
    {
        $this->actingAs($this->admin());
        Menu::factory()->count(2)->create();

        $response = $this->get(route('admin.menu.index'));
        $response->assertStatus(200);
        $response->assertSee('Data Menu Restoran');
    }

    public function test_admin_bisa_menambah_menu_dengan_gambar(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $file = UploadedFile::fake()->image('nasi-liwet.jpg', 800, 600);

        $response = $this->post(route('admin.menu.store'), [
            'nama_menu' => 'Nasi Liwet Sunda Komplit',
            'kategori' => 'Makanan Utama',
            'harga' => 35000,
            'deskripsi' => 'Nasi liwet pulen khas Sunda dengan lauk lengkap.',
            'gambar' => $file,
            'is_rekomendasi' => 1,
            'level_pedas' => 1,
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $response->assertSessionHas('success');

        $menu = Menu::where('nama_menu', 'Nasi Liwet Sunda Komplit')->first();
        $this->assertNotNull($menu);
        $this->assertEquals(35000, $menu->harga);
        $this->assertTrue($menu->is_rekomendasi);
        Storage::disk('public')->assertExists($menu->gambar);
    }

    public function test_validasi_gagal_saat_tambah_menu_kosong(): void
    {
        $this->actingAs($this->admin());

        $response = $this->from(route('admin.menu.create'))->post(route('admin.menu.store'), []);

        $response->assertRedirect(route('admin.menu.create'));
        $response->assertSessionHasErrors(['nama_menu', 'kategori', 'harga', 'deskripsi', 'gambar']);
    }

    public function test_admin_bisa_melihat_detail_menu(): void
    {
        $this->actingAs($this->admin());
        $menu = Menu::factory()->create(['nama_menu' => 'Karedok Leunca']);

        $response = $this->get(route('admin.menu.show', $menu));
        $response->assertStatus(200);
        $response->assertSee('Karedok Leunca');
    }

    public function test_admin_bisa_update_menu_dan_ganti_gambar(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $oldFile = UploadedFile::fake()->image('lama.jpg');
        $oldPath = $oldFile->store('menu', 'public');
        $menu = Menu::factory()->create([
            'nama_menu' => 'Menu Lama',
            'kategori' => 'Camilan',
            'harga' => 10000,
            'deskripsi' => 'Deskripsi lama yang cukup panjang.',
            'gambar' => $oldPath,
        ]);

        $newFile = UploadedFile::fake()->image('baru.jpg');
        $response = $this->put(route('admin.menu.update', $menu), [
            'nama_menu' => 'Menu Baru',
            'kategori' => 'Minuman',
            'harga' => 15000,
            'deskripsi' => 'Deskripsi baru yang sudah diperbarui.',
            'gambar' => $newFile,
            'is_rekomendasi' => 0,
            'level_pedas' => 0,
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $response->assertSessionHas('success');

        $menu->refresh();
        $this->assertEquals('Menu Baru', $menu->nama_menu);
        $this->assertEquals('Minuman', $menu->kategori);
        $this->assertEquals(15000, $menu->harga);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($menu->gambar);
    }

    public function test_admin_bisa_menghapus_menu(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $file = UploadedFile::fake()->image('hapus.jpg');
        $path = $file->store('menu', 'public');
        $menu = Menu::factory()->create(['gambar' => $path]);

        $response = $this->delete(route('admin.menu.destroy', $menu));

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseMissing('menu', ['id_menu' => $menu->id_menu]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_validasi_gagal_saat_update_data_tidak_valid(): void
    {
        $this->actingAs($this->admin());
        $menu = Menu::factory()->create();

        $response = $this->from(route('admin.menu.edit', $menu))->put(route('admin.menu.update', $menu), [
            'nama_menu' => '',
            'kategori' => 'Kategori Aneh',
            'harga' => 100,
            'deskripsi' => 'pendek',
        ]);

        $response->assertRedirect(route('admin.menu.edit', $menu));
        $response->assertSessionHasErrors(['nama_menu', 'kategori', 'harga', 'deskripsi']);
    }

    public function test_export_pdf_mengembalikan_response_pdf(): void
    {
        $this->actingAs($this->admin());
        Menu::factory()->count(3)->create();

        $response = $this->get(route('admin.menu.exportPdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = $this->admin();
        $this->actingAs($user);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
