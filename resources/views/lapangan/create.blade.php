@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Lapangan Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lapangan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama_lapangan">Nama Lapangan</label>
            <input type="text" name="nama_lapangan" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="harga">Harga per Jam (Rp)</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection