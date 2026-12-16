<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Paket;
use App\Models\User\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class BayarUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['paket_id' => 'required|exists:pakets,id']);

        $paket = Paket::where('status', 'Aktif')->findOrFail($request->paket_id);
        $user = Auth::user();

        if ($aktif = User::find($user->id)->transaksiAktif()) {
            return redirect()->route('user.membership')
                ->with('error', 'Membership kamu masih aktif sampai '
                    . $aktif->tanggal_berakhir->translatedFormat('d F Y')
                    . '. Kamu bisa beli paket baru setelah masa aktif habis.');
        }

        $trx = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('YmdHis') . '-' . $user->id,
            'user_id' => $user->id,
            'paket_id' => $paket->id,
            'jumlah' => $paket->harga, // dari database, bukan dari form
            'status' => 'Pending',
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $trx->update([
            'snap_token' => Snap::getSnapToken([
                'transaction_details' => [
                    'order_id' => $trx->kode_transaksi,
                    'gross_amount' => $trx->jumlah,
                ],
                'item_details' => [[
                    'id' => $paket->id,
                    'price' => $paket->harga,
                    'quantity' => 1,
                    'name' => 'Paket ' . $paket->nama,
                ]],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->no_hp,
                ],
            ]),
        ]);

        return redirect()->route('user.bayar', $trx);
    }

    public function show(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id(), 403);

        // sudah bukan Pending (Lunas, Gagal, Kadaluarsa): nggak bisa dibayar lagi
        if ($transaksi->status !== 'Pending') {
            return redirect()->route('user.status-pembayaran', $transaksi);
        }

        // membership masih aktif: Pending lama nggak boleh dilanjutkan
        if ($aktif = User::find(Auth::id())->transaksiAktif()) {
            return redirect()->route('user.riwayat-pembayaran')
                ->with('error', 'Membership kamu masih aktif sampai '
                    . $aktif->tanggal_berakhir->translatedFormat('d F Y')
                    . '. Transaksi ini tidak bisa dilanjutkan.');
        }

        return view('user.bayar', compact('transaksi'));
    }
}