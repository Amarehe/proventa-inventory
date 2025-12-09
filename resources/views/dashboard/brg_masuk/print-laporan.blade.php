<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Masuk</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .text-end {
            text-align: right;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
            width: 250px;
            float: right;
        }

        .signature-line {
            margin-top: 80px;
            border-top: 1px solid #000;
            width: 100%;
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                margin: 1.5cm;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <div class="no-print mb-3">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
            <button class="btn btn-secondary" onclick="window.close()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>

        <div class="header">
            <div class="company-name">SISTEM INVENTORY PT. PROVENTA PERSADA PROTEKSI</div>
            <div class="report-title">LAPORAN BARANG MASUK</div>
            <div>
                @if (isset($isBulanan) && $isBulanan)
                    <strong>Bulan:</strong> {{ $periodTitle }}<br>
                @else
                    <strong>Periode:</strong> {{ $startDate }} s/d {{ $endDate }}<br>
                @endif
                <strong>Barang:</strong> {{ $selectedBarang ? $selectedBarang->nm_barang : 'Semua Barang' }}
            </div>
        </div>

        @if ($barangmasuks->isEmpty())
            <div class="alert alert-info">
                Tidak ada data barang masuk pada periode yang dipilih.
            </div>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal Masuk</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Harga Beli (Satuan)</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangmasuks as $index => $brg)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $brg->kd_transaksi }}</td>
                            <td>{{ date('d-m-Y', strtotime($brg->tgl_masuk)) }}</td>
                            <td>{{ $brg->barang->nm_barang }}</td>
                            <td>{{ number_format($brg->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $brg->barang->satuan->nm_satuan }}</td>
                            <td>Rp {{ number_format($brg->harga, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($brg->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" class="text-end">Total:</td>
                        <td>{{ number_format($totalBarang, 0, ',', '.') }}</td>
                        <td></td>
                        <td></td>
                        <td>Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="signature">
                <div>{{ date('d F Y') }}</div>
                <div>Petugas,</div>
                <div class="signature-line"></div>
                {{-- <div>({{ auth()->user()->name }})</div> --}}
                <div>Teguh Sila</div>
              </div>
        @endif
    </div>

    <!-- Script untuk otomatis cetak saat halaman dimuat -->
    <script>
        window.onload = function() {
            // Uncomment baris berikut jika ingin otomatis cetak saat halaman dimuat
            // window.print();
        }
    </script>
</body>

</html>
