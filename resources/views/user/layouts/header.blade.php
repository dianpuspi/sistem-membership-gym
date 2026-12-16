            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex align-items-center">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <div class="header-breadcumb">
                            <h1 class="header-title">Member Gymora</h1>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">

                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item" id="page-header-user-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ asset('admin/images/users/avatar-1.jpg') }}"
                                    alt="Header Avatar">
                                <span class="d-none d-sm-inline-block ml-1">{{ auth()->user()->name }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">

                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('user.profil') }}">
                                    <span>Profile</span>
                                </a>
<a class="dropdown-item d-flex align-items-center justify-content-between" href="#"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <span>Log Out</span>
</a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </header>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>