<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Admin Dashboard" name="description" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    @stack('styles')
</head>

<body data-topbar="colored">
    <!-- Begin page -->
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm-dark.png') }}" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="" height="24">
                            </span>
                        </a>

                        <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/logo-sm-light.png') }}" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/logo-light.png') }}" alt="" height="24">
                            </span>
                        </a>
                    </div>

                    <!-- Menu Icon -->
                    <button type="button" class="btn px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </div>

                <div class="d-flex">
                    <!-- App Search -->
                    <form class="app-search d-none d-lg-block">
                        <div class="position-relative">
                            <input type="text" class="form-control border-0" placeholder="Search...">
                            <span class="mdi mdi-magnify"></span>
                        </div>
                    </form>

                    <!-- User -->
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="rounded-circle header-profile-user" 
                                 src="{{ auth()->user()->profile_image ?? asset('assets/images/users/avatar-4.jpg') }}"
                                alt="{{ auth()->user()->name ?? 'User' }}">
                        </button>

                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="{{ route('admin.profile.index') }}"><i
                                    class="mdi mdi-account-circle font-size-16 align-middle me-2 text-muted"></i>
                                <span>Profile</span></a>
                            <a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i
                                    class="mdi mdi-wrench font-size-16 align-middle text-muted me-2"></i>
                                <span>Settings</span></a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-primary"><i
                                        class="mdi mdi-power font-size-16 align-middle me-2 text-primary"></i>
                                    <span>Logout</span></button>
                            </form>
                        </div>
                    </div>

                    <!-- Setting -->
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                            <i class="mdi mdi-cog bx-spin"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">
            <div data-simplebar class="h-100">
                <div class="user-details">
                    <div class="d-flex">
                        <div class="me-2">
                            <img src="{{ auth()->user()->profile_image ?? asset('assets/images/users/avatar-4.jpg') }}" 
                                 alt="{{ auth()->user()->name ?? 'User' }}" 
                                 class="avatar-md rounded-circle">
                        </div>
                        <div class="user-info w-100">
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ auth()->user()->name ?? 'User' }}
                                    <i class="mdi mdi-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="{{ route('admin.profile.index') }}" class="dropdown-item"><i class="mdi mdi-account-circle text-muted me-2"></i>
                                            Profile</a></li>
                                    <li><a href="{{ route('admin.settings.index') }}" class="dropdown-item"><i class="mdi mdi-cog text-muted me-2"></i>
                                            Settings</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item"><i class="mdi mdi-power text-muted me-2"></i>
                                                Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            <p class="text-white-50 m-0">Administrator</p>
                        </div>
                    </div>
                </div>

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Main</li>

                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="waves-effect {{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-home"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.projects.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-folder-multiple"></i>
                                <span>Projects</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.projects.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.index') ? 'mm-active' : '' }}">All Projects</a></li>
                                <li><a href="{{ route('admin.projects.create') }}" class="{{ request()->routeIs('admin.projects.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.posts.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-file-document-multiple"></i>
                                <span>Posts</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.posts.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.index') ? 'mm-active' : '' }}">All Posts</a></li>
                                <li><a href="{{ route('admin.posts.create') }}" class="{{ request()->routeIs('admin.posts.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.clients.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-account-group"></i>
                                <span>Clients</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.clients.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.clients.index') }}" class="{{ request()->routeIs('admin.clients.index') ? 'mm-active' : '' }}">All Clients</a></li>
                                <li><a href="{{ route('admin.clients.create') }}" class="{{ request()->routeIs('admin.clients.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.services.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-briefcase"></i>
                                <span>Services</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.services.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.index') ? 'mm-active' : '' }}">All Services</a></li>
                                <li><a href="{{ route('admin.services.create') }}" class="{{ request()->routeIs('admin.services.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.testimonials.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-format-quote-close"></i>
                                <span>Testimonials</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.testimonials.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.index') ? 'mm-active' : '' }}">All Testimonials</a></li>
                                <li><a href="{{ route('admin.testimonials.create') }}" class="{{ request()->routeIs('admin.testimonials.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->routeIs('admin.tags.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-tag-multiple"></i>
                                <span>Tags</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ request()->routeIs('admin.tags.*') ? 'true' : 'false' }}">
                                <li><a href="{{ route('admin.tags.index') }}" class="{{ request()->routeIs('admin.tags.index') ? 'mm-active' : '' }}">All Tags</a></li>
                                <li><a href="{{ route('admin.tags.create') }}" class="{{ request()->routeIs('admin.tags.create') ? 'mm-active' : '' }}">Add New</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">Account</li>

                        <li>
                            <a href="{{ route('admin.profile.index') }}" class="waves-effect {{ request()->routeIs('admin.profile.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-account"></i>
                                <span>Profile</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.settings.index') }}" class="waves-effect {{ request()->routeIs('admin.settings.*') ? 'mm-active' : '' }}">
                                <i class="mdi mdi-cog"></i>
                                <span>Settings</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/') }}" class="waves-effect" target="_blank">
                                <i class="mdi mdi-home-circle"></i>
                                <span>View Website</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <div class="page-title">
                                    <h4 class="mb-0 font-size-18">@yield('page-title', 'Dashboard')</h4>
                                    @hasSection('page-description')
                                        <p class="text-muted mb-0 mt-1">@yield('page-description')</p>
                                    @endif
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                                        <li class="breadcrumb-item active">@yield('page-title', 'Dashboard')</li>
                                    </ol>
                                </div>
                                @hasSection('page-actions')
                                    <div>
                                        @yield('page-actions')
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- Start page content-wrapper -->
                    <div class="page-content-wrapper">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                    <!-- end page-content-wrapper-->
                </div>
                <!-- Container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12 text-center">
                            <script>document.write(new Date().getFullYear())</script> © Admin Panel <span class="d-none d-sm-inline-block">- Portfolio Management System</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title px-3 py-4">
                <a href="javascript:void(0);" class="right-bar-toggle float-end">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
                <h5 class="m-0">Settings</h5>
            </div>

            <!-- Settings -->
            <hr class="" />
            <h6 class="text-center mb-0">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-1.png') }}" class="img-fluid img-thumbnail" alt="">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input theme-choice" id="light-mode-switch" checked />
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-2.png') }}" class="img-fluid img-thumbnail" alt="">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input theme-choice" id="dark-mode-switch"
                        data-bsStyle="{{ asset('assets/css/bootstrap-dark.min.css') }}" data-appStyle="{{ asset('assets/css/app-dark.min.css') }}" />
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="{{ asset('assets/images/layouts/layout-3.png') }}" class="img-fluid img-thumbnail" alt="">
                </div>
                <div class="form-check form-switch mb-5">
                    <input type="checkbox" class="form-check-input theme-choice" id="rtl-mode-switch"
                        data-appStyle="{{ asset('assets/css/app-rtl.min.css') }}" />
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>

                <h6 class="mb-2">Select Custom Colors</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-default" value="default" onchange="document.documentElement.setAttribute('data-theme-mode', 'default')" checked>
                    <label class="form-check-label" for="theme-default">Default</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-red" value="red" onchange="document.documentElement.setAttribute('data-theme-mode', 'red')">
                    <label class="form-check-label" for="theme-red">Red</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input theme-color" type="radio" name="theme-mode"
                        id="theme-green" value="green" onchange="document.documentElement.setAttribute('data-theme-mode', 'green')">
                    <label class="form-check-label" for="theme-green">Green</label>
                </div>
            </div>
        </div>
        <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
