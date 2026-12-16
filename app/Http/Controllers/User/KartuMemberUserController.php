<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KartuMemberUserController extends Controller
{
    public function index()
    {
        return view('user.kartu-member');
    }
}
