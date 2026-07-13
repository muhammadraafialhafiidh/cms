<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', app_setting('app_short_name', 'SILAPAN') . ' - ' . app_setting('app_name', 'DKPP Banyumas'))</title>
    <meta name="description" content="@yield('meta_description', 'Sistem Informasi Layanan dari ' . app_setting('app_name', 'DKPP Kabupaten Banyumas'))">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="@yield('title', app_setting('app_short_name', 'SILAPAN') . ' - ' . app_setting('app_name', 'DKPP Banyumas'))">
    <meta property="og:description" content="@yield('meta_description', 'Sistem Informasi Layanan dari ' . app_setting('app_name', 'DKPP Kabupaten Banyumas'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ app_setting('app_logo') ? asset('images/' . app_setting('app_logo')) : asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')
</head>
<body>

    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <!-- Back to Top Button -->
    <a href="#" id="backToTopBtn" class="btn btn-warning position-fixed rounded-circle shadow" style="bottom: 30px; right: 30px; width: 50px; height: 50px; display: none; z-index: 999; align-items: center; justify-content: center;">
        <i class="bi bi-arrow-up fs-4"></i>
    </a>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Back to Top Script -->
    <script>
        window.addEventListener('scroll', function() {
            var btn = document.getElementById('backToTopBtn');
            if (window.scrollY > 300) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
            }
        });
        
        document.getElementById('backToTopBtn').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Navbar Scroll Effect
        var navbar = document.getElementById('mainNavbar');
        var isNavbarExpanded = false;

        var myCollapsible = document.getElementById('navbarNav');
        if (myCollapsible) {
            myCollapsible.addEventListener('show.bs.collapse', function () {
                isNavbarExpanded = true;
                if (navbar) {
                    navbar.classList.remove('navbar-transparent');
                    navbar.classList.add('navbar-solid');
                }
            });
            myCollapsible.addEventListener('hide.bs.collapse', function () {
                isNavbarExpanded = false;
                if (navbar && window.scrollY <= 50) {
                    navbar.classList.add('navbar-transparent');
                    navbar.classList.remove('navbar-solid');
                }
            });
        }

        window.addEventListener('scroll', function() {
            if (navbar && !isNavbarExpanded) {
                if (window.scrollY > 50) {
                    navbar.classList.remove('navbar-transparent');
                    navbar.classList.add('navbar-solid');
                } else {
                    navbar.classList.add('navbar-transparent');
                    navbar.classList.remove('navbar-solid');
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
