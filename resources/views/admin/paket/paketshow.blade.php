@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin-paket.index') }}">Data Paket</a></li>
    <li class="breadcrumb-item active">Detail Paket</li>
</ol>

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Detail Paket</h4>
        <table class="table">
            <tr><th>Nama</th><td>{{ $paket->nama }}</td></tr>
            <tr><th>Harga</th><td>Rp{{ number_format($paket->harga, 0, ',', '.') }} / bulan</td></tr>
            <tr><th>Durasi</th><td>{{ $paket->durasi }}</td></tr>
            <tr><th>Status</th><td>{{ ucfirst($paket->status) }}</td></tr>
            <tr><th>Benefit</th><td>{{ implode(', ', $paket->kategori ?? []) }}</td></tr>
        </table>
        <a href="{{ route('admin-paket.edit', $paket->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin-paket.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>
@endsection