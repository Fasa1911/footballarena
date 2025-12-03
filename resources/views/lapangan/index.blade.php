@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Kelola Data Lapangan</h2>
    <a href="{{ route('lapangan.create') }}" class="btn btn-primary mb-3">Tambah Lapangan Baru</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Lapangan</th>
                <th>Harga per Jam (Rp)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lapangans as $lapangan)
                <tr>
                    <td>{{ $lapangan->id_lapangan }}</td>
                    <td>{{ $lapangan->nama_lapangan }}</td>
                    <td>{{ number_format($lapangan->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('lapangan.edit', $lapangan->id_lapangan) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('lapangan.destroy', $lapangan->id_lapangan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection