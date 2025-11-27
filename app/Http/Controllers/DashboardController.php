<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\Pelanggan;
use App\Models\Penjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $total_barang = Barang::count();
        $total_jenis = Jenis::count();
        $total_pelanggan = Pelanggan::count();
        $total_pendapatan = Penjualan::sum('total');

        $history = penjualan::with('pelanggan')
        ->latest()
        ->take(10)
        ->get();

        return view('home.dashboard', compact(
            'total_barang',
            'total_jenis',
            'total_pelanggan',
            'total_pendapatan',
            'history'
        ));
    }
}
