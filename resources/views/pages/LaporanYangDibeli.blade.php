@extends('layout.nav')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold wow">Laporan Stok Gudang - Barang yang Akan Dibeli</h4>
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fa fa-print"></i> Cetak
            </button>
        </div>
        <form method="get" class="row gy-2 gx-3 align-items-end">
            <!-- Start Date -->
            <div class="col-md-4">
                <label for="start_date" class="form-label wow">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control"
                    value="{{ request('start_date') }}">
            </div>

            <!-- End Date -->
            <div class="col-md-4">
                <label for="end_date" class="form-label wow">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <!-- Aksi + Checkbox “Tampilkan Semua” -->
            <div class="col-md-4 d-flex gap-2 flex-wrap align-items-center">
                {{--  --}}

                <a href="{{ route('LaporanYangDibeli') }}"
                    class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center"
                    style="width: 38px; height: 38px;">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
                <!-- Tombol Cari -->
                <button type="submit" class="btn btn-dark btn-sm d-flex align-items-center flex-fill">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                <button type="button" class="btn btn-dark btn-sm d-flex align-items-center flex-fill"
                    data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus me-1"></i> Tambah
                </button>


            </div>
        </form>
        <br>
        <div id="laporan-area" class="bg-white p-4 shadow-sm rounded">
            <div class="text-center mb-4">
                <h5 class="fw-bold">PT Maju Jaya - Laporan Stok Gudang</h5>
                <h6 class="mb-0">Agustus 2023</h6>
                <p class="small mb-0">Alamat: Jalan Raya Berkah No.123, Jakarta<br>
                    Telepon: (021) 123-4567 | Email: info@maju-jaya.com | Web: www.maju-jaya.com</p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Kode Produk</th>
                            <th>Jumlah Awal Bulan</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Jumlah Akhir Bulan</th>
                            <th>Harga Satuan (Rp)</th>
                            <th>Nilai Stok Akhir (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Dummy Data --}}
                        <tr>
                            <td>1</td>
                            <td>TV LED 42”</td>
                            <td>TV-001</td>
                            <td>150</td>
                            <td>50</td>
                            <td>30</td>
                            <td>170</td>
                            <td>Rp2.500.000</td>
                            <td>Rp425.000.000</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Laptop Acer</td>
                            <td>LAP-002</td>
                            <td>200</td>
                            <td>60</td>
                            <td>40</td>
                            <td>220</td>
                            <td>Rp5.000.000</td>
                            <td>Rp1.100.000.000</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Smartphone Samsung</td>
                            <td>PHO-003</td>
                            <td>100</td>
                            <td>60</td>
                            <td>50</td>
                            <td>110</td>
                            <td>Rp2.000.000</td>
                            <td>Rp220.000.000</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Kulkas LG</td>
                            <td>REF-004</td>
                            <td>80</td>
                            <td>50</td>
                            <td>20</td>
                            <td>110</td>
                            <td>Rp3.000.000</td>
                            <td>Rp330.000.000</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Mesin Cuci Panasonic</td>
                            <td>MES-005</td>
                            <td>70</td>
                            <td>40</td>
                            <td>30</td>
                            <td>80</td>
                            <td>Rp2.200.000</td>
                            <td>Rp176.000.000</td>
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

            .btn,
            nav,
            .sidebar,
            footer {
                display: none !important;
            }

            @page {
                margin: 1.5cm;
            }
        }
    </style>
@endsection
