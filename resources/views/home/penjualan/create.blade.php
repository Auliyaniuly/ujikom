@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header d-flex align-items-center justify-content-between">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2 shadow-sm rounded">
                <i class="mdi mdi-cart-outline"></i>
            </span>
            Form Penjualan
        </h3>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Kembali
        </a>
    </div>

    <section>
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">

                        @if($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <strong>Terjadi kesalahan!</strong>
                                <ul class="mt-2 mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('penjualan.store') }}" method="POST" id="form-penjualan">
                            @csrf

                            <div class="row g-4">


                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pelanggan</label>
                                    <select name="id_pelanggan" class="form-select shadow-sm" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach($pelanggans as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Kasir</label>
                                    <select name="id_kasir" class="form-select shadow-sm" required>
                                        <option value="">-- Pilih Kasir --</option>
                                        @foreach($kasirs as $kasir)
                                            <option value="{{ $kasir->id }}">{{ $kasir->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control shadow-sm" required>
                                </div>


                                <div class="col-12">
                                    <label class="form-label fw-bold">Pilih Barang</label>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle shadow-sm">
                                            <thead class="table-primary text-center">
                                                <tr>
                                                    <th>Pilih</th>
                                                    <th>Nama Barang</th>
                                                    <th>Harga</th>
                                                    <th style="width:120px;">Qty</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($barangs as $barang)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input barang-checkbox"
                                                            data-id="{{ $barang->id }}"
                                                            data-harga="{{ $barang->harga }}">
                                                    </td>

                                                    <td class="fw-semibold">{{ $barang->nama }}</td>

                                                    <td>Rp {{ number_format($barang->harga,0,',','.') }}</td>

                                                    <td>
                                                        <input type="number"
                                                            class="form-control text-center barang-qty shadow-sm"
                                                            data-id="{{ $barang->id }}"
                                                            min="1"
                                                            value="1"
                                                            disabled>

                                                        <input type="hidden" name="qty[{{ $barang->id }}]"
                                                            class="qty-hidden" data-id="{{ $barang->id }}" value="1">

                                                        <input type="hidden" name="id_barang[]" class="hidden-id"
                                                            data-id="{{ $barang->id }}" disabled>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>


                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Subtotal</label>
                                    <input type="number" id="subtotal" name="subtotal"
                                        class="form-control shadow-sm"  readonly >
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Diskon (%)</label>
                                    <input type="number" id="diskon" name="diskon"
                                        class="form-control shadow-sm" min="1" max="99" value="1" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Total Bayar</label>
                                    <input type="number" id="total" name="total"
                                        class="form-control shadow-sm" readonly>
                                    <input type="hidden" id="total_harga" name="total_harga">
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Uang Masuk</label>
                                    <input type="number" id="uang_masuk" name="uang_masuk"
                                        class="form-control shadow-sm" value="0">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Kembalian</label>
                                    <input type="number" id="kembalian" name="kembalian"
                                        class="form-control shadow-sm" readonly>
                                </div>


                                <div class="col-12 text-end mt-3">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="mdi mdi-content-save"></i> Simpan
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection

@section('scripts')
<script src="{{ asset('js/penjualan.js') }}"></script>
@endsection
