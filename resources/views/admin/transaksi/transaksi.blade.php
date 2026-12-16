@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Transaksi</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Data Transaksi</h4>
                <p class="card-subtitle mb-4">Semua pembayaran paket dari member Gymora.</p>

                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap" style="width:100%" data-order='[[5, "desc"]]'>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Member</th>
                            <th>Paket</th>
                            <th>Jumlah</th>
                            <th class="all">Status</th>
                            <th>Tanggal</th>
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
                                <td>{{ $trx->user->name ?? '-' }}</td>
                                <td>{{ $trx->paket->nama ?? '-' }}</td>
                                <td>Rp{{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                                <td><span class="badge badge-{{ $warna }}">{{ $trx->status }}</span></td>
                                <td>{{ $trx->created_at->format('Y/m/d H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin-transaksi.show', $trx->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="mdi mdi-eye-outline"></i>
                                    </a>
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