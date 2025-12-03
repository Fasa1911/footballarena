@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i> Konfirmasi Pembayaran
                    </h2>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    
                    <h5 class="text-muted mb-4">Detail Transaksi</h5>

                    <div class="mb-4 p-3 border rounded">
                        <p class="mb-1"><strong>Nomor Pemesanan:</strong> #{{ $pemesanan->id_pemesanan }}</p>
                        {{-- FIX: Menggunakan kolom 'nama' dari Model Pemesanan --}}
                        <p class="mb-1"><strong>Atas Nama:</strong> {{ $pemesanan->nama }}</p>
                        <p class="mb-0"><strong>Lapangan:</strong> {{ $pemesanan->lapangan->nama_lapangan ?? 'N/A' }}</p>
                    </div>

                    <div class="text-center my-4">
                        <div class="p-4 bg-light rounded-3 border">
                            <h4 class="text-secondary mb-2">Total yang Harus Dibayar</h4>
                            <h1 class="display-4 text-dark" style="font-weight: 700;">
                                Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}
                            </h1>
                            <p class="text-muted mt-3">Klik 'Bayar Sekarang' untuk diarahkan ke Midtrans Snap.</p>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-5">
                        <button id="pay-button" class="btn btn-success btn-lg shadow-sm w-100 w-md-50 me-md-2">
                            <i class="fas fa-wallet me-2"></i> Bayar Sekarang
                        </button>
                        <a href="{{ route('pemesanan.index') }}" class="btn btn-outline-secondary btn-lg w-100 w-md-50">
                            Batalkan & Kembali
                        </a>
                    </div>
                    
                </div>
                
                <div class="card-footer text-center text-muted">
                    Transaksi diproses melalui Midtrans Sandbox.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script type="text/javascript">
    // FIX: Menggunakan kolom 'nama' dari Model Pemesanan
    const pemesanNama = "{{ $pemesanan->nama }}";
    
    // FIX: Mengganti alert() dengan pesan di konsol atau menggunakan sistem notifikasi
    // Namun, karena ini adalah kode yang sudah ada, kita pertahankan alur redirect.

    document.getElementById('pay-button').onclick = function(){
        // Nonaktifkan tombol untuk menghindari klik ganda
        this.disabled = true; 
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memuat Pembayaran...';

        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                console.log("Pembayaran berhasil! Status: " + result.transaction_status);
                alert(`Pembayaran untuk ${pemesanNama} berhasil!`); // Menggunakan alert sesuai permintaan sebelumnya
                window.location.href = "{{ route('pemesanan.index') }}";
            },
            onPending: function(result){
                console.log("Pembayaran tertunda. Status: " + result.transaction_status);
                alert(`Pembayaran untuk ${pemesanNama} tertunda. Mohon selesaikan proses di Midtrans.`);
                window.location.href = "{{ route('pemesanan.index') }}";
            },
            onError: function(result){
                console.error("Pembayaran gagal! Status: " + result.transaction_status);
                alert(`Pembayaran untuk ${pemesanNama} gagal!`);
                window.location.href = "{{ route('pemesanan.index') }}";
            },
            onClose: function(){
                console.warn('Anda menutup jendela pembayaran. Transaksi dibatalkan.');
                alert('Anda menutup jendela pembayaran. Transaksi dibatalkan.');
                // Mengaktifkan kembali tombol jika user menutup jendela tanpa redirect
                document.getElementById('pay-button').disabled = false;
                document.getElementById('pay-button').innerHTML = '<i class="fas fa-wallet me-2"></i> Bayar Sekarang';
            }
        });
    };
</script>
@endsection