<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCrudTest extends TestCase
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

    public function test_admin_bisa_melihat_daftar_user(): void
    {
        $this->actingAs($this->admin());
        $this->get(route('admin.users.index'))->assertStatus(200)->assertSee('Data User');
    }

    public function test_admin_bisa_menambah_user(): void
    {
        $this->actingAs($this->admin());
        $response = $this->post(route('admin.users.store'), [
            'name' => 'Petugas Baru',
            'username' => 'petugas1',
            'email' => 'petugas@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['username' => 'petugas1', 'email' => 'petugas@example.com']);
    }

    public function test_validasi_user_gagal_saat_data_kosong(): void
    {
        $this->actingAs($this->admin());
        $response = $this->from(route('admin.users.create'))->post(route('admin.users.store'), []);
        $response->assertRedirect(route('admin.users.create'));
        $response->assertSessionHasErrors(['name', 'username', 'password']);
    }

    public function test_admin_bisa_update_user_tanpa_ganti_password(): void
    {
        $this->actingAs($this->admin());
        $user = User::factory()->create(['username' => 'lama', 'name' => 'Nama Lama']);
        $oldHash = $user->password;

        $response = $this->put(route('admin.users.update', $user), [
            'name' => 'Nama Baru',
            'username' => 'baru',
            'email' => 'baru@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $user->refresh();
        $this->assertEquals('Nama Baru', $user->name);
        $this->assertEquals('baru', $user->username);
        $this->assertEquals($oldHash, $user->password);
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $response = $this->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}