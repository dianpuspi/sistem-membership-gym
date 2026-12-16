<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Paket;
use App\Models\User\Transaksi;

class MembershipUserController extends Controller
{
    public function index()
    {
        $pakets = Paket::where('status', 'Aktif')->orderBy('harga')->get();
        $benefits = Paket::BENEFITS;

        $aktif = Transaksi::with('paket')
            ->where('user_id', Auth::id())
            ->where('status', 'Lunas')
            ->whereDate('tanggal_berakhir', '>=', today())
            ->latest('tanggal_berakhir')
            ->first();

        return view('user.membership', compact('pakets', 'benefits', 'aktif'));
    }
}