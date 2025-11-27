<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    public function create()
    {
        return view('home.kasir.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:kasirs,email',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:15',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Kasir::create($validated);

        return redirect()->route('kasir.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    public function update(Request $request, $id)
    {
        $kasir = Kasir::findOrFail($id);

        // Trim dan lowercase email
        $request->merge(['email' => strtolower(trim($request->email))]);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:kasirs,email,' . $kasir->id,
            'password' => 'nullable|string|min:6|confirmed',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:15',
        ]);

        $kasir->nama = $request->nama;
        $kasir->email = $request->email;
        $kasir->alamat = $request->alamat;
        $kasir->no_telp = $request->no_telp;

        if ($request->filled('password')) {
            $kasir->password = Hash::make($request->password);
        }

        $kasir->save();

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Data berhasil dihapus!');
    }
}
