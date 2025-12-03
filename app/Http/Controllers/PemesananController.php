<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class PemesananController extends Controller
{
    /**
     *  middleware auth
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->is_admin == 1) {
            $pemesanans = Pemesanan::with('lapangan')->latest()->get();
        } else {
            $pemesanans = Pemesanan::with('lapangan')
                                    ->where('nama', Auth::user()->name) 
                                    ->latest()
                                    ->get();
        }

        return view('pemesanan.index', compact('pemesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lapangans = Lapangan::all();
        return view('pemesanan.create', compact('lapangans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_lapangan' => 'required|exists:lapangan,id_lapangan',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'tanggal_pemesanan' => 'required|date',
            'jam_mulai_sewa' => 'required|date_format:H:i',
            'jam_selesai_sewa' => 'required|date_format:H:i|after:jam_mulai_sewa',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,Cash',
        ]);

        $lapangan = Lapangan::find($request->id_lapangan);
        $harga_per_jam = $lapangan->harga;
        $start = strtotime($request->jam_mulai_sewa);
        $end = strtotime($request->jam_selesai_sewa);
        $duration_seconds = $end - $start;
        $duration_hours = $duration_seconds / 3600;
        $total_bayar = $duration_hours * $harga_per_jam;

        $pemesanan = Pemesanan::create([
            'id_lapangan' => $request->id_lapangan,
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
            'jam_mulai_sewa' => $request->jam_mulai_sewa,
            'jam_selesai_sewa' => $request->jam_selesai_sewa,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total_bayar' => $total_bayar,
            'status_pembayaran' => ($request->metode_pembayaran == 'Cash') ? 'success' : 'pending',
        ]);
        
        if ($pemesanan->metode_pembayaran != 'Cash') {
             return redirect()->route('payment.pay', $pemesanan->id_pemesanan)
                         ->with('success', 'Pemesanan berhasil dibuat. Silahkan lanjutkan ke pembayaran.');
        }

        return redirect()->route('pemesanan.index')
                         ->with('success', 'Pemesanan berhasil dibuat dan telah dikonfirmasi (Cash).');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemesanan $pemesanan)
    {
        // $this->authorize('update', $pemesanan); 
        $lapangans = Lapangan::all();
        return view('pemesanan.edit', compact('pemesanan', 'lapangans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'id_lapangan' => 'required|exists:lapangan,id_lapangan',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'tanggal_pemesanan' => 'required|date',
            'jam_mulai_sewa' => 'required|date_format:H:i',
            'jam_selesai_sewa' => 'required|date_format:H:i|after:jam_mulai_sewa',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,Cash',
            'status_pembayaran' => 'required|in:pending,success,failure', 
            'status_pemesanan' => 'required|in:pending,konfirmasi,selesai,batal', 
        ]);

        $lapangan = Lapangan::find($request->id_lapangan);
        $harga_per_jam = $lapangan->harga;
        $start = strtotime($request->jam_mulai_sewa);
        $end = strtotime($request->jam_selesai_sewa);
        $duration_seconds = $end - $start;
        $duration_hours = $duration_seconds / 3600;
        $total_bayar = $duration_hours * $harga_per_jam;

        $pemesanan->update([
            'id_lapangan' => $request->id_lapangan,
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
            'jam_mulai_sewa' => $request->jam_mulai_sewa,
            'jam_selesai_sewa' => $request->jam_selesai_sewa,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pemesanan' => $request->status_pemesanan,
            'total_bayar' => $total_bayar,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}