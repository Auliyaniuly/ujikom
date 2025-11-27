@extends('layouts.master')

@section('content')

<div class="content-wrapper">

    <!-- Header Halaman -->
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span>
          Barang
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    Overview
                    <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Konten -->
    <section>
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-body">

                        <h3 class="mb-3">Barang</h3>

                        <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">+ Tambah Barang</a>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Gambar</th>
                                        <th>Jenis</th>
                                        <th>Nama</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($barang as $b)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                @if($b->gambar)
                                                    <img src="{{ asset('storage/' . $b->gambar) }}"
                                                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;">
                                                @else
                                                    <span class="text-muted">Tidak ada gambar</span>
                                                @endif
                                            </td>

                                            <td>{{ $b->id_jenis ? $b->jenis->nama : '-' }}</td>
                                            <td>{{ $b->nama }}</td>
                                            <td>{{ number_format($b->harga, 0, ',', '.') }}</td>
                                            <td>{{ $b->stok }}</td>

                                            <td>
                                                <a href="{{ route('barang.edit', $b->id) }}"
                                                   class="btn btn-warning btn-sm">Edit</a>

                                                <form action="{{ route('barang.destroy', $b->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>


                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection
