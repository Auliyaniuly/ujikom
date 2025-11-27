@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">Detail Penjualan</h3>
    </div>

    <section>
        <div class="card">
            <div class="card-body">
                <p><h5>Pelanggan: {{ $penjualan->pelanggan->nama }}</h5></p>
                <p><h5>Kasir: {{ $penjualan->kasir->nama }}</h5></p>
                <p><h5>Tanggal: {{ $penjualan->tanggal }}</h5></p>
                <p>Subtotal: Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</p>
                <p>Diskon: {{ $penjualan->diskon }}%</p>
                <p>Total Bayar: Rp {{ number_format($penjualan->total, 0, ',', '.') }}</p>
                <p>Uang Masuk: Rp {{ number_format($penjualan->uang_masuk, 0, ',', '.') }}</p>
                <p>Kembalian: Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</p>


                <hr>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penjualan->barangs as $barang)
                        <tr>
                            <td>{{ $barang->nama }}</td>
                            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td>{{ $barang->pivot->qty }}</td>
                            <td>Rp {{ number_format($barang->harga * $barang->pivot->qty, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr>
                

                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                <a href="{{ route('penjualan.struk', $penjualan->id)}}" class="btn btn-warning" >cetak struk</a>

            </div>
        </div>
    </section>
</div>
@endsection
