<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    use HasFactory;
    
    protected $table = 'lapangan';
    protected $primaryKey = 'id_lapangan';
    protected $fillable = [
        'nama_lapangan',
        'alamat',
        'harga_per_jam', 
        'status',
    ];
    
    /**
     * Define the accessor for 'harga' which maps to 'harga_per_jam' column.
     * 
     */
    public function getHargaAttribute()
    {
        return $this->attributes['harga_per_jam'];
    }
}