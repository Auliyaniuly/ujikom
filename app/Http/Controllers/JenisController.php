<?php

namespace App\Http\Controllers;

use App\Models\jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenis = Jenis::all();
        return view('home.jenis.index', compact('jenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
        ]);

         Jenis::create($validated);

        return redirect()->route('jenis.index')
                         ->with('success','Data jenis berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(jenis $jenis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $jenis = Jenis::findOrFail($id);
    return view('home.jenis.edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
        {
            $validated = $request->validate([
                'nama' => 'required',
            ]);

            
            $jenis = Jenis::findOrFail($id);


            $jenis->nama = $validated['nama'];
            $jenis->save();

            return redirect()->route('jenis.index')
                            ->with('success','Data jenis berhasil diupdate!');
        }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $jenis = Jenis::findOrFail($id);
         $jenis->delete();

        return redirect()->route('jenis.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
