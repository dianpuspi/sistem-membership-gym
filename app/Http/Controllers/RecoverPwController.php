<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecoverPwController extends Controller
{
    public function index()
    {
        return view('auth.recover-pw');
    }
}
