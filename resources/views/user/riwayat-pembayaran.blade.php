@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Riwayat Transaksi</li>
                    </ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Riwayat Transaksi</h4>
                <p class="card-subtitle mb-4">Semua transaksi pembelian paket kamu.</p>

                <a id="btn-tambah" href="{{ route('user.membership') }}" class="btn btn-primary mb-3">
                    <i class="mdi mdi-plus mr-1"></i> Buat Transaksi Baru
                </a>

                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap" style="width:100%" data-order='[[0, "desc"]]'>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Paket</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Masa Aktif</th>
                                    <th class="all">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksis as $trx)
                                    @php
                                        $warna = ['Lunas' => 'success', 'Pending' => 'warning', 'Gagal' => 'danger'][$trx->status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td>{{ $trx->kode_transaksi }}</td>
                                        <td>{{ $trx->paket->nama ?? '-' }}</td>
                                        <td>Rp{{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                                        <td><span class="badge badge-{{ $warna }}">{{ $trx->status }}</span></td>
                                        <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            {{ $trx->tanggal_mulai ? $trx->tanggal_mulai->format('d/m/Y') . ' - ' . $trx->tanggal_berakhir->format('d/m/Y') : '-' }}
                                        </td>
<td>
    <a href="{{ route('user.riwayat-pembayaranshow', $trx) }}" class="btn btn-sm btn-outline-primary" title="Detail">
        <i class="mdi mdi-eye-outline"></i>
    </a>

    @if ($trx->status === 'Pending')
        @if ($aktif)
            <span class="text-muted font-size-12">Tidak dapat dilanjutkan</span>
        @else
            <a href="{{ route('user.bayar', $trx) }}" class="btn btn-sm btn-warning">Lanjutkan Bayar</a>
        @endif
    @elseif ($trx->status === 'Gagal')
        <a href="{{ route('user.membership') }}" class="btn btn-sm btn-outline-secondary">Coba Lagi</a>
    @endif
</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
            </div>
        </div>
    </div>
</div>
@endsection