@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin-paket.index') }}">Data Paket</a></li>
    <li class="breadcrumb-item active">Tambah Paket</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Tambah Paket</h4>

                <form action="{{ route('admin-paket.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Nama Paket</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" min="0">
                            <div class="input-group-append"><span class="input-group-text">/ bulan</span></div>
                        </div>
                        @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group mb-3">
    <label>Durasi</label>
    <select name="durasi" class="form-control @error('durasi') is-invalid @enderror">
        <option value="">-- Pilih Durasi --</option>
        <option value="1 Bulan" @selected(old('durasi') === '1 Bulan')>1 Bulan</option>
        <option value="3 Bulan" @selected(old('durasi') === '3 Bulan')>3 Bulan</option>
        <option value="6 Bulan" @selected(old('durasi') === '6 Bulan')>6 Bulan</option>
        <option value="12 Bulan" @selected(old('durasi') === '12 Bulan')>12 Bulan</option>
    </select>
    @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
                    <div class="form-group mb-3">
                        <label class="d-block">Benefit</label>
                        @foreach ($benefits as $item)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="benefit{{ $loop->index }}"
                                       name="kategori[]" value="{{ $item }}" @checked(in_array($item, old('kategori', [])))>
                                <label class="custom-control-label" for="benefit{{ $loop->index }}">{{ $item }}</label>
                            </div>
                        @endforeach
                        @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="Aktif" @selected(old('status') === 'Aktif')>Aktif</option>
                            <option value="Tidak Aktif" @selected(old('status') === 'Tidak Aktif')>Tidak Aktif</option>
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