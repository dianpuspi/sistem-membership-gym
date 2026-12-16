<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\Transaksi;
use Illuminate\Support\Facades\Auth;

class InvoiceUserController extends Controller
{
    public function show(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id(), 403);
        abort_if($transaksi->status !== 'Lunas', 404);

        return view('user.invoice', compact('transaksi'));
    }
}