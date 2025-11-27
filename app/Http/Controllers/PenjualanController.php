<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Kasir;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with('pelanggan', 'kasir')->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $kasirs = Kasir::all();
        $barangs = Barang::all();

        return view('home.penjualan.create', compact('pelanggans', 'kasirs', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|integer|exists:pelanggans,id',
            'tanggal' => 'required|date',
            'id_barang' => 'required|array',
            'id_barang.*' => 'integer|exists:barangs,id',
            'qty' => 'required|array',
            'total_harga' => 'required|numeric',

            'diskon' => 'required|integer|min:1|max:99',

            'total' => 'required|numeric',
            'uang_masuk' => 'required|numeric|min:0',
            'id_kasir' => 'required|integer|exists:kasirs,id',
        ]);

        $kembalian = max(0, $request->uang_masuk - $request->total);

        $penjualan = Penjualan::create([
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal' => $request->tanggal,
            'total_harga' => $request->total_harga,
            'diskon' => $request->diskon,
            'total' => $request->total,
            'uang_masuk' => $request->uang_masuk,
            'kembalian' => $kembalian,
            'id_kasir' => $request->id_kasir,
        ]);



        $syncData = [];
        foreach ($request->id_barang as $id) {
            $syncData[$id] = ['qty' => $request->qty[$id]];
        }
        $penjualan->barangs()->sync($syncData);


        foreach ($request->id_barang as $index=>$id_barang){
            $barang = Barang::find($id_barang);
            $qty = $request->qty[$id_barang];
            if ($barang > $qty->stok);
           return back()->with('error',"stok barang '{{$barang->nama_barang}}' tidak mencukupi. sisa stok: {{$barang->stok}}");
        }

       // foreach ($request->id_barang as $index=>$id_barang)
       // $barang = Barang::findOrFail([$id_barang]);
        //if ($barang->stok >$jumlah); {
          //  return back()->with('error', 'stok'.$barang->nama_barang.'tidak mencukupi');
       // }
       // $barang->stok -= $jumlah;
       // $barang->save();


        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan!');
    }

    public function show($id)
    {
        $penjualan = Penjualan::with('pelanggan', 'kasir', 'barangs')->findOrFail($id);
        return view('home.penjualan.show', compact('penjualan'));
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return view('home.penjualan.edit', compact('penjualan'));
    }

    public function update(Request $request, $id)
{
    $penjualan = Penjualan::findOrFail($id);

    $request->validate([
        'uang_masuk' => 'required|numeric|min:1',
    ]);

    $tambahan = $request->uang_masuk;
    $total = $penjualan->total;
    $sudahMasuk = $penjualan->uang_masuk;

    // hitung sisa
    $sisa = $total - $sudahMasuk;

    // jika lebih dari sisa → hitung kembalian
    if ($tambahan > $sisa) {
        $kembalian = $tambahan - $sisa;
        $tambahan = $sisa; // supaya pas
    } else {
        $kembalian = 0;
    }

    // update pembayaran
    $penjualan->uang_masuk += $tambahan;
    $penjualan->save();

    return redirect()
        ->route('penjualan.index')
        ->with('success', 'Pembayaran berhasil! Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
}


    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function struk($id)
    {
        $penjualan = Penjualan::with('barangs')->findOrFail($id);
        return view('home.penjualan.struk', compact('penjualan'));
    }
}
