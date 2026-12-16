@extends('user.layouts.app')

@section('content')
@php
    $warna = ['Lunas' => 'success', 'Pending' => 'warning', 'Gagal' => 'danger'][$transaksi->status] ?? 'secondary';
@endphp

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('user.riwayat-pembayaran') }}">Riwayat Transaksi</a></li>
    <li class="breadcrumb-item active">Detail Transaksi</li>
</ol>

<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Detail Transaksi</h4>

        <table class="table table-bordered">
            <tr><th style="width: 200px;">Kode Transaksi</th><td>{{ $transaksi->kode_transaksi }}</td></tr>
            <tr><th>Paket</th><td>{{ $transaksi->paket->nama ?? '-' }}</td></tr>
            <tr><th>Durasi</th><td>{{ $transaksi->paket->durasi ?? '-' }}</td></tr>
            <tr><th>Jumlah</th><td>Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td></tr>
            <tr><th>Metode Pembayaran</th><td>{{ strtoupper(str_replace('_', ' ', $transaksi->metode_pembayaran ?? '-')) }}</td></tr>
            <tr><th>Status</th><td><span class="badge badge-{{ $warna }}">{{ $transaksi->status }}</span></td></tr>
            <tr><th>Tanggal Transaksi</th><td>{{ $transaksi->created_at->translatedFormat('d F Y H:i') }}</td></tr>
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

        <a href="{{ route('user.riwayat-pembayaran') }}" class="btn btn-light">Kembali</a>

        @if ($transaksi->status === 'Lunas')
            <a href="{{ route('user.invoice', $transaksi) }}" class="btn btn-primary">
                <i class="mdi mdi-file-document-outline mr-1"></i> Lihat Invoice
            </a>
        @elseif ($transaksi->status === 'Pending' && !$aktif)
            <a href="{{ route('user.bayar', $transaksi) }}" class="btn btn-warning">Lanjutkan Bayar</a>
        @elseif (in_array($transaksi->status, ['Gagal', 'Kadaluarsa']))
            <a href="{{ route('user.membership') }}" class="btn btn-outline-secondary">Coba Lagi</a>
        @endif
    </div>
</div>
@endsection