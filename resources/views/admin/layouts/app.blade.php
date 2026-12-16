<!DOCTYPE html>
<html lang="en">

<head>
@include('admin.layouts.head')
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

<!-- ========================= [ Sidebar Section Start ] ========================= -->
@include('admin.layouts.sidebar')
<!-- ========================= [ Sidebar Section Exit ] ========================= -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

<!-- ========================= [ Header Section Start ] ========================= -->
@include('admin.layouts.header')
<!-- ========================= [ Header Section Exit ] ========================= -->

            <div class="page-content">
                <div class="container-fluid">

<!-- ========================= [ Main Section Start ] ========================= -->
@yield('content')
<!-- ========================= [ Main Section Exit ] ========================= -->

            </div>
            <!-- End Page-content -->

<!-- ========================= [ Footer Section Start ] ========================= -->
@include('admin.layouts.footer')
<!-- ========================= [ Footer Section Exit ] ========================= -->

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Overlay-->
    <div class="menu-overlay"></div>

<!-- ========================= [ Script Section Start ] ========================= -->
@include('admin.layouts.script')
<!-- ========================= [ Script Section Exit ] ========================= -->

</body>

</html>