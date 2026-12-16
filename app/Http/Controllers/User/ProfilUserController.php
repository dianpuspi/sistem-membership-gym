<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfilUserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $member = Member::where('user_id', $user->id)->first();

        return view('user.profil', compact('user', 'member'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('user.profilupdate', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $data = $request->validate([
            'name'  => 'required|min:3|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'required|max:20',
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($data);

        // data di tabel members ikut disamakan
        Member::where('user_id', $user->id)->update([
            'nama'  => $data['name'],
            'no_hp' => $data['no_hp'],
        ]);

        return redirect()->route('user.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function gantiPassword()
    {
        return view('user.passwordupdate');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'min:6', 'confirmed'],
        ], [
            'password_lama.required'         => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required'              => 'Password baru wajib diisi.',
            'password.min'                   => 'Password baru minimal 6 karakter.',
            'password.confirmed'             => 'Konfirmasi password baru tidak sama.',
        ]);

        // otomatis ke-hash dari cast 'hashed' di model User
        User::findOrFail(Auth::id())->update(['password' => $data['password']]);

        return redirect()->route('user.profil')->with('success', 'Password berhasil diubah.');
    }
}