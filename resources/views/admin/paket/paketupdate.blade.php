@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin-paket.index') }}">Data Paket</a></li>
    <li class="breadcrumb-item active">Edit Paket</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Edit Paket</h4>

                <form action="{{ route('admin-paket.update', $paket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label>Nama Paket</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $paket->nama) }}">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $paket->harga) }}" min="0">
                        </div>
                        @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group mb-3">
    <label>Durasi</label>
    <select name="durasi" class="form-control @error('durasi') is-invalid @enderror">
        <option value="1 Bulan" @selected(old('durasi', $paket->durasi) === '1 Bulan')>1 Bulan</option>
        <option value="3 Bulan" @selected(old('durasi', $paket->durasi) === '3 Bulan')>3 Bulan</option>
        <option value="6 Bulan" @selected(old('durasi', $paket->durasi) === '6 Bulan')>6 Bulan</option>
        <option value="12 Bulan" @selected(old('durasi', $paket->durasi) === '12 Bulan')>12 Bulan</option>
    </select>
    @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

                    <div class="form-group mb-3">
                        <label class="d-block">Benefit</label>
                        @foreach ($benefits as $item)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="benefit{{ $loop->index }}"
                                       name="kategori[]" value="{{ $item }}" @checked(in_array($item, old('kategori', $paket->kategori ?? [])))>
                                <label class="custom-control-label" for="benefit{{ $loop->index }}">{{ $item }}</label>
                            </div>
                        @endforeach
                        @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="Aktif" @selected(old('status', $paket->status) === 'Aktif')>Aktif</option>
                            <option value="Tidak Aktif" @selected(old('status', $paket->status) === 'Tidak Aktif')>Tidak Aktif</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin-paket.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection