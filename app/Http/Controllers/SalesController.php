<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sales;
use App\Models\Customers;
use App\Models\User;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sales::with(['customer', 'user'])->get();
        return view('Sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customer = Customers::get();
        $user = User::get();
        return view("Sales.create", compact('customer', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Sales::create([
            'invoice' => $request->invoice,
            'user_id' => $request->user_id,
            'customer_id' => $request->customer_id,
            'total' => $request->total,
            'status' => $request->status
        ]);
        return redirect()->route('Sales.index');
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
        $sales = Sales::with(['user', 'customer'])->findOrFail($id);
        $user = User::all();
        $customer = Customers::all();
        $sales = Sales::find ($id);
        return view('Sales.edit', compact('sales', 'user', 'customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sales = Sales::find ($id);
        $sales = $sales->update([
            'invoice' => $request->has('invoice') ? $request->invoice : $sales->invoice,
            'user_id' => $request->has('user_id') ? $request->user_id : $sales->user_id,
            'customer_id' => $request->has('customer_id') ? $request->customer_id : $sales->customer_id,
            'total' => $request->has('total') ? $request->total : $sales->total,
            'status' => $request->has('status') ? $request->status : $sales->status
        ]);
        return redirect()->route('Sales.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
