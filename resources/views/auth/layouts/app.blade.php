<!DOCTYPE html>
<html lang="en">

    <head>
@include('auth.layouts.head')
    </head>

    <body>

        <div class="bg-primary">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center min-vh-100">
                            <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                                <div class="row">
                                    <div class="col-lg-5 d-none d-lg-block bg-register rounded-left"></div>
                                    <div class="col-lg-7">
                                        <div class="p-5">
                                            <div class="text-center">
                                                    <img src="{{asset('admin/images/logo-dark.png')}}" alt="app-logo" height="18" />
                                                </a>
                                            </div>

                                            <!-- Authentication Content -->
                                            @yield('content')
                                            <!-- end Authentication Content -->

                                            <!-- end row -->
                                        </div> <!-- end .padding-5 -->
                                    </div> <!-- end col -->
                                </div> <!-- end row -->
                            </div> <!-- end .w-100 -->
                        </div> <!-- end .d-flex -->
                    </div> <!-- end col-->
                </div> <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->

<!-- Script Start -->
@include('auth.layouts.script')
<!-- End Script -->

    </body>

</html>