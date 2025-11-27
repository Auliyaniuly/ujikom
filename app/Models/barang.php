<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'gambar',
        'id_jenis',
        'nama',
        'harga',
        'stok',
    ];

    public function jenis()
    {
         return $this->belongsTo(Jenis::class, 'id_jenis');
    }


    public function penjualans()
    {
        return $this->belongsToMany(Penjualan::class, 'penjualan_barangs', 'barang_id', 'penjualan_id');
    }
}
