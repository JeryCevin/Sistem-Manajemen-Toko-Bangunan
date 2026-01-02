<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\Transaksi; // Tambahan ini
use App\Models\utangpiutang;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // ambil data summary existing
    $data = Dashboard::getSummaryData();
    $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('total');
    $totalPemasukan  = Transaksi::where('jenis', 'pemasukan')->sum('total');
    $jumlahPiutang   = utangpiutang::where('jenis', 'Piutang')->count();
    $keuntungan      = $totalPemasukan - $totalPengeluaran;

    // siapkan interval bulan (misal 12 bulan terakhir)
    $months     = []; 
    $labels     = [];
    $pemasukan  = [];
    $pengeluaran= [];
    for ($i = 11; $i >= 0; $i--) {
        $dt = Carbon::now()->subMonths($i);
        $bulanLabel = $dt->format('M Y');          // e.g. "Mei 2025"
        $labels[]   = $bulanLabel;

        // hitung total pemasukan & pengeluaran utk bulan ini
        $pemasukan[]   = Transaksi::where('jenis', 'pemasukan')
                            ->whereYear('created_at', $dt->year)
                            ->whereMonth('created_at', $dt->month)
                            ->sum('total');
        $pengeluaran[]= Transaksi::where('jenis', 'pengeluaran')
                            ->whereYear('created_at', $dt->year)
                            ->whereMonth('created_at', $dt->month)
                            ->sum('total');
    }
    // keuntungan per bulan = pemasukan - pengeluaran
    $keuntunganPerBln = array_map(
        fn($in, $out) => $in - $out,
        $pemasukan,
        $pengeluaran
    );

    return view('layout/dashboard', compact(
        'data','totalPengeluaran','totalPemasukan','keuntungan','jumlahPiutang',
        'labels','pemasukan','pengeluaran','keuntunganPerBln'
    ));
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
    public function show(dashboard $dashboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(dashboard $dashboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, dashboard $dashboard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(dashboard $dashboard)
    {
        //
    }
}
