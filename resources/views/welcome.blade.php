@extends('layouts.app')

@section('content')
<section class="hero text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Watumas Futsal Purwokerto</h1>
        <p class="lead mb-4">Sewa lapangan futsal terbaik di Purwokerto dengan mudah dan cepat!</p>
        <a href="{{ route('pemesanan.index') }}" class="btn btn-light btn-lg px-4">
            <i class="fas fa-book-open me-2"></i>Pesan Lapangan Sekarang
        </a>
    </div>
</section>

<!-- Fasilitas -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Fasilitas Kami</h2>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/Foto lapangan.jpeg') }}" class="card-img-top" alt="Lapangan 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Lapangan Futsal</h5>
                        <p class="card-text text-muted">Lapangan Futsal yang Berkualitas Tinggi dan Nyaman.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/Tempat nonton.jpeg') }}" class="card-img-top" alt="Lapangan 2">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Area Penonton</h5>
                        <p class="card-text text-muted">Area Penonton yang Luas dan Nyaman.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/Jajanan.jpeg') }}" class="card-img-top" alt="Lapangan 3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Makanan & Minuman</h5>
                        <p class="card-text text-muted">Menyediakan Berbagai Makanan & Minuman yang Halal dan Higienis.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/Parkiran.jpeg') }}" class="card-img-top" alt="Lapangan 3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Parkiran</h5>
                        <p class="card-text text-muted">Area Parkir yang Luas dan Aman</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection