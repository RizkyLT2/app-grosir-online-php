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
                    <a href="{{ route('Sales.index') }}" class="btn btn-secondary">
                        <i class="fa fa-chevron-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('Sales.update', $sales->id) }}" method="post">
                @csrf
                @method('patch')
            <div class="mb-3">
                <label for="">
                    <strong>Invoice</strong>
                </label>
                <input type="text" name="invoice" value="{{$sales->invoice}}" class="form-control" placeholder="Masukkan invoice">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>User</strong>
                </label>
                <select name="user_id" value="{{$sales->user->name}}" class="form-control">
                    @foreach($user as $ser)
                    <option value="{{$ser->id}}">{{$ser->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Customer</strong>
                </label>
                <select name="customer_id" value="{{$sales->customer->name}}" class="form-control">
                    @foreach($customer as $cus)
                    <option value="{{$cus->id}}">{{$cus->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Total</strong>
                </label>
                <input type="text" name="total" value="{{$sales->total}}" class="form-control" placeholder="Masukkan total">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Status</strong>
                </label>
                <input type="text" name="status" value="{{$sales->status}}" class="form-control" placeholder="Masukkan status">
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