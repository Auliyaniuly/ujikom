<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'id_pelanggan',
        'tanggal',
        'total_harga',
        'diskon',
        'total',
        'uang_masuk',
        'kembalian',
        'id_kasir'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'penjualan_barangs', 'penjualan_id', 'barang_id')
                    ->withPivot('qty')
                    ->withTimestamps();
    }
}
