<!DOCTYPE html>
<html lang="ar" dir="rtl">

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>لوحة التحكم</title>

        <!-- Custom fonts for this template-->
        <link href="/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap"
            rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="/admin/css/sb-admin-2.min.css" rel="stylesheet">
        @stack('css')
    </head>

    <body id="page-top">

        <!-- Page Wrapper -->
        <div id="wrapper">

            <!-- Sidebar -->
            <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

                <!-- Sidebar - Brand -->
                <a class="sidebar-brand d-flex align-items-center justify-content-center"
                    href="{{ route('admin.admin') }}">
                    <div class="sidebar-brand-text mx-3">لوحة التحكم</div>
                </a>

                <!-- Nav Item - Dashboard -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.admin') }}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>الرئيسية</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.course') }}">
                        <i class="	fas fa-dumbbell"></i>
                        <span>الكورسات</span></a>
                </li>

                <!-- Nav Item - Pages Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                        aria-expanded="true" aria-controls="collapseTwo">
                        <i class="	fas fa-cheese"></i>
                        <span>الأغذية</span>
                    </a>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="{{ route('admin.diets') }}">الأنظمة الغذائية</a>
                            <a class="collapse-item" href="{{ route('admin.scales') }}">المقاييس</a>
                            <a class="collapse-item" href="{{ route('admin.meals') }}">الوجبات</a>
                            <a class="collapse-item" href="{{ route('admin.reverse_exercises') }}">التمارين العكسية</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.Surveys') }}">
                        <i class="	fas fa-paste"></i>
                        <span>الاستبيان</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.articles') }}">
                        <i class="	far fa-file-alt"></i>
                        <span>المقالات</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.customers') }}">
                        <i class="	fas fa-users"></i>
                        <span>العملاء</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.messages') }}">
                        <i class="	far fa-comment-dots"></i>
                        <span>المراسلات</span></a>
                </li>


                <!-- Sidebar Toggler (Sidebar) -->
                <div class="text-center d-none d-md-inline">
                    <button class="rounded-circle border-0" id="sidebarToggle"></button>
                </div>

            </ul>
            <!-- End of Sidebar -->

            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content">

                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                        <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>

                        <!-- Topbar Navbar -->
                        <ul class="navbar-nav ml-auto">
                            <div class="topbar-divider d-none d-sm-block"></div>

                            <!-- Nav Item - User Information -->
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span
                                        class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::User()->name }}</span>
                                    <img class="img-profile rounded-circle" src="/admin/img/undraw_profile.svg">
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-left shadow animated--grow-in"
                                    aria-labelledby="userDropdown">
                                    <form action="{{ route('logout') }}" method="post">
                                        @csrf
                                        <button class="btn">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            تسجيل الخروج</button>
                                    </form>
                                </div>
                            </li>

                        </ul>

                    </nav>
                    <!-- End of Topbar -->

                    <!-- Begin Page Content -->
                    @yield('content')
                    <!-- /.container-fluid -->

                </div>
                <!-- End of Main Content -->


            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>


        <!-- Bootstrap core JavaScript-->
        <script src="/admin/vendor/jquery/jquery.min.js"></script>
        <script src="/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="/admin/vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="/admin/js/sb-admin-2.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session()->has('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    text: '{{ session('success') }}',
                    timer: 1500,
                    showConfirmButton: false
                });
            </script>
        @endif
        @if (session()->has('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    text: '{{ session('error') }}',
                    timer: 1500,
                    showConfirmButton: false
                });
            </script>
        @endif


        @if ($errors->any())
            <div class="flash-message bg-danger ">
                <div class="text-white">
                    @foreach ($errors->all() as $error)
                        <script>
                            Swal.fire({
                                icon: 'error',
                                text: '{{ $error }}',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        </script>
                    @endforeach
                </div>
            </div>
        @endif
        @stack('js')
    </body>

</html>
