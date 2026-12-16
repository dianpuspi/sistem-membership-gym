<?php

namespace App\Http\Controllers;

use App\Models\Admin\Paket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = Paket::where('status', 'Aktif')->get();
        $benefits = Paket::BENEFITS;
        return view('landing.home', compact('pakets', 'benefits'));
    }
}
