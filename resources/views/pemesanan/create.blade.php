@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Buat Pemesanan Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama">Nama Pemesan</label>
            {{-- Menggunakan 'nama' Sesuai Kolom DB --}}
            <input type="text" name="nama" class="form-control" value="{{ old('nama', Auth::user()->name ?? '') }}" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            {{-- Menggunakan 'email' Sesuai Kolom DB --}}
            <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            {{-- Menggunakan 'nomor_telepon' Sesuai Kolom DB --}}
            <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon') }}" required>
        </div>

        <div class="form-group">
            <label for="id_lapangan">Pilih Lapangan</label>
            <select name="id_lapangan" class="form-control" required>
                @foreach($lapangans as $lapangan)
                    <option value="{{ $lapangan->id_lapangan }}">{{ $lapangan->nama_lapangan }} (Rp. {{ number_format($lapangan->harga, 0, ',', '.') }}/Jam)</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pemesanan">Tanggal Sewa</label>
            {{-- Menggunakan 'tanggal_pemesanan' Sesuai Kolom DB --}}
            <input type="date" name="tanggal_pemesanan" class="form-control" value="{{ old('tanggal_pemesanan') }}" required>
        </div>
        
        <div class="form-group">
            <label for="jam_mulai_sewa">Jam Mulai</label>
            {{-- Menggunakan 'jam_mulai_sewa' Sesuai Kolom DB --}}
            <input type="time" name="jam_mulai_sewa" class="form-control" value="{{ old('jam_mulai_sewa') }}" required>
        </div>

        <div class="form-group">
            <label for="jam_selesai_sewa">Jam Selesai</label>
            {{-- Menggunakan 'jam_selesai_sewa' Sesuai Kolom DB --}}
            <input type="time" name="jam_selesai_sewa" class="form-control" value="{{ old('jam_selesai_sewa') }}" required>
        </div>
        
        <div class="form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            {{-- Menggunakan 'metode_pembayaran' Sesuai Kolom DB --}}
            <select name="metode_pembayaran" class="form-control" required>
                <option value="Transfer Bank">Transfer Bank (Midtrans)</option>
                <option value="E-Wallet">E-Wallet (Midtrans)</option>
                <option value="Cash">Cash (Bayar di Tempat)</option>
            </select>
            <small class="form-text text-muted">Untuk transfer/E-Wallet akan diarahkan ke Midtrans, Cash akan langsung dikonfirmasi.</small>
        </div>

        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
    </form>
</div>
@endsection