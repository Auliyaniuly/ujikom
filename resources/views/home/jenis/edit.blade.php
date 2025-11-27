@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Edit jenis
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i
                        class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>

    <section class="">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-body">

                    <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama jenis</label>
                                <input type="text" name="nama" id="nama" class="form-control"
                                       value="{{ old('nama', $jenis->nama) }}">

                                @error('nama')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('jenis.index') }}" class="btn btn-secondary">Kembali</a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection
