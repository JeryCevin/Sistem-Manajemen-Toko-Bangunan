@extends('layout.nav')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <div class="container mt-4">
        <div class="text-end mb-3">
            <button onclick="window.print()" class="btn btn-light btn-sm btn-cetak">
                <i class="fa fa-print"></i> Cetak Laporan
            </button>
        </div>

        <div id="laporan-area" class="bg-white text-dark p-4 rounded shadow">
            <h5 class="text-center fw-bold">PT. Jurnal Karya</h5>
            <h6 class="text-center">Laporan Penjualan Sederhana</h6>
            <p class="text-center">Periode Bulan: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered text-dark">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            {{-- <th>Nama Vendor</th> --}}
                            <th>Total Penjualan</th>
                            <th>Pembayaran</th>
                            <th>Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan as $index => $row)
                            @php
                                $pembayaran = strtolower($row->status_bayar) === 'lunas' ? $row->total : 0;
                                $saldo = $row->total - $pembayaran;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->kode_transaksi }}</td>
                                <td>Rp{{ number_format($row->total, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($row->status_bayar) }}</td>
                                <td>Rp{{ number_format($saldo, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-bold table-light">
                            <td colspan="2" class="text-end">Total</td>
                            <td>Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                            <td></td>
                            <td>Rp{{ number_format($totalSaldo, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #laporan-area,
            #laporan-area * {
                visibility: visible;
            }

            #laporan-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .btn-cetak,
            nav,
            footer,
            .sidebar,
            .navbar {
                display: none !important;
            }

            @page {
                margin: 1.5cm;
            }
        }

        .text-end {
            text-align: right;
        }
    </style>
@endsection
