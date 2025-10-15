@extends('layouts.app')

@section('content')

<!-- Begin Page Content -->
<div class="container-fluid" style="width: 30%; margin-left: unset !important;">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center justify-between">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Tambah Data Product</h6>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a href="{{ route('Products.index') }}" class="btn btn-secondary">
                        <i class="fa fa-chevron-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('Products.index') }}" method="post">
                @csrf
            <div class="mb-3">
                <label for="">
                    <strong>Nama</strong>
                </label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Sku</strong>
                </label>
                <input type="text" name="sku" class="form-control" placeholder="Masukkan sku">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Price</strong>
                </label>
                <input type="decimal" name="price" class="form-control" placeholder="Masukkan Harga">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Stock</strong>
                </label>
                <input type="number" name="stock" class="form-control" placeholder="Masukkan stock">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Category</strong>
                </label>
                <select name="category_id" class="form-control">
                    @foreach($category as $cat)
                    <option value="{{$cat->id}}">{{$cat->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

@endsection