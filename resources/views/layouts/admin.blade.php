<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
    <!-- Styles -->
    <link rel="stylesheet" id="css-main" href="{{ asset('assets_admin/css/oneui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_admin/js/plugins/ion-rangeslider/css/ion.rangeSlider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_admin/js/plugins/dropzone/dist/min/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_admin/js/plugins/flatpickr/flatpickr.min.css') }}">
    {{-- DataTables --}}
    <link rel="stylesheet" href="{{ asset('assets_admin/js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_admin/js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
    <style type="text/css">
        .block-content.scroll {
            max-height: calc(100vh - 180px);
            overflow-y: auto;
        }

        ::placeholder {
            color: grey !important;
            opacity: 0.6 !important;
        }

        img {
            object-fit: contain !important;
        }

        .perpage {
            font-size: .730rem;
            font-weight: 600;
            line-height: 1.75rem;
            text-transform: uppercase;
            letter-spacing: .0625rem;
        }
        #customFile .custom-file-control:lang(en)::after {
            content: "Select file...";
        }

        #customFile .custom-file-control:lang(en)::before {
            content: "Click me";
        }
    </style>
    @yield('style')
</head>

<body>
    @guest
    @else
    <div id="page-container" class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed main-content-narrow side-trans-enabled">
        <nav id="sidebar" aria-label="Main Navigation">
            <div class="content-header bg-white-5">
                <a class="font-w600 text-dual" href="/">
                    <span class="smini-visible">
                        <img src="{{ asset('images/logo.png') }}" style="width: 25px">
                    </span>
                    <span class="smini-hide font-size-h5 tracking-wider">
                        Admin<span class="font-w400">Panel</span>
                    </span>
                </a>
                <div>
                    <a class="d-lg-none btn btn-sm btn-dual ml-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
                        <i class="fa fa-fw fa-times"></i>
                    </a>
                </div>
            </div>
            <div class="js-sidebar-scroll">
                <div class="content-side">
                    <ul class="nav-main">
                        <li class="nav-main-heading" style="margin-top: -20px;font-size: 10px">Dashboard</li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ (request()->is('admin')) ? 'active' : '' }}" href="{{ url('admin') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">Halaman Utama</span>
                            </a>
                        </li>
                        <li class="nav-main-heading">Shop Medayu Makmur</li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ (request()->is('admin/barang')) ? 'active' : '' }}" href="{{ url('admin/barang') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Barang</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/kategori')) ? 'active' : '' }}" href="{{ url('admin/kategori') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Kategori</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/toko')) ? 'active' : '' }}" href="{{ url('admin/toko') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">list Toko</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/iklan')) ? 'active' : '' }}" href="{{ url('admin/iklan') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Iklan</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/blog')) ? 'active' : '' }}" href="{{ url('admin/blog') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Blog</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/configuration')) ? 'active' : '' }}" href="{{ url('admin/configuration') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Configuration</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/kritik')) ? 'active' : '' }}" href="{{ url('admin/kritik') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Kritik</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/about')) ? 'active' : '' }}" href="{{ url('admin/about') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List About</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/slider')) ? 'active' : '' }}" href="{{ url('admin/slider') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Slider</span>
                            </a>
                        </li>
                        <li class="nav-main-heading">Medayu Makmur</li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ (request()->is('admin/tanya')) ? 'active' : '' }}" href="{{ url('admin/tanya') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Tanya Jawab</span>
                            </a>
                            <a class="nav-main-link {{ (request()->is('admin/kritik_medayu')) ? 'active' : '' }}" href="{{ url('admin/kritik_medayu') }}">
                                <i class="nav-main-link-icon si si-speedometer"></i>
                                <span class="nav-main-link-name">List Kritik</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <header id="page-header">
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-dual mr-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-dual mr-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <div class="dropdown d-inline-block ml-2">
                        <button type="button" class="btn btn-sm btn-dual d-flex align-items-center" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-sm-inline-block ml-1">{{ Auth::user()->name }}</span>
                            <i class="fa fa-fw fa-angle-down d-sm-inline-block ml-1 mt-1"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 border-0" aria-labelledby="page-header-user-dropdown">
                            <div class="p-2">
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                    <span class="fa fa-power-off" style="color: red"></span><span class="font-size-sm font-w500" style="color: red">Log Out</span>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @endguest
        @yield('container')
        @yield('content')
        @guest
        @else
        <footer id="page-footer" class="bg-body-light">
            <div class="content py-3">
                <div class="row font-size-sm">
                    <div class="col-sm-6 order-sm-2 py-1 text-center text-sm-right">
                        <b>Medayu Makmur</b>
                    </div>
                    <div class="col-sm-6 order-sm-1 py-1 text-center text-sm-left">
                        Hak Cipta &copy; <span data-toggle="year-copy"></span>
                    </div>
                </div>
            </div>
        </footer>
        @endguest
    </div>
    <!-- Template By OneUI -->
    <!-- JS Core -->
    <script src="{{ asset('assets_admin/js/oneui.core.min.js') }}"></script>
    <!-- JS -->
    <script src="{{ asset('assets_admin/js/oneui.app.min.js') }}"></script>
    <!-- Page JS Plugins -->
    <script src="{{ asset('assets_admin/js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/pages/be_pages_dashboard.min.js') }}"></script>
    <!-- Page JS Code -->
    <script src="{{ asset('assets_admin/js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/pages/be_ui_animations.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('assets_admin/js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('assets_admin/js/pages/be_tables_datatables.min.js') }}"></script>

    <!-- Page JS Plugins -->
    <script src="https://cdn.ckeditor.com/ckeditor5/27.1.0/classic/ckeditor.js"></script>
    
    <!-- Page JS Helpers (jQuery Sparkline Plugins) -->
    <script>
        ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .catch( error => {
            console.error( error );
        } );

        jQuery(function() {
            One.helpers(['sparkline', 'table-tools-sections', 'easy-pie-chart', 'flatpickr', 'rangeslider']);
        });

        function showPassword() {
            var x = document.getElementById("password");
            var i = document.getElementById("changeicon");

            if (x.type === "password") {
                i.setAttribute("class", "fa fa-eye");
                x.type = "text";
            } else {
                i.setAttribute("class", "fa fa-eye-slash");
                x.type = "password";
            }

        }

        var rupiah = document.getElementById('rupiah');
        rupiah.addEventListener('keyup', function(e){
            // tambahkan 'Rp.' pada saat form di ketik
            // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
            rupiah.value = formatRupiah(this.value, 'Rp. ');
        });

        /* Fungsi formatRupiah */
        function formatRupiah(angka, prefix){
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split           = number_string.split(','),
            sisa            = split[0].length % 3,
            rupiah          = split[0].substr(0, sisa),
            ribuan          = split[0].substr(sisa).match(/\d{3}/gi);

            if(ribuan){
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }

    </script>
    @yield('javascript')
</body>

</html>
