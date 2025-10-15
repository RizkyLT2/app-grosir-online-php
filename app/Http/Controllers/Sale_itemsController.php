<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale_items;
use App\Models\Sales;
use App\Models\Products;

class Sale_itemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $SaleItems = Sale_items::with(['Sales', 'product'])->get();
        return view('Sale_items.index', compact('SaleItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sales = Sales::get();
        $product = Products::get();
        return view("Sale_items.create", compact('sales', 'product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Sale_items::create([
            'sales_id' => $request->sales_id,
            'product_id' => $request->product_id,
            'qty' => $request->qty,
            'unit_price' => $request->unit_price,
            'subtotal' => $request->subtotal
        ]);
        return redirect()->route('Sale_items.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $SaleItems = Sale_items::with(['sales', 'Product'])->findOrFail($id);
        $sales = Sales::all();
        $product = Products::all();
        $SaleItems = Sale_items::find ($id);
        return view('Sale_items.edit', compact('SaleItems', 'sales', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $SaleItems = Sale_items::find ($id);
        $SaleItems = $SaleItems->update([
            'sales_id' => $request->has('sales_id') ? $request->sales_id : $SaleItems->sales_id,
            'product_id' => $request->has('product_id') ? $request->product_id : $SaleItems->product_id,
            'qty' => $request->has('qty') ? $request->qty : $SaleItems->qty,
            'unit_price' => $request->has('unit_price') ? $request->unit_price : $SaleItems->unit_price,
            'subtotal' => $request->has('subtotal') ? $request->subtotal : $SaleItems->subtotal
        ]);
        return redirect()->route('Sale_items.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
