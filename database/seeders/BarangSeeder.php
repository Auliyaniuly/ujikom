<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            'gambar' => 'nophoto.jpg',
            'jenis' => 'makanan',
            'nama' => 'makanan',
            'harga' => 23000,
            'stok' => 23,

        ]);
    }
}
