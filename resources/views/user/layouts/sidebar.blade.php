        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!-- LOGO -->
                <div class="navbar-brand-box">
                    <a href="{{ route('user.dashboard') }}" class="logo">
                        <span>
                            <img src="{{ asset('admin/images/logo-light.png') }}" alt="" height="15">
                        </span>
                        <i>
                            <img src="{{ asset('admin/images/logo-small.png') }}" alt="" height="24">
                        </i>
                    </a>
                </div>

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Menu</li>

                        <li>
                            <a href="{{ route('user.dashboard') }}"><i class="feather-home"></i><span>Dashboard</span></a>
                        </li>

                        <li class="menu-title">Membership</li>

                        <li>
                            <a href="{{ route('user.membership') }}"><i class="feather-users"></i><span>Membership</span></a>
                        </li>

                        <li>
                            <a href="{{ route('user.riwayat-pembayaran') }}"><i class="feather-package"></i><span>Riwayat Transaksi</span></a>
                        </li>

                        <li>
                            <a href="{{ route('user.kartu-member') }}"><i class="feather-shopping-cart"></i><span>Kartu Member</span></a>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->