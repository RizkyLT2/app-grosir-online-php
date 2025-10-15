<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Sales;

class PaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payment = Payments::with(['Sales'])->get();
        return view('Payments.index', compact('payment'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sales = Sales::get();
        return view("Payments.create", compact('sales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Payments::create([
            'sales_id' => $request->sales_id,
            'amount' => $request->amount,
            'method' => $request->method,
            'paid_at' => $request->paid_at
        ]);
        return redirect()->route('Payments.index');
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
         $payment = Payments::with(['sales'])->findOrFail($id);
         $sales = Sales::all();
         $payment = Payments::find ($id);
        return view('Payments.edit', compact('payment', 'sales'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payment = Payments::find ($id);
        $payment = $payment->update([
            'sales_id' => $request->has('sales_id') ? $request->sales_id : $payment->sales_id,
            'amount' => $request->has('amount') ? $request->amount : $payment->amount,
            'method' => $request->has('method') ? $request->method : $payment->method,
            'paid_at' => $request->has('paid_at') ? $request->paid_at : $payment->paid_at
        ]);
        return redirect()->route('Payments.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
