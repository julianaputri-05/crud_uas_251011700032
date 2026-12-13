<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_menu_crud_json(): void
    {
        $create = $this->postJson('/api/menu', [
            'nama_menu' => 'Nasi Timbel API',
            'kategori' => 'Makanan Utama',
            'harga' => 25000,
            'deskripsi' => 'Menu enak untuk testing API.',
            'is_rekomendasi' => true,
            'level_pedas' => 1,
        ]);
        $create->assertStatus(201)->assertJsonPath('success', true);
        $id = $create->json('data.id_menu');

        $this->getJson('/api/menu')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/menu/' . $id)->assertOk()->assertJsonPath('data.nama_menu', 'Nasi Timbel API');

        $this->putJson('/api/menu/' . $id, [
            'nama_menu' => 'Nasi Timbel API Update',
            'kategori' => 'Makanan Utama',
            'harga' => 28000,
            'deskripsi' => 'Menu enak untuk testing API update.',
            'is_rekomendasi' => false,
            'level_pedas' => 0,
        ])->assertOk()->assertJsonPath('data.nama_menu', 'Nasi Timbel API Update');

        $this->deleteJson('/api/menu/' . $id)->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('menu', ['id_menu' => $id]);
    }

    public function test_api_user_crud_json(): void
    {
        $create = $this->postJson('/api/users', [
            'name' => 'User API',
            'username' => 'userapi',
            'email' => 'userapi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $create->assertStatus(201)->assertJsonPath('success', true);
        $id = $create->json('data.id');

        $this->getJson('/api/users')->assertOk()->assertJsonPath('success', true);
        $this->putJson('/api/users/' . $id, [
            'name' => 'User API Updated',
            'username' => 'userapi2',
            'email' => 'userapi2@example.com',
        ])->assertOk()->assertJsonPath('data.username', 'userapi2');

        $this->deleteJson('/api/users/' . $id)->assertOk()->assertJsonPath('success', true);
    }

    public function test_api_contact_crud_json(): void
    {
        $create = $this->postJson('/api/contacts', [
            'whatsapp' => '083835743695',
            'instagram' => 'https://www.instagram.com/saungkuringsholehiskandar?lqvp=MWdwbnk1Z25lNTl5Zg==',
            'google_maps' => '[GANTI_DENGAN_LINK_GOOGLE_MAPS]',
            'alamat' => 'Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat',
            'email' => 'halo@saunglembayung.id',
            'telepon' => '(022) 700-1234',
            'jam_buka_weekday' => 'Senin - Jumat: 10.00 - 22.00 WIB',
            'jam_buka_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
        ]);
        $create->assertStatus(201)->assertJsonPath('success', true);
        $id = $create->json('data.id');

        $this->getJson('/api/contacts/' . $id)->assertOk()->assertJsonPath('data.whatsapp', '083835743695');
        $this->putJson('/api/contacts/' . $id, [
            'whatsapp' => '083835743695',
            'instagram' => 'https://www.instagram.com/saungkuringsholehiskandar?lqvp=MWdwbnk1Z25lNTl5Zg==',
            'google_maps' => '[GANTI_DENGAN_LINK_GOOGLE_MAPS]',
            'alamat' => 'Alamat Update',
            'email' => 'halo@saunglembayung.id',
            'telepon' => '(022) 700-1234',
            'jam_buka_weekday' => 'Senin - Jumat: 10.00 - 22.00 WIB',
            'jam_buka_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
        ])->assertOk()->assertJsonPath('data.alamat', 'Alamat Update');

        $this->deleteJson('/api/contacts/' . $id)->assertOk()->assertJsonPath('success', true);
    }
}