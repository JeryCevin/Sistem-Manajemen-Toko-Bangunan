<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Storage::all();  
        $query = DB::table('barang')
        ->join('satuan', 'barang.satuan', '=', 'satuan.ID') // ← Tambahkan join ke satuan di sini
        ->select(
            'barang.*',
            'satuan.nama as nama_satuan' // ← Ambil nama satuan juga
        )
        ->get();

        return view('Pages.Pengguna',compact('data','query'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengguna $pengguna)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengguna $pengguna)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengguna $pengguna)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengguna $pengguna)
    {
        //
    }
}
