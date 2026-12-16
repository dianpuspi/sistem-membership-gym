<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    public const BENEFITS = [
        'Akses Alat Gym Lengkap',
        'Loker & Kamar Mandi',
        'Air Minum Gratis',
        'Handuk Gratis',
        'Souvenir Eksklusif Tumblr Gymora',
        'Akses Sauna & Area VIP',
    ];

    protected $fillable = ['nama', 'harga', 'durasi', 'kategori', 'status'];

    protected $casts = ['kategori' => 'array'];
}