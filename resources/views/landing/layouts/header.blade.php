<!-- ========================= [ Header Section Start ] ========================= -->
        <div class="header" id="header">
            <div class="design-data" data-header>
                <div class="logo-nav">
                    <a href="{{ route('home') }}" class="logo-data">
                        <img src="{{asset('landing/images/header/Logo.svg')}}" alt="logo">
                    </a>
                </div>
                <ul class="ul-nav">
                    <li class="li-nav">
                        <a href="{{ route('home') }}" class="navbar-anchor">Beranda</a>
                    </li>
                    <li class="li-nav">
                        <a href="{{ route('about') }}" class="navbar-anchor">Tentang Kami</a>
                    </li>
                    <li class="li-nav">
                        <a href="{{ route('facilities') }}" class="navbar-anchor">Fasilitas</a>
                    </li>
                    <li class="li-nav">
                        <a href="{{ route('pricing') }}" class="navbar-anchor">Paket</a>
                    </li>
                    <li class="li-nav">
                        <a href="{{ route('testimonials') }}" class="navbar-anchor">Testimoni</a>
                    </li>
                </ul>
                <div class="contact-data">
                    <a href="{{ route('register') }}" class="button-design">
                        <span class="btn-text">Daftar Sekarang</span>
                        <img src="{{asset('landing/images/hero/btn-image.svg')}}" alt="img">
                    </a>
                    <a href="javascript:void(0)" class="menu-design">
                        <img src="{{asset('landing/images/hero/menu.svg')}}" alt="menu">
                    </a>
                </div>
            </div>
        </div>
        <!-- ================== menubar Responsive Start ================== -->
        <div class="menu" id="menu">
            <div class="left-design">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('home') }}" class="logo-data">
                        <img src="{{asset('landing/images/header/Logo.svg')}}" alt="logo">
                    </a>
                    <div class="data-close docts-responsive">
                        <button class="close-btn ">
                            <span class="data-closed data-btn">tutup</span>
                            <img src="{{asset('landing/images/header/close-white.svg')}}" alt="close">
                        </button>
                    </div>
                </div>
                <div class="data-page">
                    <ul class="menu-ul">
                        <li class="menu-li">
                            <a href="{{ route('home') }}" class="menu-anhor">
                                <p class="text-menu">Beranda</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ route('about') }}" class="menu-anhor">
                                <p class="text-menu">Tentang Kami</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ route('facilities') }}" class="menu-anhor">
                                <p class="text-menu">Fasilitas</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ route('pricing') }}" class="menu-anhor">
                                <p class="text-menu">Paket</p>
                            </a>
                        </li>
                        </li>
                        <li class="menu-li">
                            <a href="{{ route('testimonials') }}" class="menu-anhor">
                                <p class="text-menu">Testimoni</p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="data-main-contact">
                    <p class="mex-tilte">Hubungi Kami</p>
                    <div class="design-call-left">
                        <p>Telepon</p>
                        <a href="tel:+911234567890" class="call-data-left">+62 812 3456 7890</a>
                    </div>
                    <div class="design-call-left">
                        <p>Email</p>
                        <a href="mailto:example@gmail.com" class="call-data-left">halo@gymora.com</a>
                    </div>
                    <div class="design-call-left">
                        <p>Alamat</p>
                        <a href="https://www.google.com/maps/search/121+Parkview+Square+St,+NY+10012/@40.807134,-74.5522902,107839m/data=!3m2!1e3!5s0x89c2f60ced07bf3f:0xe8e0c9ebf4c283b4?authuser=0&entry=ttu&g_ep=EgoyMDI1MDkwMy4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank" class="call-data-left">Jl. Sidodadi Timur No. 24, Semarang</a>
                    </div>
                </div>
            </div>
            <div class="right-design">
                <div class="data-close">
                    <button class="close-btn">
                        <span class="data-closed">tutup</span>
                        <img src="{{asset('landing/images/header/close.svg')}}" alt="close">
                    </button>
                </div>
                <div class="data-contact">
                    <p class="title-get-data">Hubungi Kami</p>
                    <div class="design-call">
                        <p>Telepon</p>
                        <a href="tel:+911234567890" class="call-data">+62 812 3456 7890</a>
                    </div>
                    <div class="design-call">
                        <p>Email</p>
                        <a href="mailto:example@gmail.com" class="call-data">halo@gymora.com</a>
                    </div>
                    <div class="design-call">
                        <p>Alamat</p>
                        <a href="https://www.google.com/maps/search/121+Parkview+Square+St,+NY+10012/@40.807134,-74.5522902,107839m/data=!3m2!1e3!5s0x89c2f60ced07bf3f:0xe8e0c9ebf4c283b4?authuser=0&entry=ttu&g_ep=EgoyMDI1MDkwMy4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank" class="call-data">Jl. Sidodadi Timur No. 24, Semarang</a>
                    </div>
                    <div class="design-call">
                        <p>Ikuti Kami</p>
                        <div class="social-data-design">
                            <a href="http://dribbble.com/" target="_blank" class="social-design">
                                <i class="ri-dribbble-line"></i>
                            </a>
                            <a href="https://www.instagram.com/" target="_blank" class="social-design">
                                <i class="ri-instagram-line"></i>
                            </a>
                            <a href="https://www.youtube.com/" target="_blank" class="social-design">
                                <i class="ri-youtube-line"></i>
                            </a>
                            <a href="https://web.whatsapp.com/" target="_blank" class="social-design">
                                <i class="ri-whatsapp-line"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ================== menubar Responsive Exit ================== -->
        <!-- ========================= [ Header Section Exit ] ========================= -->