<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>


    @include('admin.component.style')
    @yield('style')
    <style>
        a.dropdown-item:active, a.dropdown-item:focus{
            background-color: #187a4c;
            color: white !important;
        }
        .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #198754;
            border-color: #198754;
        }

        .sidebar-light-success .nav-sidebar>.nav-item>.nav-link.active {
            background-color: #198754;
            color: #fff;
        }
        body {
            font-size: 13px !important;
        }

        /* Navbar, sidebar, footer, cards, tables etc. */
        .content-wrapper,
        .main-footer,
        .main-header,
        .card,
        .table,
        .sidebar,
        .navbar {
            font-size: 13px !important;
        }

        /* Form inputs */
        .form-control {
            font-size: 13px !important;
            padding: 0.25rem 0.5rem !important;
        }

        /* Sidebar nav links */
        .nav-sidebar .nav-link {
            /* padding: 0.3rem 1rem !important; */
            font-size: 13px !important;
        }
        .container-fluid h1 {
            font-size: 18px !important;
        }
        .container-fluid h4 {
            font-size: 18px !important;
        }
        .container-fluid a {
            font-size: 13px !important;
        }
        .container-fluid button {
            font-size: 13px !important;
        }
        /* .btn-outline-success{
            color: #fff;
        } */
    </style>
</head>
<body class="hold-transition light-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        {{-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__wobble" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div> --}}


            @include('admin.component.navbar')

            @include('admin.component.sidebar')


            @yield('main-content')


            <!-- Main Footer -->
        <footer class="main-footer">
            <strong>© Copyright <a href="https://pnac.gov.pk/">www.pnac.gov.pk</a>.</strong>
            All Rights Reserved.
            <div class="float-right d-none d-sm-inline-block">
            <b>Design: [PNAC]</b>
            </div>
        </footer>
    </div>

    <!-- Start app javascript part -->

    @include('admin.component.javascript')
    @if (session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'success',
                title: 'Good',
                text: @json(session('success')),
            });
        });
    </script>
    @endif
    @if (session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'error',
                title: 'Opps',
                text: @json(session('error')),
            });
        });
    </script>
    @endif

    <script>
        $(function () {
          $("#example1").DataTable({
            "responsive": true, "lengthChange": true, "autoWidth": false,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
          $('#example2').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
          });
        });
      </script>
    @yield('script')


</body>
</html>
