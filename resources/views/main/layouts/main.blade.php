<!DOCTYPE html>
<html lang="ar" dir="rtl">

    <head>
        <title>{{ $title ?? 'LHBS' }}</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Stylesheets -->
        <link rel="stylesheet" href="{{ asset('main/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/font-awesome.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/owl.carousel.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/nice-select.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/magnific-popup.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/slicknav.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('main/css/animate.css') }}" />

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap"
            rel="stylesheet">

        <!-- Main Stylesheets -->
        <link rel="stylesheet" href="{{ asset('main/css/style.css') }}" />
        @stack('css')
    </head>

    <body>
        <!-- Page Preloder -->
        <div id="preloder">
            <div class="loader"></div>
        </div>

        <!-- Header Section -->
        <header class="header-section">
            <div class="header-bottom">
                <a href="/" class="site-logo">
                    <img src="/main/img/logo.png" alt="">
                </a>
                <div class="container">
                    <ul class="main-menu">
                        <li><a href="/" class={{ $page == 'index' ? 'active' : '' }}>الرئيسية</a>
                        </li>
                        <li><a href="/#about">حول المنصة</a></li>
                        <li><a href="{{ route('courses') }}"
                                class="{{ $page == 'courses' ? 'active' : '' }}">الكورسات</a>
                            <ul class="sub-menu">
                                <li><a href="{{ route('courses') }}">جميع الكورسات</a></li>
                                <li><a href="{{ route('courses') }}?type=special">كورسات خاصة</a></li>
                            </ul>
                        </li>
                        <li><a href="#" class="{{ $page == 'sections' ? 'active' : '' }}">الخدمات الأساسية</a>
                            <ul class="sub-menu">
                                <li><a href="{{ route('articles') }}">المقالات</a></li>
                                <li><a href="{{ route('diets') }}">الأنظمة الغذائية</a></li>
                                <li><a href="{{ route('meal') }}">اصنع وجبتك</a></li>
                                <li><a href="{{ route('reverse_exercises') }}">التمارين العكسية</a></li>
                            </ul>
                        </li>
                        <li><a href="/#contact">تواصل معنا</a></li>
                        @if (auth()->guard('web')->check() or auth()->guard('trainer')->check())
                            <li class=""><a class="{{ $page == 'profile' ? 'active' : '' }}"
                                    href="{{ route('profile') }}">الملف الشخصي</a>
                            </li>
                            <li class="">
                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button class="btn btn-outline-light">تسجيل الخروج</button>
                                </form>
                            </li>
                        @else
                            <li class=""><a href="{{ route('login') }}">تسجيل الدخول</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </header>
        <!-- Header Section end -->

        @yield('content')


        <!-- Gallery Section -->
        @if (!Request::is('User-Profile'))
            <div class="gallery-section" dir="ltr">
                <div class="gallery-slider owl-carousel">
                    <div class="gs-item">
                        <img src="/main/img/gallery/1.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                    <div class="gs-item">
                        <img src="/main/img/gallery/2.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                    <div class="gs-item">
                        <img src="/main/img/gallery/3.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                    <div class="gs-item">
                        <img src="/main/img/gallery/4.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                    <div class="gs-item">
                        <img src="/main/img/gallery/5.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                    <div class="gs-item">
                        <img src="/main/img/gallery/6.jpg" alt="">
                        <div class="gs-hover">
                            <i class="fa fa-instagram"></i>
                            <p>LHBS.yoga</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Gallery Section end -->
        @endif
        <!-- Footer Section -->
        <footer class="footer-section">
            <div class="container">
                <div class="footer-bottom">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="footer-social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-instagram"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="copyright">
                                <script>
                                    document.write(new Date().getFullYear());
                                </script> جميع الحقوق محفوظة
                                &copy;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Footer Section end -->

        <div class="back-to-top"><img src="/main/img/icons/up-arrow.png" alt=""></div>

        <!-- Search model -->
        <div class="search-model set-bg" data-setbg="img/search-bg.jpg">
            <div class="h-100 d-flex align-items-center justify-content-center">
                <div class="search-close-switch"><i class="material-icons">close</i></div>
                <form class="search-moderl-form">
                    <input type="text" id="search-input" placeholder="Search">
                    <button><img src="/main/img/icons/search-2.png" alt=""></button>
                </form>
            </div>
        </div>
        <!-- Search model end -->

        <!--====== Javascripts & Jquery ======-->
        <script src="{{ asset('main/js/vendor/jquery-3.2.1.min.js') }}"></script>
        <script src="{{ asset('main/js/bootstrap.bundle.min.js') }}"></script>

        <script src="{{ asset('main/js/jquery.slicknav.min.js') }}"></script>
        <script src="{{ asset('main/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('main/js/jquery.nice-select.min.js') }}"></script>
        <script src="{{ asset('main/js/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('main/js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('main/js/main.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session()->has('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    text: '{{ session('success') }}',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
        @endif
        @if (session()->has('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    text: '{{ session('error') }}',
                    // timer: 2000,
                    showConfirmButton: true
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
                                // timer: 2000,
                                showConfirmButton: true
                            });
                        </script>
                    @endforeach
                </div>
            </div>
        @endif

        @stack('js')
    </body>

</html>
