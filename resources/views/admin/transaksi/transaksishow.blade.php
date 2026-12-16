@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin-transaksi.index') }}">Data Transaksi</a></li>
    <li class="breadcrumb-item active">Detail Transaksi</li>
</ol>

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Detail Transaksi</h4>
        <table class="table table-bordered">
            <tr><th style="width: 200px;">Kode Transaksi</th><td>{{ $transaksi->kode_transaksi }}</td></tr>
            <tr><th>Member</th><td>{{ $transaksi->user->name ?? '-' }} ({{ $transaksi->user->email ?? '-' }})</td></tr>
            <tr><th>No. HP</th><td>{{ $transaksi->user->no_hp ?? '-' }}</td></tr>
            <tr><th>Paket</th><td>{{ $transaksi->paket->nama ?? '-' }}</td></tr>
            <tr><th>Jumlah</th><td>Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td></tr>
            <tr><th>Metode Pembayaran</th><td>{{ strtoupper(str_replace('_', ' ', $transaksi->metode_pembayaran ?? '-')) }}</td></tr>
            <tr><th>Status</th><td>{{ $transaksi->status }}</td></tr>
            <tr><th>Tanggal Bayar</th><td>{{ $transaksi->tanggal_bayar?->translatedFormat('d F Y H:i') ?? '-' }}</td></tr>
            <tr>
                <th>Masa Aktif</th>
                <td>
                    @if ($transaksi->tanggal_mulai)
                        {{ $transaksi->tanggal_mulai->translatedFormat('d F Y') }} - {{ $transaksi->tanggal_berakhir->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </table>
        <a href="{{ route('admin-transaksi.index') }}" class="btn btn-light">Kembali</a>
        @if ($transaksi->status === 'Lunas')
    <a href="{{ route('admin-transaksi.invoice', $transaksi->id) }}" class="btn btn-primary">
        <i class="mdi mdi-file-document-outline mr-1"></i> Lihat Invoice
    </a>
@endif
    </div>
</div>
@endsection