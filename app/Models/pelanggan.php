<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'no_telp',
    ];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }
}
