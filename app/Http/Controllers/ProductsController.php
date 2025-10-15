<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Category;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Products::with(['category'])->get();
        return view('Products.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::get();
        return view("Products.create", compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Products::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stok' => $request->stock,
            'category_id' => $request->category_id
        ]);
        return redirect()->route('Products.index');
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
        $product = Products::find ($id);
        return view('Products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Products::find ($id);
        $product = $product->update([
            'name' => $request->has('name') ? $request->name : $product->name,
            'sku' => $request->has('sku') ? $request->sku : $product->sku,
            'price' => $request->has('price') ? $request->price : $product->price,
            'stok' => $request->has('stock') ? $request->stock : $product->stok,
            'category_id' => $request->has('category_id') ? $request->category_id : $product->category_id
        ]);
        return redirect()->route('Products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
