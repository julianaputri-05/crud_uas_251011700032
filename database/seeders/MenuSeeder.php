<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_menu' => 'Nasi Liwet Sunda Komplit',
                'kategori' => 'Makanan Utama',
                'harga' => 35000,
                'deskripsi' => 'Nasi liwet pulen dimasak dengan santan, serai, dan daun salam, disajikan komplit bersama ayam goreng, tahu, tempe, ikan asin, lalapan, dan sambal dadak segar.',
                'is_rekomendasi' => true,
                'level_pedas' => 1,
            ],
            [
                'nama_menu' => 'Nasi Timbel Komplit',
                'kategori' => 'Makanan Utama',
                'harga' => 32000,
                'deskripsi' => 'Nasi hangat dibungkus daun pisang harum, disajikan dengan ayam goreng lengkuas, tahu tempe, sayur asem, lalapan, dan sambal terasi.',
                'is_rekomendasi' => true,
                'level_pedas' => 1,
            ],
            [
                'nama_menu' => 'Ayam Goreng Lengkuas',
                'kategori' => 'Lauk Pauk',
                'harga' => 28000,
                'deskripsi' => 'Ayam kampung digoreng renyah dengan taburan serundeng lengkuas berbumbu rempah khas Sunda yang gurih dan wangi.',
                'is_rekomendasi' => true,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Gurame Bakar Kecap',
                'kategori' => 'Lauk Pauk',
                'harga' => 65000,
                'deskripsi' => 'Ikan gurame segar dibakar perlahan dengan olesan kecap manis pedas, disajikan dengan sambal kecap dan lalapan mentimun.',
                'is_rekomendasi' => true,
                'level_pedas' => 2,
            ],
            [
                'nama_menu' => 'Pepes Ikan Mas',
                'kategori' => 'Lauk Pauk',
                'harga' => 30000,
                'deskripsi' => 'Ikan mas berbumbu rempah komplet, dibungkus daun pisang lalu dikukus dan dibakar hingga bumbu meresap sempurna.',
                'is_rekomendasi' => false,
                'level_pedas' => 2,
            ],
            [
                'nama_menu' => 'Sayur Asem Sunda',
                'kategori' => 'Sayur & Lalap',
                'harga' => 15000,
                'deskripsi' => 'Sayur asem segar dengan isian labu siam, kacang panjang, jagung manis, melinjo, dan daun melinjo dalam kuah asam yang menyegarkan.',
                'is_rekomendasi' => false,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Karedok Leunca',
                'kategori' => 'Sayur & Lalap',
                'harga' => 18000,
                'deskripsi' => 'Salad khas Sunda dari sayuran mentah segar seperti kacang panjang, timun, tauge, dan leunca yang disiram bumbu kacang kencur.',
                'is_rekomendasi' => false,
                'level_pedas' => 1,
            ],
            [
                'nama_menu' => 'Lalapan Sambal Dadak',
                'kategori' => 'Sayur & Lalap',
                'harga' => 12000,
                'deskripsi' => 'Aneka lalapan segar pilihan (timun, kol, kemangi, leunca) disajikan dengan sambal dadak terasi yang ditumbuk dadakan.',
                'is_rekomendasi' => false,
                'level_pedas' => 3,
            ],
            [
                'nama_menu' => 'Tahu Sumedang Goreng',
                'kategori' => 'Camilan',
                'harga' => 10000,
                'deskripsi' => 'Tahu Sumedang asli dengan kulit renyah dan isi lembut kopong, disajikan hangat bersama cabai rawit hijau dan sambal kecap.',
                'is_rekomendasi' => false,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Colenak',
                'kategori' => 'Camilan',
                'harga' => 16000,
                'deskripsi' => 'Tape singkong bakar khas Bandung yang dicocol ke dalam saus gula merah kelapa kental, manis legit menggugah selera.',
                'is_rekomendasi' => true,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Es Cendol Elizabeth',
                'kategori' => 'Minuman',
                'harga' => 14000,
                'deskripsi' => 'Minuman segar cendol tepung beras pandan dengan santan, gula aren cair, dan es serut, manis sejuk khas kaki lima legendaris.',
                'is_rekomendasi' => true,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Bandrek Susu Jahe',
                'kategori' => 'Minuman',
                'harga' => 13000,
                'deskripsi' => 'Minuman hangat tradisional dari jahe bakar, gula aren, dan susu kental manis dengan aroma rempah kayu manis dan pandan.',
                'is_rekomendasi' => false,
                'level_pedas' => 1,
            ],
            [
                'nama_menu' => 'Es Goyobod',
                'kategori' => 'Dessert',
                'harga' => 15000,
                'deskripsi' => 'Es campur khas Garut berisi hunkwe, alpukat, kelapa muda, dan roti tawar dalam kuah santan gula aren yang creamy.',
                'is_rekomendasi' => false,
                'level_pedas' => 0,
            ],
            [
                'nama_menu' => 'Surabi Oncom Keju',
                'kategori' => 'Dessert',
                'harga' => 12000,
                'deskripsi' => 'Surabi adonan tepung beras yang dimasak di tungku tanah liat, topping oncom pedas gurih berpadu lelehan keju.',
                'is_rekomendasi' => false,
                'level_pedas' => 1,
            ],
        ];

        foreach ($items as $item) {
            $item['gambar'] = $this->generatePlaceholder($item['nama_menu'], $item['kategori']);
            Menu::updateOrCreate(['nama_menu' => $item['nama_menu']], $item);
        }
    }

    // Membuat placeholder SVG lokal agar tampilan tetap bagus tanpa internet
    private function generatePlaceholder(string $nama, string $kategori): string
    {
        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($nama));
        $slug = trim($slug, '-');
        $filename = "menu/{$slug}.svg";

        $palettes = [
            'Makanan Utama' => ['#3B1D6E', '#6C3FC5', '#C9B6F2'],
            'Lauk Pauk'     => ['#4A206F', '#7A4FC9', '#D6C6F5'],
            'Sayur & Lalap' => ['#5A2D82', '#8B5FD6', '#E3D8FA'],
            'Camilan'       => ['#3F2268', '#6A45B5', '#CBB9EF'],
            'Minuman'       => ['#2E1A55', '#5C3AA8', '#BBA8E6'],
            'Dessert'       => ['#4C2875', '#7C54C4', '#D9CCF2'],
        ];
        $p = $palettes[$kategori] ?? ['#3B1D6E', '#6C3FC5', '#C9B6F2'];
        $initial = mb_strtoupper(mb_substr($nama, 0, 1));
        $safeName = htmlspecialchars($nama, ENT_XML1);
        $safeKat = htmlspecialchars($kategori, ENT_XML1);

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:{$p[0]};stop-opacity:1" />
      <stop offset="100%" style="stop-color:{$p[1]};stop-opacity:1" />
    </linearGradient>
    <pattern id="batik" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
      <circle cx="40" cy="40" r="28" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.25"/>
      <circle cx="40" cy="40" r="14" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.2"/>
      <circle cx="0" cy="0" r="28" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.15"/>
      <circle cx="80" cy="0" r="28" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.15"/>
      <circle cx="0" cy="80" r="28" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.15"/>
      <circle cx="80" cy="80" r="28" fill="none" stroke="{$p[2]}" stroke-width="0.8" opacity="0.15"/>
      <path d="M40 12 L48 40 L40 68 L32 40 Z" fill="{$p[2]}" opacity="0.07"/>
    </pattern>
    <filter id="shadow" x="-5%" y="-5%" width="110%" height="120%">
      <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="#000" flood-opacity="0.25"/>
    </filter>
  </defs>
  <rect width="800" height="600" fill="url(#bg)"/>
  <rect width="800" height="600" fill="url(#batik)"/>
  <ellipse cx="620" cy="120" rx="220" ry="220" fill="{$p[2]}" opacity="0.07"/>
  <ellipse cx="100" cy="520" rx="180" ry="180" fill="{$p[2]}" opacity="0.07"/>
  <g filter="url(#shadow)">
    <circle cx="400" cy="250" r="110" fill="none" stroke="{$p[2]}" stroke-width="2" opacity="0.5"/>
    <circle cx="400" cy="250" r="96" fill="{$p[0]}" opacity="0.35" stroke="{$p[2]}" stroke-width="1"/>
    <text x="400" y="275" font-family="Georgia, 'Times New Roman', serif" font-size="100" fill="{$p[2]}" text-anchor="middle" opacity="0.95">{$initial}</text>
  </g>
  <text x="400" y="420" font-family="Georgia, 'Times New Roman', serif" font-size="34" fill="#FAF8FF" text-anchor="middle" font-weight="bold">{$safeName}</text>
  <rect x="300" y="445" rx="18" ry="18" width="200" height="36" fill="{$p[2]}" opacity="0.25"/>
  <text x="400" y="469" font-family="Arial, Helvetica, sans-serif" font-size="16" fill="{$p[2]}" text-anchor="middle" letter-spacing="2">{$safeKat}</text>
  <text x="400" y="560" font-family="Georgia, serif" font-size="20" fill="{$p[2]}" text-anchor="middle" opacity="0.5" letter-spacing="6">SAUNG LEMBAYUNG</text>
  <line x1="260" y1="545" x2="330" y2="545" stroke="{$p[2]}" stroke-width="1" opacity="0.35"/>
  <line x1="470" y1="545" x2="540" y2="545" stroke="{$p[2]}" stroke-width="1" opacity="0.35"/>
</svg>
SVG;

        Storage::disk('public')->put($filename, $svg);
        return $filename;
    }
}
