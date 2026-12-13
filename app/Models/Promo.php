<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promo extends Model
{
    use HasFactory;

    protected $table = 'promo';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'kode_promo',
        'diskon_label',
        'berlaku_sampai',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_sampai' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function getGambarUrlAttribute(): string
    {
        $path = $this->gambar;
        if (!$path) {
            return asset('images/suasana.jpeg');
        }
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }
        if (file_exists(storage_path('app/public/' . $path))) {
            return url('/storage/' . $path);
        }
        return asset('images/suasana.jpeg');
    }

    public function getBerlakuSampaiFormatAttribute(): string
    {
        return $this->berlaku_sampai ? $this->berlaku_sampai->translatedFormat('d F Y') : '-';
    }
}
