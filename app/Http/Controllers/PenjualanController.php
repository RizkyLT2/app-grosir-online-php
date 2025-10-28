<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::get();
        return view('Penjualan.index', compact('Penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("Penjualan.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Penjualan::create([
            'name' => $request->nama
        ]);
        return redirect()->route('Penjualan.index');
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
        $penjualan = Penjualan::find ($id);
        return view('Penjualan.edit', compact('Penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penjualan = Penjualan::find ($id);
        $penjualan = $penjualan->update([
            'name' => $request->has('nama') ? $request->nama : $penjualan->name
        ]);
        return redirect()->route('Penjualan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
