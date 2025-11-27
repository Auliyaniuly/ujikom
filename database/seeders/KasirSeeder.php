<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kasirs')->insert([
            'nama' => 'lyy',
            'email' => 'lyy@gmail.com',
            'password' => hash::make('admin123'),
            'alamat' => 'jln.cibo',
            'no_telp' => '085871653868',
        ]);
    }
}
