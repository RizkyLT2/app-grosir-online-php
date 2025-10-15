<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = Customers::get();
        return view('customers.index', compact('customer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("customers.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Customers::create([
            'name' => $request->name,
            'phone' => $request->phone
        ]);
        return redirect()->route('Customers.index');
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
        $Customer = Customers::find ($id);
        return view('Customers.edit', compact('Customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $Customer = Customers::find ($id);
        $Customer = $Customer->update([
            'name' => $request->has('name') ? $request->name : $Customer->name,
            'phone' => $request->has('phone') ? $request->phone : $Customer->phone
        ]);
        return redirect()->route('Customers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
