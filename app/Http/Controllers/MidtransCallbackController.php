<?php

namespace App\Http\Controllers;

use App\Models\Admin\Member;
use App\Models\User\Transaksi;
use Illuminate\Http\Request;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        // verifikasi signature biar nggak bisa dipalsuin
        $signature = hash('sha512',
            $request->order_id . $request->status_code . $request->gross_amount
            . config('services.midtrans.signature_secret_key'));

        if (!hash_equals($signature, (string) $request->signature_key)) {
            abort(403);
        }

        $trx = Transaksi::where('kode_transaksi', $request->order_id)->firstOrFail();
        $status = $request->transaction_status;

        if (in_array($status, ['capture', 'settlement'])) {
            if ($trx->status !== 'Lunas') { // cegah notifikasi dobel ngereset masa aktif
                $bulan = max(1, (int) ($trx->paket->durasi ?? 1));

                // kalau member masih punya masa aktif, masa baru disambung setelahnya
                $aktifLain = Transaksi::where('user_id', $trx->user_id)
                    ->where('id', '!=', $trx->id)
                    ->where('status', 'Lunas')
                    ->whereDate('tanggal_berakhir', '>=', today())
                    ->latest('tanggal_berakhir')
                    ->first();

                $mulai = $aktifLain ? $aktifLain->tanggal_berakhir->copy() : today();

                $trx->update([
                    'status' => 'Lunas',
                    'metode_pembayaran' => $request->payment_type,
                    'tanggal_bayar' => now(),
                    'tanggal_mulai' => $mulai->toDateString(),
                    'tanggal_berakhir' => $mulai->copy()->addMonths($bulan)->toDateString(),
                ]);

                $trx->user->update(['paket_id' => $trx->paket_id]);
            }

            // di luar guard: aman diulang (satu baris member per user)
            try {
                Member::sinkronDariTransaksi($trx->user->transaksiAktif() ?? $trx);
            } catch (\Throwable $e) {
                report($e); // tercatat di laravel.log
            }
        } elseif (in_array($status, ['deny', 'cancel', 'failure'])) {
            $trx->update(['status' => 'Gagal']);
        } elseif ($status === 'expire') {
            $trx->update(['status' => 'Kadaluarsa']);
        }

        return response()->json(['ok' => true]);
    }
}