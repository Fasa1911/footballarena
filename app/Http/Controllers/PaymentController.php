<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; 
use Exception;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.sanitise');
        Config::$is3ds = config('midtrans.3ds');
    }

    public function pay(Pemesanan $pemesanan)
    {
        if ($pemesanan->status_pembayaran == 'success') {
            return redirect()->route('pemesanan.index')->with('success', 'Pemesanan ini sudah lunas.');
        }
        
        if ($pemesanan->metode_pembayaran == 'Cash') {
            return redirect()->route('pemesanan.index')->with('error', 'Pemesanan Cash tidak memerlukan pembayaran Midtrans.');
        }

        if ($pemesanan->snap_token) {
            $snapToken = $pemesanan->snap_token;
        } else {
            $orderId = 'INV-' . time() . '-' . $pemesanan->id_pemesanan;
            
            $params = array(
                'transaction_details' => array(
                    'order_id' => $orderId,
                    'gross_amount' => $pemesanan->total_bayar,
                ),
                'customer_details' => array(
                    'first_name' => $pemesanan->nama,
                    'email' => $pemesanan->email,
                    'phone' => $pemesanan->nomor_telepon,
                ),
                'item_details' => [
                    [
                        'id' => $pemesanan->id_pemesanan,
                        'price' => $pemesanan->total_bayar,
                        'quantity' => 1,
                        'name' => 'Pemesanan Lapangan ' . $pemesanan->lapangan->nama_lapangan,
                    ]
                ]
            );

            try {
                $snapToken = Snap::getSnapToken($params);
                $pemesanan->snap_token = $snapToken;
                $pemesanan->order_id = $orderId;
                $pemesanan->save();

            } catch (Exception $e) {
                Log::error("MIDTRANS PAYMENT EXCEPTION: Gagal membuat Snap Token untuk Pemesanan ID {$pemesanan->id_pemesanan}", [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]);
                return redirect()->route('pemesanan.index')->with('error', 'Gagal membuat transaksi Midtrans. Detail teknis error telah dicatat ke log.');
            }
        }
        
        return view('pemesanan.payment', compact('snapToken', 'pemesanan'));
    }

    public function notificationHandler(Request $request)
    {
        $notif = new \Midtrans\Notification();

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $orderId = $notif->order_id;
        $fraud = $notif->fraud_status;

        $pemesanan = Pemesanan::where('order_id', $orderId)->first();

        if ($pemesanan) {
            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $pemesanan->status_pembayaran = 'pending';
                    } else {
                        $pemesanan->status_pembayaran = 'success';
                    }
                }
            } elseif ($transaction == 'settlement') {
                $pemesanan->status_pembayaran = 'success';
            } elseif ($transaction == 'pending') {
                $pemesanan->status_pembayaran = 'pending';
            } elseif ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $pemesanan->status_pembayaran = 'failure';
            }

            if ($pemesanan->status_pembayaran == 'success' && $pemesanan->status_pemesanan == 'pending') {
                $pemesanan->status_pemesanan = 'konfirmasi';
            }

            $pemesanan->save();
        }

        return response()->json(['status' => 'ok'], 200);
    }
}