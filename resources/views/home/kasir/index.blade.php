@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <!-- judul halaman pake icon -->
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Kasir
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>

            <section class="">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h3>kasir</h3>
                                <a href="{{ route('kasir.create') }}" class="btn btn-primary mb-3"> + tambah kasir</a>
                                 @if(session('success'))
                                    <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                <table class="table table-border">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>nama</th>
                                            <th>email</th>
                                            <th>password</th>
                                            <th>alamat</th>
                                            <th>no telp</th>
                                            <th>action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kasir as $k)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                           <td>{{ $k->nama}}</td>
                                            <td>{{ $k->email}}</td>
                                            <td>{{ $k->password}}</td>
                                            <td>{{ $k->alamat}}</td>
                                            <td>{{ $k->no_telp}}</td>
                                            <td>
                                                <a href="{{ route('kasir.edit', $k->id) }}" class="btn btn-warning btn-sm d-inline">Edit</a>
                                                <form action="{{ route('kasir.destroy', $k->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm d-inline" onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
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

            @endsection
