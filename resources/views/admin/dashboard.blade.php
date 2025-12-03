@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Admin Dashboard</h2>
    <div class="card-group">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Kelola Pemesanan</h5>
                <p class="card-text">Lihat dan kelola semua data pemesanan.</p>
                <a href="{{ route('pemesanan.index') }}" class="btn btn-primary">Lihat Pemesanan</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Kelola Lapangan</h5>
                <p class="card-text">Tambah, edit, atau hapus data Lapangan.</p>
                <a href="{{ route('lapangan.index') }}" class="btn btn-success">Kelola Lapangan</a>
            </div>
        </div>
    </div>
</div>
@endsection