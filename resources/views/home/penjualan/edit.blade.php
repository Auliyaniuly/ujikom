@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4" style="font-weight: 700;">Pelunasan Penjualan</h3>

                    <div class="mb-4">
                        <h5 style="font-weight: 600;">Informasi Pelanggan</h5>
                        <table class="table table-bordered mt-2">
                            <tr>
                                <th width="40%">Nama Pelanggan</th>
                                <td>{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Total Harga</th>
                                <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Diskon</th>
                                <td>{{ $penjualan->diskon }}%</td>
                            </tr>
                            <tr>
                                <th>Total Bayar Setelah Diskon</th>
                                <td><b>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</b></td>
                            </tr>
                            <tr>
                                <th>Uang Masuk Sebelumnya</th>
                                <td>Rp {{ number_format($penjualan->uang_masuk, 0, ',', '.') }}</td>
                            </tr>
                            @php
                                $sisa = max(0, $penjualan->total - $penjualan->uang_masuk);
                            @endphp
                            <tr class="table-warning">
                                <th>Sisa Bayar</th>
                                <td><b class="text-danger">Rp {{ number_format($sisa, 0, ',', '.') }}</b></td>
                            </tr>
                        </table>
                    </div>

                    <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <label class="mb-2" style="font-weight: 600;">Uang Masuk Tambahan</label>
                        <input
                            type="number"
                            name="uang_masuk"
                            class="form-control form-control-lg"
                            placeholder="Masukkan nominal pembayaran..."
                            required
                        >

                        <button class="btn btn-primary btn-lg btn-block mt-4" style="border-radius: 10px;">
                            Bayar Sekarang
                        </button>

                        <a href="{{ route('penjualan.index') }}"
                           class="btn btn-secondary btn-lg btn-block mt-2"
                           style="border-radius: 10px;">
                           Kembali
                        </a>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
