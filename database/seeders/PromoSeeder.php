<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Paket Nasi Liwet Saung',
                'deskripsi' => 'Paket makan bareng untuk 5 orang dengan 5 porsi Nasi Liwet Sunda Komplit. Harga normal Rp175.000, kini cukup Rp145.000, hemat Rp30.000. Berlaku untuk makan di tempat, selama persediaan masih ada.',
                'gambar' => 'images/seed/menu-nasi-liwet.svg',
                'kode_promo' => 'LIWETHEMAT',
                'diskon_label' => 'Hemat Rp30.000',
                'berlaku_sampai' => now()->addDays(30)->toDateString(),
                'is_aktif' => true,
            ],
            [
                'judul' => 'Ngopi Sore Sunda',
                'deskripsi' => 'Diskon 20% untuk teman soremu: Es Cendol Elizabeth dari Rp14.000 jadi Rp11.200, Bandrek Susu Jahe dari Rp13.000 jadi Rp10.400, dan Colenak dari Rp16.000 jadi Rp12.800. Berlaku setiap hari pukul 14.00 sampai 17.00 WIB.',
                'gambar' => 'images/seed/menu-cendol.svg',
                'kode_promo' => 'SOREMANIS',
                'diskon_label' => 'Diskon 20%',
                'berlaku_sampai' => now()->addDays(14)->toDateString(),
                'is_aktif' => true,
            ],
            [
                'judul' => 'Paket Sambal Dadak',
                'deskripsi' => 'Beli 2 porsi menu utama apa saja, gratis 1 Lalapan Sambal Dadak senilai Rp12.000. Contoh: 2 Nasi Liwet Sunda Komplit seharga Rp70.000 sudah termasuk bonus sambal dadak dan lalapan. Berlaku untuk makan di tempat dan tidak dapat digabung dengan promo lain.',
                'gambar' => 'images/seed/menu-sambal-dadak.svg',
                'kode_promo' => 'DADAKSEGAR',
                'diskon_label' => 'Beli 2 Gratis 1',
                'berlaku_sampai' => now()->addDays(45)->toDateString(),
                'is_aktif' => true,
            ],
            [
                'judul' => 'Weekend Keluarga',
                'deskripsi' => 'Diskon 15% untuk total transaksi minimal Rp150.000 setiap Sabtu dan Minggu. Contoh: Gurame Bakar Kecap Rp65.000, 2 Nasi Liwet Sunda Komplit Rp70.000, dan Sayur Asem Sunda Rp15.000 (total Rp150.000) cukup dibayar Rp127.500, hemat Rp22.500.',
                'gambar' => 'images/seed/menu-ayam-bakar.svg',
                'kode_promo' => 'KELUARGASUNDA',
                'diskon_label' => 'Diskon 15%',
                'berlaku_sampai' => now()->addDays(60)->toDateString(),
                'is_aktif' => true,
            ],
        ];

        foreach ($items as $item) {
            $promo = Promo::firstOrNew(['judul' => $item['judul']]);
            $promo->fill(collect($item)->except('gambar')->all());

            if (! $promo->exists) {
                $promo->gambar = $item['gambar'];
            }

            $promo->save();
        }
    }
}
