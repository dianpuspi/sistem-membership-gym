@extends('user.layouts.app')

@section('content')
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Membership</li>
                    </ol>

@if ($aktif)
    <div class="alert alert-success">
        Paket aktif kamu: <b>{{ $aktif->paket->nama ?? '-' }}</b>,
        berlaku sampai {{ $aktif->tanggal_berakhir->translatedFormat('d F Y') }}.
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-xl-10">

        <div class="row mt-sm-3 mt-3 mb-3">
            @forelse ($pakets as $paket)
                @php
                    $featured = $loop->index === intdiv($pakets->count(), 2) && $pakets->count() >= 3;
                    $warna = $featured ? 'success' : 'primary';
                @endphp

                <div class="col-md-4">
                    <div class="card card-pricing">
                        <div class="card-body text-center">
                            <i class="card-pricing-icon mdi mdi-dumbbell text-{{ $warna }}"></i>
                            <h5 class="font-weight-bold mt-4 text-uppercase text-{{ $warna }}">{{ $paket->nama }}</h5>

                            <ul class="card-pricing-features">
                                @foreach ($benefits as $benefit)
                                    @php $punya = in_array($benefit, $paket->kategori ?? []); @endphp
                                    <li class="{{ $punya ? '' : 'text-muted' }}">
                                        <i class="mdi {{ $punya ? 'mdi-check text-success' : 'mdi-close text-danger' }}"></i>
                                        {{ $benefit }}
                                    </li>
                                @endforeach
                            </ul>

                            <h2 class="mt-4">Rp{{ number_format($paket->harga, 0, ',', '.') }}</h2>
                            <p class="text-muted">{{ $paket->durasi }}</p>

                            <form action="{{ route('user.bayar.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="paket_id" value="{{ $paket->id }}">
                                <button type="submit" class="btn btn-{{ $warna }} mt-4 mb-2 btn-rounded" @disabled($aktif)>
                                    {{ $aktif ? 'Masih Aktif' : 'Beli Paket' }}
                                    @unless ($aktif) <i class="mdi mdi-arrow-right ml-1"></i> @endunless
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada paket tersedia.</div>
            @endforelse
        </div>

    </div>
</div>
@endsection