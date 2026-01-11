<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'soapboyzzzzzzz - Laundry Shoes')</title>
    <meta name="description"
        content="@yield('description', 'Soapboyzzzzzz - Layanan laundry sepatu profesional di Bandung. Cuci sepatu cepat, bersih, dan aman.')">
    <meta name="author" content="Dzaky Mushaddaq">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    @stack('styles')
</head>

<body>
    <!-- Header Navigation -->
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Soapboyz Logo">
            </a>

            <button class="nav-toggle" aria-controls="main-nav" aria-expanded="false">☰</button>
            <nav id="main-nav" class="site-nav">
                <ul>
                    <li><a href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang
                            Kami</a></li>
                    <li><a href="{{ route('services') }}"
                            class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
                    <li><a href="{{ route('testimonials') }}"
                            class="{{ request()->routeIs('testimonials') ? 'active' : '' }}">Testimoni</a></li>
                    <li><a href="{{ route('tracking') }}"
                            class="{{ request()->routeIs('tracking') ? 'active' : '' }}">Tracking</a></li>
                    <li><a href="{{ route('contact') }}"
                            class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="container" style="padding-top: 1rem;">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container" style="padding-top: 1rem;">
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>&copy; <span id="year"></span> soapboyzzzzzzz | Laundry Shoes</p>
            <p style="font-size: 0.85rem; color: #888; margin-top: 5px;">
                Dibuat oleh: <strong>Dzaky Mushaddaq</strong> | Laravel + Node.js API
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>