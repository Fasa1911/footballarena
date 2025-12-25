<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watumas Futsal Purwokerto - Sistem Pemesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>
    
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">

    <div class="container-fluid">

        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="fas fa-futbol"></i>
            Watumas Futsal Purwokerto
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Navigasi Kiri (Umum) --}}
            <ul class="navbar-nav me-auto">
                {{-- FIX: Beranda mengarah ke root URL / --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        <i class="fas fa-home me-1"></i>
                        Beranda
                    </a>
                </li>
                
                {{-- Tampilkan tautan Pemesanan hanya jika sudah login --}}
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pemesanan.index') }}">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Pemesanan
                    </a>
                </li>
                
                {{-- Tautan Admin (Tampilan Kiri, hanya jika Admin) --}}
                @if(Auth::user()->is_admin)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}" style="font-weight: bold; color: #ffc107;">
                            <i class="fas fa-user-shield me-1"></i>
                            Admin Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lapangan.index') }}" style="color: #28a745;">
                            <i class="fas fa-list-alt me-1"></i>
                            Kelola Lapangan
                        </a>
                    </li>
                @endif
                @endauth
            </ul>
            
            {{-- Navigasi Kanan (Auth/Guest) --}}
            <ul class="navbar-nav ms-auto">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Daftar') }}</a>
                        </li>
                    @endif
                @else
                    {{-- Navigasi Dropdown untuk User yang Sudah Login --}}
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-1"></i>
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            {{-- Tautan Admin (di dalam dropdown jika Admin) --}}
                            @if(Auth::user()->is_admin)
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            
                            {{-- FIX: Tombol Logout --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    {{-- Form tersembunyi untuk proses Logout --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">

    @yield('content')

</main>
<footer class="footer mt-auto">
    <div class="container text-center">
        <div class="row">
            <div class="col-12">
                <h5 class="mb-3">
                    <i class="fas fa-futbol me-2"></i>
                    Watumas Futsal Purwokerto
                </h5>
                <p class="mb-2">Pesan Lapangan Anda sekarang</p>
            </div>
        </div>
    </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(30, 58, 138, 0.95)';
            navbar.style.backdropFilter = 'blur(20px)';
        } else {
            navbar.style.background = 'var(--gradient-primary)'; 
            navbar.style.backdropFilter = 'blur(10px)';
        }
    });

</script>

</body>

</html>