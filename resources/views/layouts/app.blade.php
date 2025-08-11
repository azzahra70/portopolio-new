<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name', 'Laravel') }} | @yield('title', 'Dashboard')</title>

    {{-- Font Awesome for icons --}}
    <link href="{{ asset('forend/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    
    {{-- Google Fonts: Nunito (default SB Admin 2) and Rajdhani (for Cyberpunk theme) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- SB Admin 2 CSS --}}
    <link href="{{ asset('forend/css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- Custom Cyberpunk Neon Styles --}}
    <style>
        :root {
            --black-bg: #000000;
            --dark-card: #0A0A0A;
            --neon-blue: #08F7FE;
            --neon-pink: #FE53BB;
            --text-light: #E0E0E0;
            --text-dim: #888888;
            --sidebar-bg-start: #0A0A0A; /* Darker gradient start */
            --sidebar-bg-end: #000000; /* Even darker gradient end */
        }

        body {
            background-color: var(--black-bg);
            color: var(--text-light);
            font-family: 'Rajdhani', sans-serif; /* Override default font */
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Override SB Admin 2 default styles */
        .navbar-nav.sidebar {
            background-image: linear-gradient(180deg, var(--sidebar-bg-start) 10%, var(--sidebar-bg-end) 100%);
            border-right: 1px solid rgba(8, 247, 254, 0.2); /* Subtle neon border */
        }

        .sidebar-brand {
            color: var(--neon-blue) !important;
            border-bottom: 1px solid rgba(254, 83, 187, 0.2); /* Neon pink border */
        }

        .sidebar-brand-icon i {
            color: var(--neon-pink); /* Icon color */
        }

        .sidebar-brand-text {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            text-shadow: 0 0 5px var(--neon-blue); /* Subtle glow */
        }

        .sidebar-divider {
            background-color: var(--text-dim);
            opacity: 0.3;
        }

        .nav-item .nav-link {
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .nav-item .nav-link i {
            color: var(--neon-blue); /* Icon color */
            transition: all 0.3s ease;
        }

        .nav-item .nav-link:hover {
            color: var(--neon-pink);
            background-color: rgba(254, 83, 187, 0.1); /* Subtle pink hover */
        }
        .nav-item .nav-link:hover i {
            color: var(--neon-pink);
        }

        .nav-item.active .nav-link {
            color: var(--neon-pink);
            background-color: rgba(8, 247, 254, 0.15); /* Neon blue active background */
            border-left: 3px solid var(--neon-pink); /* Active border */
        }
        .nav-item.active .nav-link i {
            color: var(--neon-pink);
        }

        .collapse-header {
            color: var(--neon-blue);
            font-weight: 700;
            border-bottom: 1px solid rgba(8, 247, 254, 0.1);
            padding-bottom: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .collapse-item {
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        .collapse-item:hover {
            color: var(--neon-pink);
            background-color: rgba(254, 83, 187, 0.05);
        }

        /* Topbar styles */
        .navbar.topbar {
            background-color: var(--dark-card) !important; /* Dark background */
            border-bottom: 1px solid rgba(8, 247, 254, 0.2);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(8, 247, 254, 0.05) !important; /* Subtle neon shadow */
        }

        .text-gray-600 { /* Username in topbar */
            color: var(--text-light) !important;
            font-family: 'Rajdhani', sans-serif;
        }

        .img-profile {
            border: 2px solid var(--neon-pink); /* Neon border for profile pic */
        }

        .dropdown-menu {
            background-color: var(--dark-card);
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 10px rgba(8, 247, 254, 0.2);
        }

        .dropdown-item {
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        .dropdown-item:hover {
            background-color: rgba(254, 83, 187, 0.1);
            color: var(--neon-pink);
        }
        .dropdown-item i {
            color: var(--neon-blue);
        }
        .dropdown-item:hover i {
            color: var(--neon-pink);
        }

        .dropdown-divider {
            border-top: 1px solid rgba(8, 247, 254, 0.1);
        }

        /* Footer styles */
        .sticky-footer {
            background-color: var(--dark-card) !important;
            border-top: 1px solid rgba(8, 247, 254, 0.2);
            color: var(--text-dim);
        }

        .copyright span {
            color: var(--text-dim);
        }

        /* Scroll to top button */
        .scroll-to-top {
            background-color: var(--neon-blue);
            color: var(--black-bg);
            transition: all 0.3s ease;
        }
        .scroll-to-top:hover {
            background-color: var(--neon-pink);
            color: var(--black-bg);
        }

        /* Modal styles for logout */
        .modal-content {
            background-color: var(--dark-card);
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 15px rgba(8, 247, 254, 0.3);
            color: var(--text-light);
        }
        .modal-header {
            background-color: rgba(8, 247, 254, 0.1);
            border-bottom: 1px solid var(--neon-blue);
        }
        .modal-title {
            color: var(--neon-blue);
        }
        .modal-body {
            color: var(--text-light);
        }
        .modal-footer {
            border-top: 1px solid var(--neon-blue);
        }
        .modal-footer .btn-secondary {
            background-color: var(--text-dim) !important;
            border-color: var(--text-dim) !important;
            color: var(--black-bg) !important;
        }
        .modal-footer .btn-secondary:hover {
            opacity: 0.8;
        }
        .modal-footer .btn-primary {
            background-color: var(--neon-pink) !important;
            border-color: var(--neon-pink) !important;
            color: var(--black-bg) !important;
        }
        .modal-footer .btn-primary:hover {
            opacity: 0.9;
        }

        /* General content area background */
        #content-wrapper {
            background-color: var(--black-bg);
        }
        #content {
            background-color: var(--black-bg);
        }
        .container-fluid {
            background-color: var(--black-bg);
        }
    </style>
</head>
<body id="page-top">

    <div id="wrapper">

        {{-- Sidebar --}}
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            {{-- Sidebar Brand --}}
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin {{ env('APP_NAME')}}</div>
            </a>
            <hr class="sidebar-divider my-0">

            {{-- Nav Item - Dashboard --}}
            <li class="nav-item active">
                <a class="nav-link" href="{{ route('admin.dashboard')}}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">

            {{-- Heading --}}
            <div class="sidebar-heading">
                Interface
            </div>

            {{-- Nav Item - Pages Collapse Menu --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Utama</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Halaman Utama</h6>
                        <a class="collapse-item" href="{{ route('informasi.index')}}">Informasi</a>
                        <a class="collapse-item" href="{{ route('project.index')}}">Project</a>
                        <a class="collapse-item" href="{{ route('Skill.index')}}">Skill</a>
                    </div>
                </div>
            </li>

            {{-- Divider --}}
            <hr class="sidebar-divider d-none d-md-block">

            {{-- Sidebar Toggler (Optional) --}}
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        {{-- End of Sidebar --}}

        {{-- Content Wrapper --}}
        <div id="content-wrapper" class="d-flex flex-column">

            {{-- Main Content --}}
            <div id="content">

                {{-- Topbar --}}
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    {{-- Sidebar Toggle (Topbar) --}}
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    {{-- Topbar Navbar --}}
                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        {{-- Nav Item - User Information --}}
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $informasi->nama_panggilan ?? 'Admin' }}</span>
                                <img class="img-profile rounded-circle" src="{{ !empty($informasi?->foto) ? asset('image/' . $informasi->foto) : 'https://placehold.co/200x200/0A0A0A/08F7FE?text=AZ' }}">
                            </a>
                            {{-- Dropdown - User Information --}}
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                {{-- <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile
                                </a> --}}
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                {{-- End of Topbar --}}

                {{-- Begin Page Content --}}
                <div class="container-fluid">
                    @yield('content')
                </div>
                {{-- /.container-fluid --}}

            </div>
            {{-- End of Main Content --}}

            {{-- Footer --}}
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2025</span>
                    </div>
                </div>
            </footer>
            {{-- End of Footer --}}

        </div>
        {{-- End of Content Wrapper --}}

    </div>
    {{-- End of Page Wrapper --}}

    {{-- Scroll to Top Button --}}
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- Logout Modal --}}
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin untuk logout?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih logout jika ingin keluar</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap core JavaScript --}}
    <script src="{{ asset('forend/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('forend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Core plugin JavaScript --}}
    <script src="{{ asset('forend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    {{-- Custom scripts for all pages --}}
    <script src="{{ asset('forend/js/sb-admin-2.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
