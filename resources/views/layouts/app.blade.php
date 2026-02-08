<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Help Desk - @yield('title', 'Home')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-headset"></i>
                <span>IT Help Desk</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>

                    @auth
                        <li class="nav-item ms-2">
                            <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> New Ticket
                            </a>
                        </li>
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-2"></i> Account
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i
                                            class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('tickets.index') }}"><i
                                            class="bi bi-ticket-detailed me-2"></i>My Tickets</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                                Sign In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Get Started
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="col-md-9 mx-auto">
            <!-- Session Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show animate-on-scroll" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show animate-on-scroll" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show animate-on-scroll" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Form Validation Errors -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show animate-on-scroll" role="alert">
                    <div class="d-flex">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <h6 class="alert-heading mb-2">Please fix the following errors:</h6>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li class="small">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <div class="footer-brand">
                        <i class="bi bi-headset me-2"></i>
                        IT Help Desk
                    </div>
                    <p class="text-light mb-4 opacity-75">Professional IT support solutions for modern businesses. We
                        provide 24/7 expert assistance to keep your operations running smoothly.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-github"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 mb-5">
                    <h6 class="fw-bold mb-4 text-white">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="footer-link">IT Support</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Network Monitoring</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Security</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Cloud Services</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-4 mb-5">
                    <h6 class="fw-bold mb-4 text-white">Company</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="footer-link">About Us</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Careers</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Contact</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Blog</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 mb-5">
                    <h6 class="fw-bold mb-4 text-white">Contact Info</h6>
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-envelope me-3 mt-1 opacity-75"></i>
                        <div>
                            <p class="mb-0 fw-semibold">Email</p>
                            <a href="mailto:support@helpdesk.com" class="footer-link">support@helpdesk.com</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <i class="bi bi-clock me-3 mt-1 opacity-75"></i>
                        <div>
                            <p class="mb-0 fw-semibold">Support Hours</p>
                            <p class="mb-0 opacity-75">24/7 Available</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-5 opacity-25">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 opacity-75">&copy; 2024 IT Help Desk. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="footer-link me-4">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function () {
            // Navbar scroll effect
            $(window).on('scroll', function () {
                const navbar = $('.navbar');
                if ($(window).scrollTop() > 50) {
                    navbar.addClass('scrolled');
                } else {
                    navbar.removeClass('scrolled');
                }
            });

            // Smooth scrolling with offset
            $('a[href^="#"]').on('click', function (e) {
                e.preventDefault();
                const targetId = $(this).attr('href');
                if (targetId === '#') return;

                const target = $(targetId);
                if (target.length) {
                    const navbarHeight = $('.navbar').outerHeight();
                    const targetPosition = target.offset().top - navbarHeight - 20;

                    $('html, body').animate({
                        scrollTop: targetPosition
                    }, 600, 'swing');
                }
            });

            $(window).on('scroll', animateOnScroll);
            $(window).on('load', animateOnScroll);

            // Form validation enhancement
            $('form').on('submit', function (e) {
                const submitBtn = $(this).find('button[type="submit"]');
                if (submitBtn.length) {
                    submitBtn.html('<span class="loading"></span> Processing...');
                    submitBtn.prop('disabled', true);
                }
            });

            // Dropdown animation with Bootstrap events
            $(document).on('show.bs.dropdown', '.dropdown', function () {
                const dropdownMenu = $(this).find('.dropdown-menu');
                dropdownMenu.css({
                    'opacity': 0,
                    'transform': 'translateY(-10px)'
                });

                setTimeout(function () {
                    dropdownMenu.css({
                        'transition': 'all 0.3s ease',
                        'opacity': 1,
                        'transform': 'translateY(0)'
                    });
                }, 50);
            });

            // Hover sound effect (optional) - using CSS transitions
            $('.btn, .card, .nav-link').on('mouseenter', function () {
                $(this).css('transition', 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)');
            });

            // Optional: Add hover effects with jQuery
            $('.btn, .card, .nav-link').hover(
                function () {
                    // Mouse enter
                    $(this).css({
                        'transform': 'translateY(-2px)',
                        'box-shadow': '0 5px 15px rgba(0,0,0,0.1)'
                    });
                },
                function () {
                    // Mouse leave
                    $(this).css({
                        'transform': 'translateY(0)',
                        'box-shadow': 'none'
                    });
                }
            );

            // Optional: Back to top button (if you want to add one)
            $(window).on('scroll', function () {
                if ($(this).scrollTop() > 300) {
                    $('.back-to-top').fadeIn(300);
                } else {
                    $('.back-to-top').fadeOut(300);
                }
            });

            // Optional: Initialize tooltips if using Bootstrap tooltips
            if ($('[data-bs-toggle="tooltip"]').length) {
                $('[data-bs-toggle="tooltip"]').tooltip();
            }

            // Optional: Initialize popovers if using Bootstrap popovers
            if ($('[data-bs-toggle="popover"]').length) {
                $('[data-bs-toggle="popover"]').popover();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>