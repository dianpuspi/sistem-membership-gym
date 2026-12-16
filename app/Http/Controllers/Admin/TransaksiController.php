<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'paket'])->latest()->get();

        return view('admin.transaksi.transaksi', compact('transaksis'));
    }

    public function invoice(string $id)
{
    $transaksi = Transaksi::with(['user', 'paket'])->findOrFail($id);

    abort_if($transaksi->status !== 'Lunas', 404);

    return view('admin.transaksi.invoice', compact('transaksi'));
}

    public function show(string $id)
    {
        $transaksi = Transaksi::with(['user', 'paket'])->findOrFail($id);

        return view('admin.transaksi.transaksishow', compact('transaksi'));
    }
}