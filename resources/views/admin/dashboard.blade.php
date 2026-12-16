@extends('admin.layouts.app')

@section('content')
<ol class="breadcrumb">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

{{-- BARIS 1: 4 CARD RINGKASAN --}}
<div class="row">
    <div class="col-lg-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Member</h6>
                        <span class="h3 mb-0"> {{ $totalMember }} </span>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-success">+{{ $memberBaruBulanIni }} bulan ini</span>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Member Aktif</h6>
                        <span class="h3 mb-0"> {{ $memberAktif }} </span>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Member Expired</h6>
                        <span class="h3 mb-0"> {{ $memberExpired }} </span>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-3">Pendapatan Bulan Ini</h6>
                        <span class="h3 mb-0"> Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }} </span>
                    </div>
                    @if (!is_null($persenPendapatan))
                        <div class="col-auto">
                            <span class="badge badge-soft-{{ $persenPendapatan >= 0 ? 'success' : 'danger' }}">
                                {{ $persenPendapatan >= 0 ? '+' : '' }}{{ $persenPendapatan }}%
                            </span>
                        </div>
                    @endif
                </div>
                <div id="sparkline4" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

{{-- BARIS 2: DONAT & BATANG --}}
<div class="row">
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Distribusi Paket Member</h4>
                <p class="card-subtitle mb-4">Perbandingan jumlah member berdasarkan pilihan paket</p>

                <div id="morris-donut-example" class="morris-chart"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Pendaftaran Member per Bulan</h4>
                <p class="card-subtitle mb-4">Statistik member baru Gymora sepanjang tahun {{ now()->year }}</p>

                <div id="morris-bar-example" class="morris-chart"></div>
            </div>
        </div>
    </div>
</div>

{{-- BARIS 3: TABEL --}}
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Member Segera Expired</h4>
                <p class="card-subtitle mb-4">Member aktif dengan tanggal berakhir paling dekat</p>

                <div class="table-responsive">
                    <table class="table table-centered table-striped table-nowrap">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Paket</th>
                                <th>Durasi</th>
                                <th>Berakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($memberSegeraExpired as $m)
                                <tr>
                                    <td>{{ $m->kode }}</td>
                                    <td class="table-user">{{ $m->nama }}</td>
                                    <td>{{ $m->paket ?? '-' }}</td>
                                    <td>{{ $m->durasi ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-soft-warning">
                                            {{ \Carbon\Carbon::parse($m->berakhir)->format('d M Y') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada data member aktif</td>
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
                <h4 class="card-title">Transaksi Terkini</h4>
                <p class="card-subtitle mb-4">5 pembayaran lunas terakhir</p>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover table-centered table-nowrap mb-0">
                        <tbody>
                            @forelse ($transaksiTerkini as $t)
                                <tr>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $t->kode_transaksi }}</h5>
                                        <span class="text-muted font-size-12">{{ optional($t->tanggal_bayar)->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">Rp{{ number_format($t->jumlah, 0, ',', '.') }}</h5>
                                        <span class="text-muted font-size-12">Nominal</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $t->metode_pembayaran ? strtoupper(str_replace('_', ' ', $t->metode_pembayaran)) : '-' }}</h5>
                                        <span class="text-muted font-size-12">Metode</span>
                                    </td>
                                    <td>
                                        <h5 class="font-size-15 mb-1 font-weight-normal">{{ $t->user->name ?? '-' }}</h5>
                                        <span class="text-muted font-size-12">{{ $t->paket->nama ?? 'Member' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const labelPaket         = @json($labelPaket);
    const jumlahPaket        = @json($jumlahPaket);
    const bulanLabels        = @json($bulanLabels);
    const memberPerBulan     = @json($memberPerBulan);
    const pendapatanPerBulan = @json($pendapatanPerBulan);

    $(function () {
        function sparkline(id, data, color, fill) {
            $('#' + id).sparkline(data, {
                type: 'line',
                width: '100%',
                height: '45',
                lineColor: color,
                fillColor: fill,
                lineWidth: 2,
                spotColor: false,
                minSpotColor: false,
                maxSpotColor: false,
                highlightSpotColor: false,
                highlightLineColor: false
            });
        }
        sparkline('sparkline1', memberPerBulan,     '#4a81d4', 'rgba(74, 129, 212, 0.25)');
        sparkline('sparkline2', [12, 15, 32, 26, 12, 2, 32, 38, 10], '#7e8c9d', 'rgba(126, 140, 157, 0.25)');
        sparkline('sparkline3', [30, 18, 12, 32, 38, 18, 2, 22, 38], '#f1b44c', 'rgba(241, 180, 76, 0.25)');
        sparkline('sparkline4', pendapatanPerBulan, '#e46a76', 'rgba(228, 106, 118, 0.25)');

        Morris.Donut({
            element: 'morris-donut-example',
            data: labelPaket.map((l, i) => ({ label: l, value: jumlahPaket[i] })),
            colors: ['#00c292', '#2962ff', '#e46a76', '#fec107', '#ab8ce4'],
            resize: true
        });

        Morris.Bar({
            element: 'morris-bar-example',
            data: bulanLabels.map((b, i) => ({ y: b, a: memberPerBulan[i] })),
            xkey: 'y',
            ykeys: ['a'],
            labels: ['Member Baru'],
            barColors: ['#2962ff'],
            hideHover: 'auto',
            gridLineColor: '#eef0f4',
            resize: true
        });
    });
</script>
@endpush
@endsection