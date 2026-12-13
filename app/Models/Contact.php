<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp',
        'instagram',
        'google_maps',
        'alamat',
        'email',
        'telepon',
        'jam_buka_weekday',
        'jam_buka_weekend',
    ];

    // Format nomor WhatsApp ke link wa.me (Indonesia)
    public function getWhatsappLinkAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->whatsapp ?? '');
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }
        return 'https://wa.me/' . $digits;
    }

    public function getWhatsappDisplayAttribute(): string
    {
        return $this->whatsapp ?? '-';
    }
}