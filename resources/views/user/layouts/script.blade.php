    <!-- jQuery  -->
    <script src="{{ asset('admin/js/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/js/metismenu.min.js') }}"></script>
    <script src="{{ asset('admin/js/waves.js') }}"></script>
    <script src="{{ asset('admin/js/simplebar.min.js') }}"></script>

    <!-- Sparkline Js-->
    <script src="{{ asset('admin/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Morris Js-->
    <script src="{{ asset('admin/plugins/morris-js/morris.min.js') }}"></script>
    <!-- Raphael Js-->
    <script src="{{ asset('admin/plugins/raphael/raphael.min.js') }}"></script>

    <!-- Custom Js -->
    <script src="{{ asset('admin/js/dashboard-demo.js') }}"></script>

    <!-- third party js -->
    <script src="{{ asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/dataTables.keyTable.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/dataTables.select.min.js') }}"></script>
    <!-- third party js ends -->

    <!-- Datatables init -->
    <script src="{{ asset('admin/pages/datatables-demo.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('admin/js/theme.js') }}"></script>

    <script src="{{ asset('admin/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>

    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            buttonsStyling: true
        }).then(function (result) {
            if (result.value) {
                form.submit();
            }
        });
    });

    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: @json(session('success')),
            type: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    @elseif (session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: @json(session('error')),
            type: 'error',
            timer: 2000,
            showConfirmButton: false
        });
    @endif
    </script>