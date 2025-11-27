<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $pelanggan = Pelanggan::all();
        return view('home.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|numeric|digits_between:10,13'
        ]);

         Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
                         ->with('success','Data  berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
    return view('home.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $pelanggan = Pelanggan::findOrFail($id);
         $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|numeric|digits_between:10,13'
        ]);

         $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
                         ->with('success','Data  berhasil ditambahkan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
         $pelanggan->delete();

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
