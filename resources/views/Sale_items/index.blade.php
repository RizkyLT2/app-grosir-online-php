@extends('layouts.app')

@section('head-code')

@endsection
<link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@section('content')

<!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="row align-items-center justify-content-between">
                    <div class="col-md-6">
                        <h6 class="m-0 font-weight-bold text-primary">List Data Sales Items</h6>
                    </div>
                    <div class="col-md-6 d-flex justify-content-end">
                        <a href="{{ route('Sale_items.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i>
                            Tambah Data Sales Items
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Sub Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nama</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Sub Total</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($SaleItems as $SaleItems)
                            <tr>
                                <td>{{$SaleItems->sales->invoice}}</td>
                                <td>{{$SaleItems->product->name}}</td>
                                <td>{{$SaleItems->qty}}</td>
                                <td>{{$SaleItems->unit_price}}</td>
                                <td>{{$SaleItems->subtotal}}</td>
                                <td class="text-center">
                                    <a href="{{ route('Sale_items.edit', $SaleItems->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-pencil-alt text-white"></i>
                                    </a>
                                    <a href="{{ route('Sale_items.edit', 1) }}" class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash text-white"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid --

@endsection

@section('footer-code')
<!-- Page level plugins -->
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<!-- Page level custom scripts -->
<script src="{{ asset('js/demo/datatables-demo.js') }}"></script>
@endsection