<?php

namespace App\Models\User;

use App\Models\Admin\Paket;
use App\Models\User as UserModel;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi', 'user_id', 'paket_id', 'jumlah', 'snap_token',
        'metode_pembayaran', 'status', 'tanggal_bayar', 'tanggal_mulai', 'tanggal_berakhir',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(UserModel::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}