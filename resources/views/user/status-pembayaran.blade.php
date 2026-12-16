@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Status Pembayaran</li>
                    </ol>
@php
    $tampil = [
        'Lunas'      => ['ikon' => 'mdi-check-circle-outline', 'warna' => 'success',   'judul' => 'Pembayaran Berhasil',   'pesan' => 'Membership kamu sudah aktif. Selamat latihan!'],
        'Pending'    => ['ikon' => 'mdi-clock-outline',        'warna' => 'warning',   'judul' => 'Menunggu Pembayaran',   'pesan' => 'Pembayaran kamu belum selesai. Selesaikan sebelum batas waktunya habis.'],
        'Gagal'      => ['ikon' => 'mdi-close-circle-outline', 'warna' => 'danger',    'judul' => 'Pembayaran Gagal',      'pesan' => 'Pembayaran tidak berhasil diproses. Silakan coba lagi.'],
        'Kadaluarsa' => ['ikon' => 'mdi-timer-sand',           'warna' => 'secondary', 'judul' => 'Pembayaran Kedaluwarsa', 'pesan' => 'Batas waktu pembayaran sudah habis. Silakan buat pesanan baru.'],
    ][$transaksi->status];
@endphp

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('user.membership') }}">Membership</a></li>
    <li class="breadcrumb-item active">Status Pembayaran</li>
</ol>

<div class="row justify-content-center">
    <div class="col-xl-5 col-lg-7">
        <div class="card text-center">
            <div class="card-body py-5">
                <i class="mdi {{ $tampil['ikon'] }} text-{{ $tampil['warna'] }}" style="font-size: 72px;"></i>
                <h4 class="mt-3">{{ $tampil['judul'] }}</h4>
                <p class="text-muted">{{ $tampil['pesan'] }}</p>

                <table class="table table-borderless text-left mt-4 mb-0">
                    <tr>
                        <td class="text-muted">Kode Transaksi</td>
                        <td class="text-right">{{ $transaksi->kode_transaksi }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Paket</td>
                        <td class="text-right">{{ $transaksi->paket->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total</td>
                        <td class="text-right">Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td class="text-right">
                            <span class="badge badge-{{ $tampil['warna'] }}">{{ $transaksi->status }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="card-footer">
                @if ($transaksi->status === 'Lunas')
                    <a href="{{ route('user.invoice', $transaksi) }}" class="btn btn-success">Lihat Invoice</a>
                    <a href="{{ route('user.kartu-member') }}" class="btn btn-outline-success">Kartu Member</a>
                @elseif ($transaksi->status === 'Pending')
                    <a href="{{ route('user.bayar', $transaksi) }}" class="btn btn-warning">Lanjutkan Bayar</a>
                    <a href="{{ route('user.riwayat-pembayaran') }}" class="btn btn-light">Riwayat</a>
                @else
                    <a href="{{ route('user.membership') }}" class="btn btn-danger">Coba Lagi</a>
                    <a href="{{ route('user.riwayat-pembayaran') }}" class="btn btn-light">Riwayat</a>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($transaksi->status === 'Pending')
    {{-- cek ulang tiap 5 detik, nunggu webhook Midtrans ngubah status --}}
    <script>setTimeout(function () { location.reload(); }, 5000);</script>
@endif
@endsection