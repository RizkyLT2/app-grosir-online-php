@extends('layouts.app')

@section('content')

<!-- Begin Page Content -->
<div class="container-fluid" style="width: 30%; margin-left: unset !important;">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center justify-between">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah Data Kategori</h6>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a href="{{ route('Sale_items.index') }}" class="btn btn-secondary">
                        <i class="fa fa-chevron-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('Sale_items.update', $SaleItems->id) }}" method="post">
                @csrf
                @method('patch')
            <div class="mb-3">
                <label for="">
                    <strong>Nama</strong>
                </label>
                <select name="sales_id" value="{{$SaleItems->sales->invoice}}" class="form-control">
                    @foreach($sales as $sales)
                    <option value="{{$sales->id}}">{{$sales->invoice}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Produk</strong>
                </label>
                <select name="product_id" value="{{$SaleItems->product->name}}" class="form-control">
                    @foreach($product as $product)
                    <option value="{{$product->id}}">{{$product->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Qty</strong>
                </label>
                <input type="number" name="qty" value="{{$SaleItems->qty}}" class="form-control" placeholder="Masukkan Qty">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Unit Price</strong>
                </label>
                <input type="decimal" name="unit_price" value="{{$SaleItems->unit_price}}" class="form-control" placeholder="Masukkan Unit Price">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Sub Total</strong>
                </label>
                <input type="decimal" name="subtotal" value="{{$SaleItems->subtotal}}" class="form-control" placeholder="Masukkan subtotal">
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