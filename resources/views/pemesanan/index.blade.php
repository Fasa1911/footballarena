@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0">
        
        <div class="card-header text-white p-3 d-flex justify-content-between align-items-center"
            style="background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 100%);">

            <h4 class="mb-0 text-white">
                <i class="fas fa-list-alt me-2 text-white"></i> Daftar Pemesanan
            </h4>
            
            @if(Auth::check() && !Auth::user()->is_admin)
                <a href="{{ route('pemesanan.create') }}" class="btn btn-warning btn-sm shadow">
                    <i class="fas fa-plus me-1"></i> Buat Pemesanan Baru
                </a>
            @endif
        </div>

        
        <div class="card-body p-0">
            
            {{-- Pesan Status --}}
            @if(session('success'))
                <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger m-3">{{ session('error') }}</div>
            @endif
            
            {{-- Tabel Responsif --}}
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th scope="col">No.</th> {{-- FIX: Ganti ID jadi No. --}}
                            <th scope="col">Nama</th>
                            <th scope="col">Nomor HP</th>
                            <th scope="col">Lapangan</th>
                            <th scope="col">Tgl</th>
                            <th scope="col">Waktu</th>
                            <th scope="col">Total</th>
                            <th scope="col">Metode</th>
                            
                            {{-- MERGED STATUS --}}
                            <th scope="col">Status</th>

                            <th scope="col">Aksi</th> {{-- Dibuat Icon --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemesanans as $index => $pemesanan)
                            <tr>
                                <td scope="row">{{ $index + 1 }}</td> {{-- FIX: Nomor urut dimulai dari 1 --}}
                                <td>{{ $pemesanan->nama }}</td>
                                <td>{{ $pemesanan->nomor_telepon }}</td>
                                <td>{{ $pemesanan->lapangan->nama_lapangan }}</td>
                                <td>{{ $pemesanan->tanggal_pemesanan }}</td>
                                <td>{{ $pemesanan->jam_mulai_sewa }} - {{ $pemesanan->jam_selesai_sewa }}</td>
                                <td>Rp. {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</td>
                                <td>{{ $pemesanan->metode_pembayaran }}</td>
                                <td>
                                    <div class="d-flex flex-column">

                                        {{-- Status Book (status_pemesanan) --}}
                                        <span class="badge 
                                            @if($pemesanan->status_pemesanan == 'konfirmasi') bg-success
                                            @elseif($pemesanan->status_pemesanan == 'batal') bg-danger
                                            @else bg-warning text-dark @endif mb-1">
                                            Book: {{ ucfirst($pemesanan->status_pemesanan) }}
                                        </span>

                                        {{-- Status Bayar (status_pembayaran) --}}
                                        @if($pemesanan->status_pembayaran == 'success')
                                            <span class="badge bg-primary">Bayar: Lunas</span>
                                        @elseif($pemesanan->status_pembayaran == 'pending')
                                            <span class="badge bg-info text-dark">Bayar: Menunggu</span>
                                        @else
                                            <span class="badge bg-danger">Bayar: Gagal</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">

                                        @if(auth()->user()->is_admin)
                                            {{-- Admin: Ikon Edit --}}
                                            <a href="{{ route('pemesanan.edit', $pemesanan->id_pemesanan) }}"
                                            class="btn btn-sm btn-warning" title="Edit Pemesanan">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @else
                                            {{-- User: Ikon Bayar --}}
                                            @if($pemesanan->status_pembayaran == 'pending' && $pemesanan->metode_pembayaran != 'Cash')
                                                <a href="{{ route('payment.pay', $pemesanan->id_pemesanan) }}"
                                                class="btn btn-sm btn-info" title="Bayar Sekarang">
                                                    <i class="fas fa-credit-card"></i>
                                                </a>
                                            @endif
                                        @endif
                                        
                                        {{-- Ikon Hapus --}}
                                        <form action="{{ route('pemesanan.destroy', $pemesanan->id_pemesanan) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin membatalkan pemesanan ini?')"
                                                title="Hapus Pemesanan">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            
            @if($pemesanans->isEmpty())
                <div class="alert alert-light text-center m-3">
                    Tidak ada data pemesanan yang ditemukan.
                </div>
            @endif

        </div> {{-- End card-body --}}
    </div> {{-- End card --}}
</div>
@endsection