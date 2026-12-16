<?php

namespace App\Models\Admin;

use App\Models\User;
use App\Models\User\Transaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Member extends Model
{
    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'no_hp',
        'paket',
        'durasi',
        'mulai',
        'berakhir',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Status buat ditampilkan: otomatis Expired kalau tanggal berakhir sudah lewat
    public function getStatusTampilAttribute(): string
    {
        if ($this->berakhir && Carbon::parse($this->berakhir)->lt(today())) {
            return 'Expired';
        }

        return $this->status;
    }

    public static function kodeBerikutnya(): string
    {
        $terakhir = static::latest('id')->first();
        $nomor = $terakhir ? ((int) substr($terakhir->kode, 4)) + 1 : 1;

        return 'GYM-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }

    // Dipanggil saat transaksi Lunas: bikin member baru atau perbarui yang sudah ada
    public static function sinkronDariTransaksi(Transaksi $trx): self
    {
        $user = $trx->user;

        $member = static::firstOrNew(['user_id' => $user->id]);

        if (!$member->exists) {
            $member->kode = static::kodeBerikutnya();
        }

        $member->fill([
            'nama' => $user->name,
            'no_hp' => $user->no_hp ?? '-',
            'paket' => $trx->paket->nama ?? null,
            'durasi' => $trx->paket->durasi ?? null,
            'mulai' => $trx->tanggal_mulai?->toDateString(),
            'berakhir' => $trx->tanggal_berakhir?->toDateString(),
            'status' => 'Aktif',
        ])->save();

        return $member;
    }
}