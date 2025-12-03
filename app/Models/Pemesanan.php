<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    protected $fillable = [
        'id_lapangan',
        'nama', 
        'email', 
        'nomor_telepon', 
        'tanggal_pemesanan', 
        'jam_mulai_sewa', 
        'jam_selesai_sewa', 
        'metode_pembayaran', 
        'total_bayar',
        'status_pembayaran', 
        'snap_token', 
        'order_id', 
    ];

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }
}