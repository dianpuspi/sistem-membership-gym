@extends('landing.layouts.app')

@section('content')
            <!-- ========================= [ hero section all separate start ] ========================= -->
            <div class="bg-container hero-data-bottom">
                <div class="services-home-hero desck-about">
                    <div class="title-of-hero">
                        <p>Tentang Kami</p>
                        <span><a href="{{ route('home') }}">Beranda</a> - Tentang Kami</span>
                    </div>
                </div>
            </div>
            <!-- ========================= [ hero section all separate Exit ] ========================= -->
            <!-- ========================= [ About section all separate Start ] ========================= -->
            <div class="about-data">
                <div class="container">
                    <div class="row about-detail-data">
                        <div class="col-xl-6 col-lg-6 col-md-12">
                            <div class="all-left-about">
                                <div class="image-data-about mt-0 zoom_in">
                                    <img src="{{ asset('landing/images/about/image-3.png') }}" alt="image" class="position-relative">
                                    <div class="data-experience">
                                        <div class="font-about-exper">
                                            <p class="font-exper count" data-number="14">14</p>
                                            <div class="rounded-about"></div>
                                            <p class="year-exper">Tahun
                                                Pengalaman</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="only-image-about zoom_in">
                                    <img src="{{ asset('landing/images/about/only.png') }}" alt="anu">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12">
                            <div class="all-right-about">
                                <div class="box-data-design fade_down">
                                    <div class="dot-data"></div>
                                    <p class="title-font">Tentang Kami</p>
                                </div>
                                <h2 class="title-about fade_down">
                                    Kami Berupaya Menjadi yang Terdepan di <span>Dunia Kebugaran</span>
                                </h2>
                                <p class="about-detail-desc fade_down">
                                    Kami berkomitmen mengubah cara Anda memandang kebugaran. Ucapkan selamat
                                    tinggal pada alasan untuk menunda olahraga dan sambut
                                    gaya hidup sehat dengan fasilitas gym modern yang nyaman dan lengkap.
                                </p>
                                <p class="about-detail-desc mt-2 fade_down">
                                    Gymora adalah tempat terbaik untuk memulai hidup sehat. Jelajahi berbagai paket
                                    keanggotaan dan fasilitas yang dirancang untuk memenuhi
                                    kebutuhan kebugaran Anda, dengan peralatan terawat dan suasana yang
                                    mendukung semangat berolahraga.
                                </p>
                                <div class="row data-about-ul">
                                    <div class="col-xl-6 col-lg-7 col-md-7 col-sm-6">
                                        <ul class="service-ul zoom_in">
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Akses Alat Gym Lengkap</p>
                                            </li>
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Loker & Kamar Mandi</p>
                                            </li>
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Air Minum</p>
                                            </li>
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Handuk</p>
                                            </li>
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Area Stretching & Functional</p>
                                            </li>
                                            <li class="services-li zoom_in">
                                                <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="about">
                                                <p>Akses Sauna & Area VIP</p>
                                            </li>
                                        </ul>
                                        <div class="data-about-btn zoom_in">
                                            <a href="{{ route('facilities') }}" class="button stoped-btn-about d-inline-flex">
                                                <span class="btn-text">Fasilitas Kami</span>
                                                <img src="{{ asset('landing/images/hero/crack.svg') }}" alt="image">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-5 col-md-5 col-sm-6">
                                        <div class="medal-about zoom_in">
                                            <div class="box-medal">
                                                <img src="{{ asset('landing/images/about/medel.svg') }}" alt="mailup">
                                                <p>Kami Gym Terpercaya dan Berpengalaman</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ About section all separate Exit ] ========================= -->
            <!-- ========================= [ Working Prosess Section Start ] ========================= -->
            <div class="work-data about-data">
                <div class="container">
                    <div class="success-detail fade_down">
                        <div class="box-data-design">
                            <div class="dot-data"></div>
                            <p class="title-font">Alur Keanggotaan</p>
                        </div>
                        <h2 class="title-about">
                            Alur Menjadi Member di <span>Gymora</span>
                        </h2>
                    </div>
                    <div class="testimonial-main prosess-main-data row">
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="work-detail zoom_in">
                                <div class="image-prosess">
                                    <img src="{{ asset('landing/images/prosess/image-1.png') }}" alt="image">
                                </div>
                                <div class="proses-detail">
                                    <div class="number-proses">
                                        01
                                    </div>
                                    <p class="title-proses">Pilih Paket</p>
                                    <p class="prosess-desc">Pilih paket keanggotaan yang sesuai dengan kebutuhan
                                        dan anggaran Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="work-detail zoom_in">
                                <div class="image-prosess">
                                    <img src="{{ asset('landing/images/prosess/image-2.png') }}" alt="image">
                                </div>
                                <div class="proses-detail">
                                    <div class="number-proses">
                                        02
                                    </div>
                                    <p class="title-proses">Isi Data Diri</p>
                                    <p class="prosess-desc">Lengkapi data diri Anda sebagai dasar pembuatan akun
                                        dan kartu member.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="work-detail zoom_in">
                                <div class="image-prosess">
                                    <img src="{{ asset('landing/images/prosess/image-3.png') }}" alt="image">
                                </div>
                                <div class="proses-detail">
                                    <div class="number-proses">
                                        03
                                    </div>
                                    <p class="title-proses">Pembayaran</p>
                                    <p class="prosess-desc">Lakukan pembayaran untuk paket yang dipilih
                                        secara tunai atau transfer.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="work-detail zoom_in">
                                <div class="image-prosess">
                                    <img src="{{ asset('landing/images/prosess/image-4.png') }}" alt="image">
                                </div>
                                <div class="proses-detail">
                                    <div class="number-proses">
                                        04
                                    </div>
                                    <p class="title-proses">Mulai Latihan</p>
                                    <p class="prosess-desc">Setelah pembayaran dikonfirmasi, membership aktif
                                        siap digunakan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="prosess-call testimonial-main zoom_in">
                        <a href="{{ route('pricing') }}" class="button mt-0 ">
                            <span class="btn-text">Lihat Paket</span>
                            <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                        </a>
                        <a href="tel:+911(234)5678899" class="data-call-proses ">
                            <div class="prosess-image">
                                <img src="{{ asset('landing/images/prosess/call-icon.svg') }}" alt="call">
                            </div>
                            <div class="prosess-call-detail">
                                <p class="prog-main">Hubungi Kami</p>
                                <p class="mailup">+62 812 3456 7890</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- ========================= [ Working Prosess Section Exit ] ========================= -->
            <!-- ========================= [ Why Choose Section Start ] ========================= -->
            <div class="about-data" id="why-choose">
                <div class="container">
                    <div class="choose-data fade_down">
                        <div class="box-data-design">
                            <div class="dot-data"></div>
                            <p class="title-font">Kenapa Memilih Kami</p>
                        </div>
                    </div>
                    <div class="row data-why">
                        <div class="col-xl-6 col-lg-6">
                            <h2 class="title-about fade_down">
                                Perawatan Terbaik untuk <span>Tubuh dan Kesehatanmu</span>
                            </h2>
                            <p class="tile-data-about fade_down why-choose-desc">Di Gymora, kami percaya pada
                                kekuatan
                                gaya hidup sehat untuk
                                membentuk masa depan yang lebih baik.
                                Dengan semangat untuk
                                kebugaran dan komitmen kepada para member, kami berdedikasi memberikan
                                solusi terbaik.</p>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="video-data fade_down">
                                <video autoplay muted loop playsinline preload="metadata">
                                    <source src="{{ asset('landing/images/hero/video-home.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                        </div>
                    </div>
                    <div class="row why-choose-data">
                        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                            <div class="why-detail-area fade_down">
                                <div class="top-tilte">
                                    <img src="{{ asset('landing/images/why-choose/arrow.png') }}" alt="about">
                                    <p class="title-top">Paket Fleksibel</p>
                                </div>
                                <p class="title-desc-why">Pilih durasi keanggotaan sesuai kebutuhan, dari
                                    bulanan hingga tahunan.</p>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                            <div class="why-detail-area fade_down">
                                <div class="top-tilte">
                                    <img src="{{ asset('landing/images/why-choose/arrow.png') }}" alt="about">
                                    <p class="title-top">Peralatan Modern</p>
                                </div>
                                <p class="title-desc-why">Alat gym terbaru yang selalu terawat dan siap
                                    digunakan setiap hari.</p>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                            <div class="why-detail-area fade_down">
                                <div class="top-tilte">
                                    <img src="{{ asset('landing/images/why-choose/arrow.png') }}" alt="about">
                                    <p class="title-top">Fasilitas Lengkap</p>
                                </div>
                                <p class="title-desc-why">Loker, kamar mandi, sauna, dan area VIP untuk
                                    kenyamanan Anda berolahraga.</p>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                            <div class="why-detail-area fade_down">
                                <div class="top-tilte">
                                    <img src="{{ asset('landing/images/why-choose/arrow.png') }}" alt="about">
                                    <p class="title-top">Layanan Ramah</p>
                                </div>
                                <p class="title-desc-why">Staf kami siap membantu pendaftaran,
                                    pembayaran, dan perpanjangan membership Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========================= [ Why Choose Section Exit ] ========================= -->

@endsection