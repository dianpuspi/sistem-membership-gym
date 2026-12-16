<?php

namespace App\Models;

use App\Models\Admin\Paket;
use App\Models\User\Transaksi;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'no_hp', 'password', 'role', 'paket_id'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function transaksiAktif()
    {
        return $this->transaksis()
            ->where('status', 'Lunas')
            ->whereDate('tanggal_berakhir', '>=', today())
            ->latest('tanggal_berakhir')
            ->first();
    }
}