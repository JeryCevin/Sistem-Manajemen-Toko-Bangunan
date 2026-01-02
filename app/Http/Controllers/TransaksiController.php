<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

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
        $barangData = explode('|', $request->input('barang'));
        $barang_id = $barangData[0];
        $supplier_id = $barangData[1];
        // Hitung total
        $subtotal = $request->biaya;

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-' . strtoupper(uniqid()),
            'status_bayar' => $request->status_bayar,
            'metode' => $request->metode,
            'total' => $request->biaya,
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'supplier_id' => $supplier_id,
        ]);
        if (in_array($request->jenis, ['Pembelian', 'Pemasukan'])) {
            // Simpan detail transaksi
            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'barang_id' => $barang_id,
                'quantity' => $request->quantity,
                'harga_satuan' => $request->harga_satuan,
                'subtotal' => $subtotal,
            ]);

            // Update stock barang
            $barang = Barang::find($request->barang);
            $barang->Quantity += $request->quantity;
            $barang->save();
        }

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $Transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $Transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $Transaksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $Transaksi, string $id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        $jenis = $transaksi->jenis;
        $transaksi->delete();

        if ($jenis === 'Pembelian') {
            return redirect()->route('Pembelian')->with('success', 'Data pembelian berhasil dihapus.');
        } elseif ($jenis === 'Penjualan') {
            return redirect()->route('Penjualan')->with('success', 'Data penjualan berhasil dihapus.');
        } else {
            return redirect()->back()->with('info', 'Data berhasil dihapus.');
        }
    }
}
