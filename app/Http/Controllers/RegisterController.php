<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        $data['role'] = 'member';

        $user = User::create($data);
        Auth::login($user);

        return redirect()->route('user.dashboard');
    }
}