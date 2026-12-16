<?php

namespace App\Http\Controllers;

use App\Models\Admin\Paket;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $pakets = Paket::where('status', 'Aktif')->orderBy('harga')->get();
        $benefits = Paket::BENEFITS;

        return view('landing.pricing', compact('pakets', 'benefits'));
    }
}
