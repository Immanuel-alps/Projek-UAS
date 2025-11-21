<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Beasiswa Sawit')</title>
    
    {{-- Import Bootstrap dan Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --palm-dark-green: #2E7D32;
            --palm-light-green: #4CAF50;
            --palm-brown: #795548;
            --palm-gold: #FFC107;
            --light-bg: #f5fdf5;
        }

        body {
            background-color: var(--light-bg);
            /* Font Poppins perlu diimpor via CDN jika ingin digunakan */
            font-family: 'Poppins', sans-serif; 
        }

        .navbar {
            background-color: var(--palm-dark-green);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            /* Pastikan asset() berfungsi di lingkungan Anda */
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("{{ asset('img/sawit1.jpg') }}");
            background-size: cover;
            background-position: center;
            padding: 4rem 0;
            color: white;
            text-align: center;
            border-radius: 0 0 15px 15px;
        }

        .hero-section h3 {
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(46, 125, 50, 0.3) !important;
        }

        .card-title {
            color: var(--palm-dark-green);
            font-weight: 600;
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--palm-light-green);
            margin-bottom: 1rem;
        }

        .btn-custom {
            background-color: var(--palm-light-green);
            border-color: var(--palm-light-green);
            color: white;
            font-weight: 500;
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
        }

        .btn-custom:hover {
            background-color: var(--palm-dark-green);
            border-color: var(--palm-dark-green);
            color: white;
        }

        .footer {
            background-color: var(--palm-dark-green);
            color: white;
            padding: 1.5rem 0;
            margin-top: 4rem;
        }
        
        {{-- CSS Tambahan untuk Floating Button WhatsApp --}}
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s;
        }

        .whatsapp-float:hover {
            color: #FFF;
            transform: scale(1.1);
        }
    </style>
</head>

<body>

    {{-- Partial Navbar --}}
    @include('partials._navbar')

    {{-- Content dari masing-masing halaman (misalnya dashboard.blade.php) akan diletakkan di sini --}}
    @yield('content')

    {{-- Partial Footer --}}
    @include('partials._footer')

    {{-- Floating Button WhatsApp --}}
    <a href="https://wa.me/6281234567890?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20program%20beasiswa%20sawit." 
       class="whatsapp-float" target="_blank" title="Hubungi kami via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    {{-- Akhir Floating Button --}}

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>