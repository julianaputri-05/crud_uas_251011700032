<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;

    protected $table = 'ulasan';

    protected $fillable = [
        'nama_pelanggan',
        'rating',
        'komentar',
        'is_tampil',
        'balasan_admin',
        'dibalas_pada',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_tampil' => 'boolean',
            'dibalas_pada' => 'datetime',
        ];
    }
}
