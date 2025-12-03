@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Pemesanan #{{ $pemesanan->id_pemesanan }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemesanan.update', $pemesanan->id_pemesanan) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nama">Nama Pemesan</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $pemesanan->nama) }}" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $pemesanan->email) }}" required>
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $pemesanan->nomor_telepon) }}" required>
        </div>

        <div class="form-group">
            <label for="id_lapangan">Pilih Lapangan</label>
            <select name="id_lapangan" class="form-control" required>
                @foreach($lapangans as $lapangan)
                    <option value="{{ $lapangan->id_lapangan }}" {{ $lapangan->id_lapangan == $pemesanan->id_lapangan ? 'selected' : '' }}>
                        {{ $lapangan->nama_lapangan }} (Rp. {{ number_format($lapangan->harga, 0, ',', '.') }}/Jam)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pemesanan">Tanggal Sewa</label>
            <input type="date" name="tanggal_pemesanan" class="form-control" value="{{ old('tanggal_pemesanan', $pemesanan->tanggal_pemesanan) }}" required>
        </div>
        
        <div class="form-group">
            <label for="jam_mulai_sewa">Jam Mulai</label>
            <input type="time" name="jam_mulai_sewa" class="form-control" value="{{ old('jam_mulai_sewa', $pemesanan->jam_mulai_sewa) }}" required>
        </div>

        <div class="form-group">
            <label for="jam_selesai_sewa">Jam Selesai</label>
            <input type="time" name="jam_selesai_sewa" class="form-control" value="{{ old('jam_selesai_sewa', $pemesanan->jam_selesai_sewa) }}" required>
        </div>
        
        <div class="form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
                <option value="Transfer Bank" {{ $pemesanan->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="E-Wallet" {{ $pemesanan->metode_pembayaran == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                <option value="Cash" {{ $pemesanan->metode_pembayaran == 'Cash' ? 'selected' : '' }}>Cash</option>
            </select>
        </div>
        
        @if(Auth::user()->is_admin)
            <div class="form-group">
                <label for="status_pemesanan">Status Booking (Admin)</label>
                <select name="status_pemesanan" class="form-control" required>
                    <option value="pending" {{ $pemesanan->status_pemesanan == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="konfirmasi" {{ $pemesanan->status_pemesanan == 'konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                    <option value="selesai" {{ $pemesanan->status_pemesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ $pemesanan->status_pemesanan == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status_pembayaran">Status Pembayaran (Admin)</label>
                <select name="status_pembayaran" class="form-control" required>
                    <option value="pending" {{ $pemesanan->status_pembayaran == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="success" {{ $pemesanan->status_pembayaran == 'success' ? 'selected' : '' }}>Success (Lunas)</option>
                    <option value="failure" {{ $pemesanan->status_pembayaran == 'failure' ? 'selected' : '' }}>Failure (Gagal)</option>
                </select>
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Update Pemesanan</button>
        <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection