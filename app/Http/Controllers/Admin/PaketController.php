<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Paket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::latest()->get();
        return view('admin.paket.paket', compact('pakets'));
    }

    public function create()
    {
        $benefits = Paket::BENEFITS;
        return view('admin.paket.paketcreate', compact('benefits'));
    }

    public function store(Request $request)
    {
        Paket::create($this->validasi($request));
        return redirect()->route('admin-paket.index')->with('success', 'Data Berhasil Ditambahkan.');
    }

    public function show(string $id)
    {
        $paket = Paket::findOrFail($id);
        return view('admin.paket.paketshow', compact('paket'));
    }

    public function edit(string $id)
    {
        $paket = Paket::findOrFail($id);
        $benefits = Paket::BENEFITS;
        return view('admin.paket.paketupdate', compact('paket', 'benefits'));
    }

    public function update(Request $request, string $id)
    {
        Paket::findOrFail($id)->update($this->validasi($request));
        return redirect()->route('admin-paket.index')->with('success', 'Data Berhasil Diubah.');
    }

    public function destroy(string $id)
    {
        Paket::findOrFail($id)->delete();
        return redirect()->route('admin-paket.index')->with('success', 'Data Berhasil Dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|min:2',
            'harga' => 'required|integer|min:0',
            'durasi' => 'required|string|max:100',
            'kategori' => 'required|array|min:1',
            'kategori.*' => ['string', Rule::in(Paket::BENEFITS)],
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);
    }
}