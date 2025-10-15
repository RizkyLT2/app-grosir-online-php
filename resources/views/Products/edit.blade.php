@extends('layouts.app')

@section('content')

<!-- Begin Page Content -->
<div class="container-fluid" style="width: 30%; margin-left: unset !important;">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center justify-between">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah Data Product</h6>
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
            <form action="{{ route('Products.update', $product->id) }}" method="post">
                @csrf
                @method('patch')
            <div class="mb-3">
                <label for="">
                    <strong>Nama</strong>
                </label>
                <input type="text" name="name" value="{{$product->name}}" class="form-control" placeholder="Masukkan nama">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Sku</strong>
                </label>
                <input type="text" name="sku" value="{{$product->sku}}" class="form-control" placeholder="Masukkan sku">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>price</strong>
                </label>
                <input type="text" name="sku" value="{{$product->price}}" class="form-control" placeholder="Masukkan price">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Stok</strong>
                </label>
                <input type="text" name="stok" value="{{$product->stok}}" class="form-control" placeholder="Masukkan stok">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Category</strong>
                </label>
                <input type="text" name="category" value="{{$product->category->name}}" class="form-control" placeholder="Masukkan category">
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