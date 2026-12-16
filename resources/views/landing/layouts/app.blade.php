<!DOCTYPE html>
<html lang="en">

    <head>
@include('landing.layouts.head')
    </head>

    <body>

<!-- ========================= [ Preloader Section Start ] ========================= -->
@include('landing.layouts.preloader')
<!-- ========================= [ Preloader Section Exit ] ========================= -->

<!-- ========================= [ Header Section Start ] ========================= -->
@include('landing.layouts.header')
<!-- ========================= [ Header Section Exit ] ========================= -->

        <div class="js-scroll">

<!-- ========================= [ Main Section Start ] ========================= -->
@yield('content')
<!-- ========================= [ Main Section Exit ] ========================= -->

<!-- ========================= [ Footer Section Start ] ========================= -->
@include('landing.layouts.footer')
<!-- ========================= [ Footer Section Exit ] ========================= -->

        </div>
        <div class="bottom-line-scotter"></div>
        <a href="#" id="scroll"><i class="ri-arrow-up-s-line"></i></a>

<!-- ========================= [ Script Section Start ] ========================= -->
@include('landing.layouts.script')
<!-- ========================= [ Script Section Exit ] ========================= -->

    </body>

</html>