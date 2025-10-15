<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubKategori;

class SubKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subkategori = SubKategori::get();
        return view('subkategori.index', compact('subkategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subkategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        SubKategori::create([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi
        ]);
        return redirect()->route('subkategori.index');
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
        $subkategori = SubKategori::find ($id);
        return view('subkategori.index', compact('subkategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subkategori = SubKategori::find ($id);
        $subkategori = $subkategori->update([
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi
        ]);
        return redirect()->route('subkategori.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
