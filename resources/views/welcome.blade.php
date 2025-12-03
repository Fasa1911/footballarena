@extends('layouts.app')

@section('content')
<section class="hero text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Foot Arena</h1>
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
                <img src="{{ asset('images/ronaldo.jpg') }}" class="card-img-top" alt="Lapangan 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Foot Arena 1</h5>
                        <p class="card-text text-muted">Lapangan sintetis berkualitas tinggi dengan fasilitas lengkap.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/ronaldo.jpg') }}" class="card-img-top" alt="Lapangan 2">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Foot Arena 2</h5>
                        <p class="card-text text-muted">Lapangan sintetis berkualitas tinggi dengan fasilitas lengkap.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">
                <img src="{{ asset('images/ronaldo.jpg') }}" class="card-img-top" alt="Lapangan 3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Foot Arena 3</h5>
                        <p class="card-text text-muted">Lapangan sintetis berkualitas tinggi dengan fasilitas lengkap.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection