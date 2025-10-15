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
                    <a href="{{ route('Payments.index') }}" class="btn btn-secondary">
                        <i class="fa fa-chevron-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('Payments.update', $payment->id) }}" method="post">
                @csrf
                @method('patch')
            <div class="mb-3">
                <label for="">
                    <strong>Nama</strong>
                </label>
                <select name="sales_id" value="{{$payment->sales->invoice}}" class="form-control">
                    @foreach($sales as $sales)
                    <option value="{{$sales->id}}">{{$sales->invoice}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Jumlah</strong>
                </label>
                <input type="number" name="amount" value="{{$payment->amount}}" class="form-control" placeholder="Masukkan jumlah">
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Method</strong>
                </label>
                <select name="method" class="form-control" required>
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="">
                    <strong>Paid At</strong>
                </label>
                <input type="hidden" name="paid_at" value="{{$payment->paid_at}}" class="form-control" placeholder="Masukkan subtotal">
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