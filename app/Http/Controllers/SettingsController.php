<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Satuan;
use Illuminate\Support\Facades\DB;


class SettingsController extends Controller
{
   
    public function showSettings()
    {
        // Ambil semua data dari tabel users, barang, dan satuan
        $users = User::all();
        $barangs = Barang::all();
        $satuans = Satuan::all();
        $suppliers = Supplier::all();
        
 


        $query = DB::table('barang')
        ->leftJoin('satuan', 'barang.satuan', '=', 'satuan.ID')
        ->leftJoin('supplier', 'barang.supplier', '=', 'supplier.id')
        ->select(
            'barang.*',
            'satuan.nama      as nama_satuan',
            'supplier.nama_supplier as nama_supplier'
        )
        ->get();
    
    
        


        // Kirim data ke view 'Pages.settings'
        return view('Pages.settings', compact('users', 'barangs','satuans','query','suppliers'));
    }
}
