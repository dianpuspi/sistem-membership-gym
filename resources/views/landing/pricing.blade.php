@extends('landing.layouts.app')

@section('content')
            <!-- ========================= [ hero section all separate start ] ========================= -->
            <div class="bg-container hero-data-bottom">
                <div class="services-home-hero princing-data">
                    <div class="title-of-hero">
                        <p>Paket Keanggotaan</p>
                        <span><a href="{{ route('home') }}">Beranda</a> - Paket Keanggotaan</span>
                    </div>
                </div>
            </div>
            <!-- ========================= [ hero section all separate Exit ] ========================= -->
            <!-- ========================= [ Pricing Section Start ] ========================= -->
            <div class="about-data">
                <div class="container">
                    <div class="success-detail fade_down">
                        <div class="box-data-design">
                            <div class="dot-data"></div>
                            <p class="title-font">Paket Keanggotaan</p>
                        </div>
                        <h2 class="title-about">
                            Pilih Paket dengan <span>Harga Terjangkau</span>
                        </h2>
                    </div>
                    
                    @php $tengah = intdiv($pakets->count(), 2); @endphp

                    <div class="row testimonial-main princing-main">
                        @forelse ($pakets as $paket)
                            @php $featured = $loop->index === $tengah && $pakets->count() >= 3; @endphp

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="princing-detail zoom_in {{ $featured ? 'center-data' : '' }}">
                                    <p class="plan-name {{ $featured ? 'center-paln' : '' }}">{{ $paket->nama }}</p>
                                    <p class="plan-desc">{{ $paket->durasi }}</p>
                                    <div class="line-plan"></div>
                                   <p class="plan-sub {{ $featured ? 'sub-palnesd' : '' }}">
                                        Rp{{ number_format($paket->harga, 0, ',', '.') }}
                                    </p>
                                    <ul class="plan-ul">
                                        @foreach ($benefits as $benefit)
                                            @php
                                                $aktif = in_array($benefit, $paket->kategori ?? []);
                                                $icon = $aktif ? ($featured ? 'plan-3.png' : 'plan-1.png') : 'plan-2.png';
                                            @endphp
                                            <li class="plan-li">
                                                <img src="{{ asset('landing/images/plan/' . $icon) }}" alt="image">
                                                <p class="plan-point {{ $featured && $aktif ? 'colo-nam-plan' : '' }} {{ !$aktif ? 'point-data-min' : '' }}">{{ $benefit }}</p>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a href="{{ route('login', ['paket' => $paket->id]) }}"
                                    class="{{ $featured ? 'services-btn plan-btn-sec' : 'services-btn-center plan-btn' }}">
                                        <p>Pilih Paket</p>
                                        <img src="{{ asset('landing/images/plan/' . ($featured ? 'arrow-1.png' : 'arrow.png')) }}" alt="trac">
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-center">Belum ada paket tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <!-- ========================= [ Pricing Section Exit ] ========================= -->
@endsection