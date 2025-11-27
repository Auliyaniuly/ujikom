<!DOCTYPE html>
<html lang="en">
<head>
   <title>cetak struk</title>
   <style>
    body {font-family: Arial; width: 250px;}
    .center {text-align: center;}
    table {width: 100%; font-size: 12px;}
    hr {border:0; border-bottom: 1px; }
    @media {
        .no-print(danshed: Null;)
    }
   </style>
</head>

<body onload="window.print()">

    <div class="center">
        <h4 class="margin:0;">toko lyy</h4>
        <small>jln.margahayu kencana</small>
    </div>


    <hr>
        <p><strong>Pelanggan: {{ $penjualan->pelanggan->nama }}</strong></p>
        <p><strong>Kasir: {{ $penjualan->kasir->nama }}</strong></p>
        <p>Tanggal: {{ $penjualan->tanggal }}</p>

    <hr>

                <table>
                    <thead >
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
            <p><strong>Subtotal: Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></p>
            <p>Diskon: {{ $penjualan->diskon }}%</p>
            <p><strong>Total Bayar: Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong></p>
            <p>Uang Masuk: Rp {{ number_format($penjualan->uang_masuk, 0, ',', '.') }}</p>
            <p>Kembalian: Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</p>

        <hr>

        <div class="center">
        <small>terima kasih</small>
    </div>

    <div class="no-print">
      <a href="{{ route('penjualan.index')}}" class="btn btn-waring mt-3">kembali</a>

    </div>



</body>
</html>
