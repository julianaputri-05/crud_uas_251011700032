<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::updateOrCreate(
            ['whatsapp' => '083835743695'],
            [
                'whatsapp' => '083835743695',
                'instagram' => 'https://www.instagram.com/saungkuringsholehiskandar?lqvp=MWdwbnk1Z25lNTl5Zg==',
                'google_maps' => '[GANTI_DENGAN_LINK_GOOGLE_MAPS]',
                'alamat' => 'Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat',
                'email' => 'halo@saunglembayung.id',
                'telepon' => '(022) 700-1234',
                'jam_buka_weekday' => 'Senin - Jumat: 10.00 - 22.00 WIB',
                'jam_buka_weekend' => 'Sabtu - Minggu: 09.00 - 23.00 WIB',
            ]
        );
    }
}