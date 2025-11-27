@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> penjualan
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>

    <section>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h3>Penjualan</h3>
                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">+ Tambah Penjualan</a>

                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Total Harga</th>
                                    <th>Diskon</th>
                                    <th>Total Bayar</th>
                                    <th>Uang Masuk</th>
                                    <th>Kembalian</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penjualan as $pj)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pj->pelanggan ? $pj->pelanggan->nama : '-' }}</td>
                                    <td>{{ $pj->tanggal }}</td>
                                    <td>{{ $pj->kasir ? $pj->kasir->nama : '-' }}</td>
                                    <td>Rp {{ number_format($pj->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pj->diskon, 0, ',', '.') }} %</td>
                                    <td>Rp {{ number_format($pj->total, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($pj->uang_masuk, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($pj->kembalian, 0, ',', '.') }}</td>

                                   <td>

                                        @if ($pj->uang_masuk >= $pj->total)

                                            <a href="{{ route('penjualan.show', $pj->id) }}" class="btn btn-info btn-sm">Sudah lunas</a>
                                        @else

                                            <a href="{{ route('penjualan.edit', $pj->id) }}" class="btn btn-warning btn-sm">Belom lunas</a>
                                        @endif

                                        <form action="{{ route('penjualan.destroy', $pj->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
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
