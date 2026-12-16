@extends('landing.layouts.app')

@section('content')
            <!-- ========================= [ hero Section Start ] ========================= -->
            <div class="bg-container data-gap m-0">
                <div class="data-video">
                    <video class="bg-video" autoplay muted loop playsinline>
                        <source src="{{ asset('landing/images/hero/video-home.mp4') }}" type="video/mp4">
                    </video>
                    <div class="image-home video-home">
                        <div class="container">
                            <div class="data-hero-home">
                                <div class="home-made-services animation-data">
                                    <img src="{{ asset('landing/images/hero/power-battry.png') }}" alt="image">
                                    <p class="home-made-title">Gym Modern & Nyaman</p>
                                </div>
                                <h1 class="home-hero-title animation-data">Bentuk Masa Depan Sehatmu Bersama <span>Gymora
                                        Fitness
                                        Center</span>
                                </h1>
                                <p class="home-desc-made animation-data">Di Gymora, kami berdedikasi mengubah cara
                                    Anda
                                    menjalani hidup sehat. Ucapkan selamat tinggal pada rasa malas dan sambut tubuh
                                    yang lebih bugar dengan fasilitas modern, suasana yang nyaman, dan
                                    keanggotaan yang fleksibel.</p>
                                <a href="{{ route('facilities') }}" class="button d-inline-flex">
                                    <span class="btn-text">Fasilitas Kami</span>
                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                                </a>
                            </div>
                        </div>
                        <div class="text-relable-data">
                            <p class="home-renewable">Fitness</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ hero Section Exit ] ========================= -->
            <!-- ========================= [ About Section Start ] ========================= -->
            <div class="about-data bihind-the-squre" id="about-data">
                <div class="container">
                    <div class="about-detail row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="box-data-design fade_down">
                                <div class="dot-data"></div>
                                <p class="title-font">Tentang Kami</p>
                            </div>
                            <h2 class="title-about fade_down">
                                Kami Berkomitmen Menjadi Gym Terbaik di <span>Dunia Kebugaran</span>
                            </h2>
                            <p class="tile-data-about fade_down">Kami berkomitmen mengubah cara Anda memandang
                                kebugaran. Ucapkan selamat tinggal pada
                                alasan untuk menunda olahraga dan sambut
                                gaya hidup sehat dengan peralatan modern serta suasana latihan yang nyaman.</p>
                            <p class="tile-data-about margin-about fade_down">Kami berkomitmen mengubah cara Anda
                                memandang
                                kebugaran. Ucapkan selamat tinggal pada
                                alasan untuk menunda olahraga dan sambut
                                gaya hidup sehat dengan peralatan modern serta suasana latihan yang nyaman.</p>
                            <a href="{{ route('about') }}" class="button d-inline-flex fade_down">
                                <span class="btn-text">Selengkapnya</span>
                                <img src="{{asset('landing/images/hero/btn-image.svg')}}" alt="image">
                            </a>
                            <div class="image-data-about zoom_in">
                                <img src="{{asset('landing/images/about/image-1.png')}}" alt="image" class="position-relative">
                                <div class="data-experience">
                                    <div class="font-about-exper">
                                        <p class="font-exper count" data-number="14">14</p>
                                        <div class="rounded-about"></div>
                                        <p class="year-exper">Tahun
                                            Pengalaman</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="deta-right-design">
                                <div class="experience-top zoom_in">
                                    <div class="data-tpo">
                                        <div class="palate-exper-left">
                                            <div class="subscribe-index">
                                                <p class="mega-counter"><span class="counter-js"
                                                        data-count="46">46</span>+
                                                </p>
                                                <span class="descr-index">Alat Fitness Modern</span>
                                            </div>
                                        </div>
                                        <div class="palate-exper-right">
                                            <div class="subscribe-index">
                                                <p class="mega-counter"><span class="counter-js"
                                                        data-count="15">15</span>K+
                                                </p>
                                                <span class="descr-index">Member Bergabung</span>
                                            </div>
                                        </div>
                                        <div class="palate-exper-bottom">
                                            <div class="subscribe-index">
                                                <p class="mega-counter"><span class="counter-js"
                                                        data-count="99">99</span>%
                                                </p>
                                                <span class="descr-index">Kepuasan Member</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="data-bto zoom_in">
                                    <img src="{{asset('landing/images/about/image-2.png')}}" alt="image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ About Section Exit ] ========================= -->
            <!-- ========================= [ our Services separate Start ] ========================= -->
            <div class="about-data services-separate">
                <div class="container">
                    <div class="success-detail animation-data">
                        <div class="box-data-design">
                            <div class="dot-data"></div>
                            <p class="title-font">Fasilitas Kami</p>
                        </div>
                        <h2 class="title-about">
                            Solusi Gym Lengkap untuk <span>Kesehatan & Kebugaran</span>
                        </h2>
                        <p class="separte-desc ">Di Gymora, kami percaya bahwa latihan yang konsisten mampu
                            membentuk
                            masa depan yang lebih sehat.
                            Dengan semangat untuk kebugaran
                            dan komitmen kepada para member, kami berdedikasi memberikan solusi
                            terbaik.</p>
                    </div>
                    <div class="services-second testimonial-main">
                        <div class="container">
                            <div class="row data-sevices-sec">
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/image-1.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/01.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Area Latihan Beban</p>
                                            <p class="services-sec-desc">Area luas dengan alat angkat beban,
                                                dumbbell, dan mesin kekuatan lengkap untuk membangun otot dan
                                                meningkatkan stamina.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/image-2.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/02.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Area Cardio</p>
                                            <p class="services-sec-desc">Treadmill, sepeda statis, dan alat kardio modern untuk meningkatkan
                                                stamina dan membakar kalori.</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/image-3.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/03.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Loker & Ruang Ganti</p>
                                            <p class="services-sec-desc">Loker aman dan ruang ganti yang bersih untuk kenyamanan Anda
                                                sebelum dan sesudah latihan.</p>

                                        </div>
                                    </div>
                                    
                                </div>
                                <a href="{{ route('facilities') }}" class="button d-inline-flex fade_down">
                                    <span class="btn-text">Lihat Fasilitas Lainnya</span>
                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                                </a>
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
            <!-- ========================= [ our Services separate Exit ] ========================= -->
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
            <!-- ========================= [ Testimonials section all separate Start ] ========================= -->
            <div class="blog-sec">
                <div class="about-data">
                    <div class="container">
                        <div class="success-detail fade_down">
                            <div class="box-data-design">
                                <div class="dot-data"></div>
                                <p class="title-font">Testimoni</p>
                            </div>
                            <h2 class="title-about">
                                Member Kami Memberikan <span>Ulasan Positif</span>
                            </h2>
                        </div>
                        <div class="testimonial-main row testimonial-seprate">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Daftar Mudah dan Tanpa Ribet!</p>
                                    <p class="desc-title-testimonial">“Proses pendaftaran membership sangat mudah dan cepat. Stafnya
                                        ramah dan profesional serta membantu dari awal sampai selesai.”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Sinta Rahayu</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Alat Lengkap dan Selalu Terawat!</p>
                                    <p class="desc-title-testimonial">“Sejak konsultasi pertama sampai latihan berjalan, semuanya
                                        tertata dengan baik. Alatnya lengkap dan bersih, jadi latihan
                                        terasa nyaman!”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Budi Santoso</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="seprate-test zoom_in">
                                    <div class="review-data">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                        <img src="{{ asset('landing/images/testimonial/star.svg') }}" alt="image">
                                    </div>
                                    <p class="title-seprate">Suasana Gym Nyaman dan Bersih!</p>
                                    <p class="desc-title-testimonial">“Suasana gymnya sangat nyaman dan bersih. Latihan jadi
                                        menyenangkan, tidak membosankan, dan hasilnya terasa nyata!”</p>
                                    <div class="last-ntesti">
                                        <img src="{{ asset('landing/images/testimonial/sun.svg') }}" alt="image">
                                        <p>Dewi Lestari</p>
                                    </div>
                                </div>
                            </div>
                        <div class="data-spot-testimonial">
                            <div class="button load-more d-inline-flex">
                                <span class="btn-text">Lihat Lebih Banyak Testimoni</span>
                                <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ Testimonials section all separate Exit ] ========================= -->

            <div class="bg-container">
                <div class="main-location">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.1754255594024!2d110.43260097356892!3d-6.988607193012365!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708ca45a9c52c3%3A0x67e7482251eedfbc!2sUniversitas%20PGRI%20Semarang!5e0!3m2!1sid!2sid!4v1795964930599!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                        width="1880" height="600" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
@endsection