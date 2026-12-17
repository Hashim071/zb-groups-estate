<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title & SEO Meta Tags -->
    <title>@yield('title', 'Real Estate Portal')</title>
    <meta name="description" content="@yield('meta_description', 'Find your dream property for sale or rent.')">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('home/assets/img/zb-logo-white.png') }}">

    <!-- CSS start here -->
    <link rel="stylesheet" href="{{ asset('home/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/fontawsome/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/style.css') }}">
    <!-- CSS end here -->

    @stack('styles')
</head>

<body>
    <!-- Preloader start -->
    <div class="fullpage_loader">
        <img src="{{ asset('home/assets/img/fevicon.svg') }}" class="position-absolute top-50 start-50 translate-middle"
            alt="preloader-logo">
        <span class="loader">
        </span>
    </div>
    <!-- Preloader end -->
    <!-- Header section start -->
    <header class="ep-header-section header-two start-0 w-100">
        <div id="sticky-header" class="w-100">
            <nav class="navbar w-100 p-0 navbar-expand-xl d-none d-xl-flex">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('home/assets/img/zb-logo-black.png') }}" width="120px" alt="logo">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">
                                    Home
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    Services
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    About
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    Property
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    Contact
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    Login
                                </a>
                            </li>

                            
                        </ul>
                        <div class="menu-right-info">
                            <button
                                class="icon-box offcanvas-btn black-bg border-0 text-white d-flex align-items-center justify-content-center rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-menu-deep">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 6h16" />
                                    <path d="M7 12h13" />
                                    <path d="M10 18h10" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- offcanvas menu part start -->
            <div class="offcanvas-overlay position-fixed top-0 start-0 w-100 h-100"></div>
            <aside class="offcanvas-menu position-fixed top-0 h-100 bg-white w-100">
                <div class="header-info d-flex align-items-center justify-content-between gap-4">
                    <div class="logo">
                        <a href="#">
                            <img src="{{ asset('home/assets/img/MD-roofing-logo.webp') }}" width="100px"
                                alt="logo">
                        </a>
                    </div>
                    <button
                        class="offcasvas-close black-bg border-0 text-white d-flex align-items-center justify-content-center rounded-pill">
                        <i class="fa-regular fa-xmark"></i>
                    </button>
                </div>
                <div class="des">
                    <p>Reliable local roofers in Salisbury for homes and small commercial properties. We handle
                        everything from
                        leak fixes to full re-roofs on pitched and flat roofs, with tidy workmanship and straight
                        answers. Free,
                        no-obligation quotes.</p>
                </div>
                <div class="contact-info separator">
                    <h4 class="contact-title heading-four">Contact Info</h4>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="info">
                                <h5 class="info-label">
                                    Call Now</h5>
                                <a href="tel:(077)14995-5577" class="info-text">(077)14995-5577</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="info">
                                <h5 class="info-label">Email Us</h5>
                                <a href="mailto:mdroofingltd@outlook.com"
                                    class="info-text">mdroofingltd@outlook.com</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="info">
                                <h5 class="info-label">Office Location</h5>
                                <a href="#" class="info-text">𝗠𝗗 𝗥𝗼𝗼𝗳𝗶𝗻𝗴 Specialist ,Salisbury, UK</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="social-icon pt-30">
                    <h4 class="social-title heading-four">Social Info</h4>
                    <ul class="list-unstyled d-flex align-items-center flex-wrap gap-2">
                        <li><a class="primary-bg d-flex align-items-center justify-content-center rounded-pill"
                                target="_blank" href="https://www.facebook.com/mmroofing2018"><i
                                    class="fab fa-facebook-f"></i></a></li>
                        <li><a class="primary-bg d-flex align-items-center justify-content-center rounded-pill"
                                target="_blank" href="https://www.instagram.com/mdroofing.salisbury/"><i
                                    class="fa-brands fa-instagram"></i></a></li>

                    </ul>
                </div>
            </aside>
            <!-- offcanvas menu part end -->
            <!-- mobile navbar part start -->
            <div class="mobile-menu-area style2 d-block d-xl-none">
                <div class="container">
                    <div class="mobile-topbar">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="logo">
                                <a href="#"> <img src="{{ asset('home/assets/img/md-roofing-main.png') }}"
                                        width="120px" alt="logo"></a>
                            </div>
                            <div class="bars">
                                <i class="fas fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mobile-menu-overlay"></div>
                <div class="mobile-menu-main">
                    <div class="logo">
                        <a href="#"><img src="{{ asset('home/assets/img/md-roofing-main.png') }}"
                                width="120px" alt="logo"></a>
                    </div>
                    <div class="close-mobile-menu"><i class="fas fa-times"></i></div>
                    <div class="menu-body">
                        <div class="menu-list">
                            <ul class="list-unstyled">

                                <li class="sub-mobile-menu">
                                    <a href="#">Home</a>
                                </li>
                                <li class="sub-mobile-menu">
                                    <a href="#">About Us</a>
                                </li>
                                <li class="sub-mobile-menu">
                                    <a href="#">FAQ</a>
                                </li>
                                <li class="sub-mobile-menu">
                                    <a href="#">Contact</a>
                                </li>

                                <li class="sub-mobile-menu">
                                    <a href="#">Login</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="contact-info pt-4 px-3 pb-5">
                        <h4 class="contact-title heading-four">Contact Info</h4>
                        <ul class="list-unstyled">
                            <li class="d-flex align-items-center gap-3">
                                <div
                                    class="icon-box icon-box-border d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="info">
                                    <h5 class="info-label">
                                        Call Now</h5>
                                    <a href="tel:(077)14995-5577" class="info-text">(077)14995-5577</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center gap-3">
                                <div
                                    class="icon-box icon-box-border d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="info">
                                    <h5 class="info-label">Email Us</h5>
                                    <a href="mailto:mdroofingltd@outlook.com"
                                        class="info-text">mdroofingltd@outlook.com</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center gap-3">
                                <div
                                    class="icon-box icon-box-border d-flex align-items-center justify-content-center rounded-pill flex-shrink-0">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="info">
                                    <h5 class="info-label">Office Location</h5>
                                    <a href="#" class="info-text">𝗠𝗗 𝗥𝗼𝗼𝗳𝗶𝗻𝗴 Specialist ,Salisbury,
                                        UK</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- mobile navbar part end -->
        </div>
    </header>
    <!-- Header section end -->


    <main id="ajax-page-content">
        @yield('content')
    </main>

    <!-- Footer section start -->
    <footer class="ep-footer-section style-2 overflow-hidden">
        <div class="footer-bg black-bg rounded-0 position-relative z-1">
            <div class="footer-shape position-absolute start-50 translate-middle-x z-n1">
                <img src="{{ asset('home/assets/img/bg/footer-two-bg.png') }}" alt="footer-two-bg">
            </div>
            <div class="container">
                <div class="get-in-touch rounded-30 mb-80 text-center">
                    <h2 class="heading-two">
                        <a href="#contact">Get In Touch <img
                                src="{{ asset('home/assets/img/icons/arrow-up-right-big.svg') }}" alt="icon"></a>
                    </h2>
                </div>
                <div class="row g-4">
                    <div class="col-xxl-4 col-lg-4">
                        <div class="footer-widget footer-about text-center text-lg-start">
                            <div class="logo pb-30">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('home/assets/img/zb-logo-white.png') }}" width="150px"
                                        alt="Z&amp;B Groups Estate Agency">
                                </a>
                            </div>
                            <p class="pb-30 text-white">We are based in Islamabad and Rawalpindi, helping clients buy,
                                sell, and lease residential homes, plots, and commercial properties with clear guidance
                                and reliable local market insight.</p>
                            <ul
                                class="list-unstyled social-icon d-flex justify-content-center justify-content-lg-start flex-wrap gap-2">
                                <li>
                                    <a href="#contact" aria-label="Facebook">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#contact" aria-label="Instagram">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-lg-2">
                        <div class="footer-widget text-center text-lg-start">
                            <h3 class="heading-five text-white pb-30">Page</h3>
                            <ul class="list-unstyled">
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><a href="#about">About</a></li>
                                <li><a href="#services">Services</a></li>
                                <li><a href="#properties">Properties</a></li>
                                <li><a href="#faq">FAQ</a></li>
                                <li><a href="#contact">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-lg-3">
                        <div class="footer-widget service-widget text-center text-lg-start">
                            <h3 class="heading-five text-white pb-30">Services</h3>
                            <ul class="list-unstyled">
                                <li><a href="#services">Property Sales &amp; Purchase</a></li>
                                <li><a href="#services">Rental &amp; Leasing</a></li>
                                <li><a href="#services">Investment Advisory</a></li>
                                <li><a href="#services">Property Valuation</a></li>
                                <li><a href="#services">Documentation &amp; Property Management</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-lg-3">
                        <div class="footer-widget text-center text-lg-start">
                            <h3 class="heading-five text-white pb-30">Stay Connected</h3>
                            <p class="pb-30 text-white">Subscribe to receive new property listings, sector updates, and
                                market insights from Z&amp;B Groups.</p>

                            <form action="#contact" method="GET" data-no-ajax>
                                <div class="input-group newsletter position-relative">
                                    <input type="email" name="email"
                                        class="form-control shadow-none rounded-pill w-100"
                                        placeholder="Your email..." required>
                                    <button type="submit"
                                        class="theme-btn position-absolute top-50 translate-middle-y flex-shrink-0 style2 border-0 d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                        <i class="fa-solid fa-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="footer-btm">
                    <div class="row g-2">
                        <div class="col-lg-6">
                            <div class="footer-copyright text-center text-lg-start">
                                <p>&copy; Z&amp;B Groups Estate Agency 2026 | All Rights Reserved</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="footer-menu">
                                <ul
                                    class="list-unstyled d-flex flex-wrap justify-content-center justify-content-lg-end align-items-center">
                                    <li><a href="#contact">Terms &amp; Conditions</a></li>
                                    <li><a href="#contact">Privacy Policy</a></li>
                                    <li><a href="#contact">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer section end -->

    <!-- JS start here -->
    <script src="{{ asset('home/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/gsap.js') }}"></script>
    <script src="{{ asset('home/assets/js/gsap-scroll-trigger.js') }}"></script>
    <script src="{{ asset('home/assets/js/gsap-split-text.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.odometer.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('home/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/script.js') }}"></script>
    <script src="{{ asset('home/assets/js/frontend-ajax.js') }}"></script>
    <script src="{{ asset('home/assets/js/inquiry-modal.js') }}"></script>

    <!-- JS end here -->



    @stack('scripts')
</body>

</html>
