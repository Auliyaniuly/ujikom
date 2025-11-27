@extends('layouts.master')

@section('content')


<div class="content-wrapper">
    <!-- judul halaman pake icon -->
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
    <!-- end judul halaman pake icon -->

<div class="container mb-4">
    <div class="card bg-gradient-info text-white shadow text-center p-4">
        <i class="mdi mdi-paw mdi-48px mb-2"></i>
        <h3 class="mb-1">Selamat datang di Dashboard PetShot!</h3>
        <p class="mb-0">Kelola barang, jenis, pelanggan, dan penjualan dengan mudah 🐶🐱</p>
    </div>
</div>


    <div class="row g-4">
        <!-- Total Barang -->
        <div class="col-md-3">
            <a href="{{ route('barang.index') }}" class="text-decoration-none">
                <div class="card bg-gradient-primary text-white shadow hover-grow">
                    <div class="card-body text-center">
                        <i class="mdi mdi-cube-outline mdi-48px mb-2"></i>
                        <h4>Total Barang</h4>
                        <h2 class="count">{{ $total_barang }}</h2>
                        <p>Jumlah seluruh barang tersedia</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Jenis -->
        <div class="col-md-3">
            <a href="{{ route('jenis.index') }}" class="text-decoration-none">
                <div class="card bg-gradient-success text-white shadow hover-grow">
                    <div class="card-body text-center">
                        <i class="mdi mdi-tag-multiple mdi-48px mb-2"></i>
                        <h4>Total Jenis</h4>
                        <h2 class="count">{{ $total_jenis }}</h2>
                        <p>Kategori barang yang tersedia</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Pelanggan -->
        <div class="col-md-3">
            <a href="{{ route('pelanggan.index') }}" class="text-decoration-none">
                <div class="card bg-gradient-warning text-white shadow hover-grow">
                    <div class="card-body text-center">
                        <i class="mdi mdi-account-multiple mdi-48px mb-2"></i>
                        <h4>Total Pelanggan</h4>
                        <h2 class="count">{{ $total_pelanggan }}</h2>
                        <p>Jumlah pelanggan aktif</p>
                    </div>
                </div>
            </a>
        </div>





        <!-- Total Pendapatan -->
        <div class="col-md-3">
            <div class="card bg-gradient-danger text-white shadow hover-grow">
                <div class="card-body text-center">
                    <i class="mdi mdi-cash-multiple mdi-48px mb-2"></i>
                    <h4 class="font-weight-normal mb-3">Pendapatan <i class="mdi mdi-cash-multiple float-end"></i></h4>
                <h2 class="mb-4">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</h2>
                <p class="card-text">Total pendapatan saat ini</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="card bg-gradient-danger text-white shadow hover-grow p-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                  <div class="card-body text-center">
                    <i class="mdi mdi-cash-multiple mdi-48px mb-2"></i>
                <h3>HISTORY PENJUALAN</h3>
                    <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Total Harga</th>
                                    <th>status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($history as $h)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $h->pelanggan ? $h->pelanggan->nama : '-' }}</td>
                                    <td>{{ $h->tanggal }}</td>
                                    <td>{{ $h->kasir ? $h->kasir->nama : '-' }}</td>
                                    <td>Rp {{ number_format($h->total_harga, 0, ',', '.') }}</td>

                                   <td>

                                        @if ($h->uang_masuk >= $h->total)

                                            <a href="{{ route('penjualan.show', $h->id) }}" class="btn btn-info btn-sm">Sudah lunas</a>
                                        @else

                                            <a href="{{ route('penjualan.edit', $h->id) }}" class="btn btn-warning btn-sm">Belom lunas</a>
                                        @endif


                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>

            </div>

        </div>

    </div>

</div>






<!-- Animasi count -->
<script>
    const counters = document.querySelectorAll('.count');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.innerText;
            let count = 0;
            const increment = Math.ceil(target / 100);

            const step = () => {
                count += increment;
                if(count > target) count = target;
                counter.innerText = count;
                if(count < target) requestAnimationFrame(step);
            };
            step();
        };
        updateCount();
    });
</script>

<style>
    .hover-grow {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .hover-grow:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
</style>
@endsection
