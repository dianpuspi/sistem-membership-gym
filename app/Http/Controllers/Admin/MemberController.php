<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Member;
use App\Models\Admin\Paket;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();
        return view('admin.member.member', compact('members'));
    }

    public function create()
    {
        $pakets = Paket::where('status', 'Aktif')->get();
        // Otomatis membuat kode member berikutnya (misal: GYM-0001)
        $kodeOtomatis = Member::kodeBerikutnya();

        return view('admin.member.membercreate', compact('pakets', 'kodeOtomatis'));
    }

    public function store(Request $request)
    {
        Member::create($this->validasi($request));
        return redirect()->route('data-member.index')->with('success', 'Data Member Berhasil Ditambahkan.');
    }

    public function show(string $id)
    {
        $member = Member::findOrFail($id);
        return view('admin.member.membershow', compact('member'));
    }

    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        $pakets = Paket::where('status', 'Aktif')->get();
        return view('admin.member.memberupdate', compact('member', 'pakets'));
    }

    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);
        $member->update($this->validasi($request, $member->id));
        return redirect()->route('data-member.index')->with('success', 'Data Member Berhasil Diubah.');
    }

    public function destroy(string $id)
    {
        Member::findOrFail($id)->delete();
        return redirect()->route('data-member.index')->with('success', 'Data Member Berhasil Dihapus.');
    }

    private function validasi(Request $request, $id = null): array
    {
        $data = $request->validate([
            'kode'     => 'required|unique:members,kode,' . $id,
            'nama'     => 'required|min:2|max:255',
            'no_hp'    => 'required|max:20',
            'paket'    => 'nullable|string',
            'mulai'    => 'nullable|date',
            'berakhir' => 'nullable|date|after_or_equal:mulai',
            'status'   => 'required|in:Aktif,Expired,Belum Aktif',
        ]);

        // durasi selalu dari data paket, bukan dari input form
        $data['durasi'] = !empty($data['paket'])
            ? Paket::where('nama', $data['paket'])->value('durasi')
            : null;

        return $data;
    }
}