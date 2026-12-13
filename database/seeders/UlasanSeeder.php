<?php

namespace Database\Seeders;

use App\Models\Ulasan;
use Illuminate\Database\Seeder;

class UlasanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_pelanggan' => 'Rina Marlina', 'rating' => 5, 'komentar' => 'Nasi liwetnya wangi banget, sambal dadaknya segar. Suasananya bikin betah kayak makan di kampung sendiri.', 'is_tampil' => true],
            ['nama_pelanggan' => 'Dedi Saputra', 'rating' => 5, 'komentar' => 'Ayam bakarnya empuk dan bumbunya meresap. Porsi pas, harga masih ramah di kantong.', 'is_tampil' => true],
            ['nama_pelanggan' => 'Ayu Puspita', 'rating' => 4, 'komentar' => 'Tempatnya nyaman buat kumpul keluarga. Es cendolnya manisnya pas, segar banget siang-siang.', 'is_tampil' => true],
            ['nama_pelanggan' => 'Fajar Ramdani', 'rating' => 5, 'komentar' => 'Suka sama karedoknya, sayurnya fresh dan bumbu kacangnya gurih. Pelayanannya juga ramah.', 'is_tampil' => true],
            ['nama_pelanggan' => 'Siti Nurhaliza', 'rating' => 4, 'komentar' => 'Menu Sundanya lengkap dan rasanya otentik. Bakal balik lagi buat coba pepes ikan jambal.', 'is_tampil' => true],
        ];

        foreach ($items as $item) {
            Ulasan::updateOrCreate(
                ['nama_pelanggan' => $item['nama_pelanggan'], 'komentar' => $item['komentar']],
                $item
            );
        }
    }
}
