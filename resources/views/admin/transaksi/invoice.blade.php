@extends('admin.layouts.app')

@section('content')
<style>
    @media print {
        .vertical-menu, #page-topbar, .footer, .breadcrumb { display: none !important; }
        .main-content { margin-left: 0 !important; }
        .page-content { padding: 0 !important; margin-top: 0 !important; }
    }
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin-transaksi.index') }}">Data Transaksi</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin-transaksi.show', $transaksi->id) }}">Detail Transaksi</a></li>
    <li class="breadcrumb-item active">Invoice</li>
</ol>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ asset('admin/images/logo-dark.png') }}" alt="Gymora" height="16">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">Invoice</h4>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-6">
                        <h6 class="font-weight-bold">Ditagihkan kepada:</h6>
                        <address class="line-h-24">
                            <b>{{ $transaksi->user->name ?? '-' }}</b><br>
                            {{ $transaksi->user->email ?? '-' }}<br>
                            <abbr title="Telepon">HP:</abbr> {{ $transaksi->user->no_hp ?? '-' }}
                        </address>
                    </div>
                    <div class="col-6">
                        <div class="mt-3 float-right">
                            <p class="mb-2"><strong>Tanggal: </strong> {{ $transaksi->tanggal_bayar->translatedFormat('d F Y') }}</p>
                            <p class="mb-2"><strong>Status: </strong> <span class="badge badge-soft-success">{{ $transaksi->status }}</span></p>
                            <p class="m-b-10"><strong>No. Invoice: </strong> {{ $transaksi->kode_transaksi }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table mt-4">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Paket</th>
                                        <th>Durasi</th>
                                        <th>Harga</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <b>Paket {{ $transaksi->paket->nama ?? '-' }}</b><br>
                                            Masa aktif {{ $transaksi->tanggal_mulai->translatedFormat('d F Y') }} - {{ $transaksi->tanggal_berakhir->translatedFormat('d F Y') }}
                                        </td>
                                        <td>{{ $transaksi->paket->durasi ?? '-' }}</td>
                                        <td>Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                                        <td class="text-right">Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="clearfix pt-5">
                            <h6 class="text-muted">Catatan:</h6>
                            <small>
                                Terima kasih sudah bergabung di Gymora. Tunjukkan kartu member
                                saat datang ke gym. Invoice ini sah sebagai bukti pembayaran.
                            </small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-right">
                            <p><b>Metode bayar:</b> {{ strtoupper(str_replace('_', ' ', $transaksi->metode_pembayaran ?? '-')) }}</p>
                            <h3>Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>

                <div class="d-print-none mt-4 mb-4">
                    <div class="text-right">
                        <a href="javascript:window.print()" class="btn btn-primary waves-effect waves-light">
                            <i class="mdi mdi-printer mr-1"></i> Cetak
                        </a>
                        <a href="{{ route('admin-transaksi.show', $transaksi->id) }}" class="btn btn-light">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection