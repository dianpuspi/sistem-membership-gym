@extends('landing.layouts.app')

@section('content')
            <!-- ========================= [ hero section all separate start ] ========================= -->
            <div class="bg-container hero-data-bottom">
                <div class="services-home-hero">
                    <div class="title-of-hero">
                        <p>Fasilitas</p>
                        <span><a href="{{ route('home') }}">Beranda</a> - Fasilitas</span>
                    </div>
                </div>
            </div>
            <!-- ========================= [ hero section all separate Exit ] ========================= -->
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
                                            <p class="services-sec-desc">Treadmill, sepeda statis, dan alat kardio
                                                modern untuk meningkatkan stamina dan membakar kalori.</p>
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
                                            <p class="services-sec-desc">Loker aman dan ruang ganti yang bersih
                                                untuk kenyamanan Anda sebelum dan sesudah latihan.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/stretching-functional.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/04-stretching.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Area Stretching</p>
                                            <p class="services-sec-desc">Ruang khusus untuk peregangan, pemanasan,
                                                dan latihan fungsional dengan matras dan alat pendukung.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/sauna-vip.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/05-sauna.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Sauna & Area VIP</p>
                                            <p class="services-sec-desc">Sauna dan area VIP yang tenang untuk
                                                memulihkan otot dan bersantai setelah latihan.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                                    <div class="services-sec zoom_in">
                                        <div class="services-image">
                                            <img src="{{ asset('landing/images/services/minum-handuk.png') }}" alt="image">
                                        </div>
                                        <div class="services-second-text">
                                            <div class="box-data-services">
                                                <img src="{{ asset('landing/images/services/06-minum-handuk.svg') }}" alt="image">
                                            </div>
                                            <p class="services-sec-title">Air Minum & Handuk</p>
                                            <p class="services-sec-desc">Air minum dan handuk bersih
                                                tersedia untuk membership 6 bulan atau lebih guna menjaga Anda tetap segar selama latihan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ our Services separate Exit ] ========================= -->
@endsection