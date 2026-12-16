@extends('user.layouts.app')

@section('content')
@php
    $user = auth()->user();

    // Ambil semua transaksi user yang sedang login
    $semuaTransaksi = \App\Models\User\Transaksi::with('paket')
        ->where('user_id', $user->id)
        ->latest('created_at')
        ->get();

    // Transaksi aktif saat ini
    $transaksiAktif = $semuaTransaksi
        ->where('status', 'Lunas')
        ->filter(fn($t) => $t->tanggal_berakhir && \Carbon\Carbon::parse($t->tanggal_berakhir)->endOfDay()->gte(now()))
        ->sortByDesc('tanggal_berakhir')
        ->first();

    // 1. Kartu: Paket Saat Ini
    $paketSaatIni = $transaksiAktif->paket->nama ?? ($user->paket->nama ?? 'Belum Aktif');
    $statusAktif = (bool) $transaksiAktif;

    // 2. Kartu: Sisa Masa Aktif
    if ($transaksiAktif && $transaksiAktif->tanggal_berakhir) {
        $tglBerakhir = \Carbon\Carbon::parse($transaksiAktif->tanggal_berakhir);
        $sisaHari = max(0, (int) now()->startOfDay()->diffInDays($tglBerakhir->copy()->startOfDay(), false));
        $labelBerakhir = 's/d ' . $tglBerakhir->translatedFormat('d M');
    } else {
        $sisaHari = 0;
        $labelBerakhir = 'Nonaktif';
    }

    // 3. Kartu: Total Transaksi
    $totalTransaksi = $semuaTransaksi->count();

    // 4. Kartu: Total Pembayaran (Lunas)
    $transaksiLunas = $semuaTransaksi->where('status', 'Lunas');
    $totalPembayaran = $transaksiLunas->sum(fn($t) => $t->total ?? $t->harga ?? ($t->paket->harga ?? 0));

    if ($totalPembayaran >= 1000000) {
        $formatTotalBayar = 'Rp' . rtrim(rtrim(number_format($totalPembayaran / 1000000, 2, ',', '.'), '0'), ',') . ' jt';
    } else {
        $formatTotalBayar = 'Rp' . number_format($totalPembayaran, 0, ',', '.');
    }

    // 5. Tabel Riwayat Membership (5 transaksi lunas terbaru) & Transaksi Terakhir (5 terbaru)
    $riwayatMembership = $transaksiLunas->take(5);
    $transaksiTerakhir = $semuaTransaksi->take(5);
@endphp

<ol class="breadcrumb">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<div class="row">
    <div class="col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Paket Saat Ini</h6>
                        <span class="h3 mb-0">{{ $paketSaatIni }}</span>
                    </div>
                    <div class="col-auto">
                        @if($statusAktif)
                            <span class="badge badge-soft-success">Aktif</span>
                        @else
                            <span class="badge badge-soft-secondary">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
                <div id="sparkline1" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Sisa Masa Aktif</h6>
                        <span class="h3 mb-0">{{ $sisaHari }} hari</span>
                    </div>
                    <div class="col-auto">
                        <span class="badge {{ $statusAktif ? 'badge-soft-success' : 'badge-soft-warning' }}">{{ $labelBerakhir }}</span>
                    </div>
                </div>
                <div id="sparkline2" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Transaksi</h6>
                        <span class="h3 mb-0">{{ $totalTransaksi }}</span>
                    </div>
                </div>
                <div id="sparkline3" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Pembayaran</h6>
                        <span class="h3 mb-0">{{ $formatTotalBayar }}</span>
                    </div>
                </div>
                <div id="sparkline4" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Riwayat Membership</h4>
                <p class="card-subtitle mb-4">Masa aktif paket kamu dari waktu ke waktu</p>

                <div class="table-responsive">
                    <table class="table table-centered table-striped table-nowrap">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Mulai</th>
                                <th>Berakhir</th>
                                <th>Durasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatMembership as $item)
                                @php
                                    $aktifItem = $item->tanggal_berakhir && \Carbon\Carbon::parse($item->tanggal_berakhir)->endOfDay()->gte(now());
                                    $durasiBulan = max(1, (int) ($item->paket->durasi ?? 1));
                                @endphp
                                <tr>
                                    <td class="table-user">
                                        <span class="avatar-xs rounded-circle d-inline-flex align-items-center justify-content-center bg-soft-primary text-primary font-weight-bold mr-2" style="width: 30px; height: 30px;">
                                            {{ strtoupper(substr($item->paket->nama ?? 'M', 0, 1)) }}
                                        </span>
                                        <span class="text-body font-weight-semibold">{{ $item->paket->nama ?? '-' }}</span>
                                    </td>
                                    <td>{{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $item->tanggal_berakhir ? \Carbon\Carbon::parse($item->tanggal_berakhir)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $durasiBulan }} bulan</td>
                                    <td>
                                        @if($aktifItem)
                                            <span class="badge badge-soft-success">Aktif</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat membership aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Transaksi Terakhir</h4>
                <p class="card-subtitle mb-4">Pembayaran membership terbaru kamu</p>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover table-centered table-nowrap mb-0">
                        <tbody>
                            @forelse($transaksiTerakhir as $trx)
                                @php
                                    $nominal = $trx->total ?? $trx->harga ?? ($trx->paket->harga ?? 0);
                                    $metode = $trx->metode_pembayaran ? strtoupper(str_replace('_', ' ', $trx->metode_pembayaran)) : '-';
                                @endphp
                                <tr>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $trx->kode_transaksi }}</h5>
                                        <span class="text-muted font-size-12">{{ $trx->created_at ? $trx->created_at->translatedFormat('d F Y') : '-' }}</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">Rp{{ number_format($nominal, 0, ',', '.') }}</h5>
                                        <span class="text-muted font-size-12">Jumlah</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-14 mb-1 font-weight-normal">{{ $metode }}</h5>
                                        <span class="text-muted font-size-12">Metode</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $trx->paket->nama ?? '-' }}</h5>
                                        <span class="text-muted font-size-12">Paket</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection