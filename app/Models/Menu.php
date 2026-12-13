<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'is_rekomendasi',
        'level_pedas',
    ];

    protected $casts = [
        'is_rekomendasi' => 'boolean',
        'harga' => 'integer',
        'level_pedas' => 'integer',
    ];

    // Daftar kategori yang dipakai di form dan validasi
    public const KATEGORI = [
        'Makanan Utama',
        'Lauk Pauk',
        'Sayur & Lalap',
        'Camilan',
        'Minuman',
        'Dessert',
    ];

    // Format harga ke Rupiah untuk tampilan
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // URL gambar dengan fallback SVG placeholder lokal
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        // Fallback ke foto suasana bawaan
        return asset('images/suasana.jpeg');
    }
}
