@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Lapangan: {{ $lapangan->nama_lapangan }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lapangan.update', $lapangan->id_lapangan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_lapangan">Nama Lapangan</label>
            <input type="text" name="nama_lapangan" class="form-control" value="{{ $lapangan->nama_lapangan }}" required>
        </div>
        <div class="form-group">
            <label for="harga">Harga per Jam (Rp)</label>
            <input type="number" name="harga" class="form-control" value="{{ $lapangan->harga }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection