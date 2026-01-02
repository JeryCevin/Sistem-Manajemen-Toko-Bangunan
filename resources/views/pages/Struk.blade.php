@extends('layout.nav')

@section('content')
    <link rel="stylesheet" type="text/css" href="origalih/style.css" />
    <style>
        @media print {
            body * {
                visibility: hidden;
                background-color: #fff;
                color: #000;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                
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
                z-index: 9999;
                background: white;
            }

            /* Sembunyikan semua layout yang tidak perlu dicetak */
            .print-hidden,
            .btn-cetak,
            .sidebar,
            .top-bar,
            .navbar,
            nav,
            footer,
            .logoutBtn,
            .profile,
            .notifications,
            .mode-switch {
                display: none !important;
            }

            @page {
                margin: 1.5cm;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
                color: #000 !important;
            }
        }

        .text-end {
            text-align: right;
        }

        .text-end {
            text-align: right;
        }
    </style>

    <!-- Tombol Cetak -->
    <div class="card-footer text-end non-printable ">
        <button class="btn btn-dark btn-cetak" onclick="window.print()">🖨 Cetak</button>
    </div>

    <!-- Area Struk -->
    <div id="laporan-area" class="container my-4">
        <div class="text-center mb-3 d-print-block d-none">
            <h3 class="fw-bold mb-0">Valcel Frozen Food</h3>
            <small id="jamWIBCetak">Waktu Cetak: -</small>
            <hr class="my-2" style="border-top: 2px dashed #000;">
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header text-center bg-light rounded-top-4">
                <h4 class="mb-0">Struk Pembayaran</h4>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <p class="mb-1"><strong>No. Transaksi:</strong> {{ $transaksi->kode_transaksi }}</p>
                    <p class="mb-0"><strong>Tanggal:</strong> {{ $transaksi->created_at->format('Y-m-d') }}</p>

                    <div class="d-print-none text-muted small">Jam real-time: <span id="jamWIBLive">--:--:--</span> WIB
                    </div>
                </div>

                <table class="table table-bordered table-striped">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detail as $item)
                            <tr>
                                <td>{{ $item->barang->Nama_Barang }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td>Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <h5 class="text-end mt-4"><strong>Total: Rp{{ number_format($transaksi->total, 0, ',', '.') }}</strong></h5>
            </div>
        </div>
    </div>

    <!-- Real-Time Clock Script -->
    <script>
        // Setelah seluruh halaman selesai dimuat, langsung panggil print
        window.addEventListener('load', function() {
            window.print();
        });

        window.addEventListener('afterprint', function() {
            window.location.href = "{{ route('storage') }}";
        });

        function updateWaktu() {
            const now = new Date();
            const wib = new Date(now.toLocaleString("en-US", {
                timeZone: "Asia/Jakarta"
            }));

            const jam = String(wib.getHours()).padStart(2, '0');
            const menit = String(wib.getMinutes()).padStart(2, '0');
            const detik = String(wib.getSeconds()).padStart(2, '0');

            const waktuString = `${jam}:${menit}:${detik}`;
            document.getElementById('jamWIBLive').textContent = waktuString;
            document.getElementById('jamWIBCetak').textContent = `Waktu Cetak: ${waktuString} WIB`;
        }

        setInterval(updateWaktu, 1000);
        updateWaktu();
    </script>
@endsection
