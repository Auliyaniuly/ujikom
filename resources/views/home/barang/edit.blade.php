@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-warning text-white me-2">
                <i class="mdi mdi-pencil-box"></i>
            </span> Edit Barang
        </h3>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('barang.update', $barang->id) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Gambar -->
                            <div class="mb-3">
                                <label class="form-label">Gambar Saat Ini</label><br>
                                @if($barang->gambar)
                                    <img src="{{ asset('storage/'.$barang->gambar) }}"
                                         width="120"
                                         class="mb-2 rounded">
                                @else
                                    <p class="text-muted">Belum ada gambar</p>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label">Ganti Gambar (opsional)</label>
                                <input type="file" name="gambar" id="gambar" class="form-control">
                                @error('gambar')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Jenis -->
                            <div class="mb-3">
                                <label for="id_jenis" class="form-label">Jenis</label>
                                <select name="id_jenis" id="id_jenis" class="form-control">
                                    @foreach($jenis as $j)
                                        <option value="{{ $j->id }}"
                                            {{ $barang->id_jenis == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_jenis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Barang</label>
                                <input type="text" name="nama" id="nama" class="form-control"
                                       value="{{ old('nama', $barang->nama) }}">
                                @error('nama')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" name="harga" id="harga" class="form-control"
                                       value="{{ old('harga', $barang->harga) }}">
                                @error('harga')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" name="stok" id="stok" class="form-control"
                                       value="{{ old('stok', $barang->stok) }}">
                                @error('stok')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-warning">Update</button>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
