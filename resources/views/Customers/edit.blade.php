@extends('layouts.app')

@section('content')

<!-- Begin Page Content -->
<div class="container-fluid" style="width: 30%; margin-left: unset !important;">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center justify-between">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah Data Customers</h6>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a href="{{ route('Customers.index') }}" class="btn btn-secondary">
                        <i class="fa fa-chevron-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('Customers.update', $Customer->id) }}" method="post">
                @csrf
                @method('patch')
            <div class="mb-3">
                <label for="">
                    <strong>Nama</strong>
                </label>
                <input type="text" name="name" value="{{$Customer->name}}" class="form-control" placeholder="Masukkan nama">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Phone</strong>
                </label>
                <input type="text" name="phone" value="{{$Customer->phone}}" class="form-control" placeholder="Masukkan Phone">
            </div>
            <div class="mb-3">
                <button class="btn btn-primary">Diubah</button>
            </div>
        </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

@endsection