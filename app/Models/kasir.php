<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Kasir extends Authenticatable
{
    use Notifiable;

      protected $table = 'kasirs';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_telp',

    ];


    protected $hidden = [
    'password',

];


    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_kasir');
    }
}
