<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RiwayatPembayaranUserController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('paket')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $aktif = User::find(Auth::id())->transaksiAktif();

        return view('user.riwayat-pembayaran', compact('transaksis', 'aktif'));
    }

    public function show(Transaksi $transaksi)
{
    abort_if($transaksi->user_id !== Auth::id(), 403);

    $transaksi->load('paket');
    $aktif = User::find(Auth::id())->transaksiAktif();

    return view('user.riwayat-pembayaranshow', compact('transaksi', 'aktif'));
}
}