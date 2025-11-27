<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        return view('home.barang.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_jenis' => 'required|integer|exists:jenis,id',
            'nama'     => 'required|string|max:255',
            'harga'    => 'required|numeric',
            'stok'     => 'required|numeric',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($validated);




        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $jenis   = Jenis::all();
        return view('home.barang.edit', compact('barang', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'gambar'   => 'nullable|image',
            'id_jenis' => 'required|integer|exists:jenis,id',
            'nama'     => 'required|string|max:255',
            'harga'    => 'required|numeric',
            'stok'     => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('barang.index', $barang->id)
                         ->with('success', 'Data barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
