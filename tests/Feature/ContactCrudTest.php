<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['username' => 'admin', 'password' => 'admin123']);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'whatsapp' => '083835743695',
            'instagram' => 'https://www.instagram.com/saungkuringsholehiskandar?lqvp=MWdwbnk1Z25lNTl5Zg==',
            'google_maps' => '[GANTI_DENGAN_LINK_GOOGLE_MAPS]',
            'alamat' => 'Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat',
            'email' => 'halo@saunglembayung.id',
            'telepon' => '(022) 700-1234',
            'jam_buka_weekday' => 'Senin - Jumat: 10.00 - 22.00 WIB',
            'jam_buka_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
        ], $override);
    }

    public function test_admin_bisa_melihat_daftar_kontak(): void
    {
        $this->actingAs($this->admin());
        Contact::create($this->payload());
        $this->get(route('admin.contacts.index'))->assertStatus(200)->assertSee('Data Kontak');
    }

    public function test_admin_bisa_menambah_kontak(): void
    {
        $this->actingAs($this->admin());
        $response = $this->post(route('admin.contacts.store'), $this->payload());
        $response->assertRedirect(route('admin.contacts.index'));
        $this->assertDatabaseHas('contacts', ['whatsapp' => '083835743695']);
    }

    public function test_validasi_kontak_gagal_saat_data_kosong(): void
    {
        $this->actingAs($this->admin());
        $response = $this->from(route('admin.contacts.create'))->post(route('admin.contacts.store'), []);
        $response->assertRedirect(route('admin.contacts.create'));
        $response->assertSessionHasErrors(['whatsapp', 'instagram', 'google_maps', 'alamat']);
    }

    public function test_admin_bisa_update_dan_hapus_kontak(): void
    {
        $this->actingAs($this->admin());
        $contact = Contact::create($this->payload());

        $response = $this->put(route('admin.contacts.update', $contact), $this->payload(['alamat' => 'Alamat Baru']));
        $response->assertRedirect(route('admin.contacts.index'));
        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'alamat' => 'Alamat Baru']);

        $response = $this->delete(route('admin.contacts.destroy', $contact));
        $response->assertRedirect(route('admin.contacts.index'));
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_halaman_publik_menampilkan_kontak_dari_database(): void
    {
        Contact::create($this->payload());

        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee('https://wa.me/6283835743695');

        $kontak = $this->get(route('kontak'));
        $kontak->assertStatus(200);
        $kontak->assertSee('083835743695');
        $kontak->assertSee('https://wa.me/6283835743695');
        $kontak->assertSee('saungkuringsholehiskandar');
        $kontak->assertSee('Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat');
    }
}