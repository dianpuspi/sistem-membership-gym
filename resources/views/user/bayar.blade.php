@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.membership') }}">Membership</a></li>
                        <li class="breadcrumb-item active">Pembayaran</li>
                    </ol>

<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8">
        <div class="card">
            <h5 class="card-header">Ringkasan Pesanan</h5>

            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Kode Transaksi</td>
                        <td class="text-right">{{ $transaksi->kode_transaksi }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Paket</td>
                        <td class="text-right">{{ $transaksi->paket->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Durasi</td>
                        <td class="text-right">{{ $transaksi->paket->durasi ?? '-' }}</td>
                    </tr>
                    <tr class="border-top">
                        <td class="font-weight-bold">Total</td>
                        <td class="text-right h4 mb-0">Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <div class="card-footer">
                <button id="pay-button" type="button" class="btn btn-success btn-block">Bayar Sekarang</button>
                <a href="{{ route('user.membership') }}" class="btn btn-light btn-block">Batal</a>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        snap.pay('{{ $transaksi->snap_token }}', {
            onSuccess: function () { window.location.href = '{{ route('user.status-pembayaran', $transaksi) }}'; },
            onPending: function () { window.location.href = '{{ route('user.status-pembayaran', $transaksi) }}'; },
            onClose: function () { window.location.href = '{{ route('user.status-pembayaran', $transaksi) }}'; },
            onError: function () { alert('Pembayaran gagal, coba lagi.'); }
        });
    });
</script>
@endsection