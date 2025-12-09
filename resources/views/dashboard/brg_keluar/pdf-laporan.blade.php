<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 6px;
            text-align: left;
            font-size: 12px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .table-ringkasan {
            width: 100%;
            border-collapse: collapse;
        }

        .table-ringkasan td{
            border: 1px solid #ddd;
        }

        .table-ringkasan .text-center{
            text-align: center
        }

        .detail-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .detail-table .text-center {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .text-end {
            text-align: center;
        }

        .signature {
            margin-top: 30px;
            text-align: right;
            width: 250px;
            float: right;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 100%;
        }

        /* Untuk format angka */
        .number {
            text-align: right;
        }

        .info {
            font-size: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-name">PT. PROVENTA PERSADA PROTEKSI</div>
        <div class="report-title">LAPORAN BARANG KELUAR</div>
        <div class="info">
            @if (isset($isBulanan) && $isBulanan)
                <strong>Bulan:</strong> {{ $periodTitle }}<br>
            @else
                <strong>Periode:</strong> {{ $startDate }} s/d {{ $endDate }}<br>
            @endif <strong>Customer:</strong>
            {{ $selectedCustomer ? $selectedCustomer->nama : 'Semua Customer' }}<br> <strong>Barang:</strong>
            {{ $selectedBarang ? $selectedBarang->nm_barang : 'Semua Barang' }}
        </div>
    </div>

    <!-- Ringkasan Barang -->
    <div class="mb-4">
        <h5>Ringkasan Barang Keluar:</h5>
        <div class="row">
            <div class="col-md-12">
                <div class="card border-info">
                    <div class="card-body">
                        @if (!empty($summaryBarang))
                            <table class="table table-sm table-striped table-ringkasan">
                                <thead class="table-info">
                                    <tr class="text-center">
                                        <th style="text-align:center">Nama Barang</th>

                                        @if (isset($isBulanan) && $isBulanan)
                                            <th style="text-align:center">Barang Keluar Bulan
                                                <strong>({{ $periodTitle }})</strong>
                                            </th>
                                        @else
                                            <th style="text-align:center">Barang Keluar Periode
                                                <strong>({{ $startDate }}
                                                    s/d {{ $endDate }})</strong>
                                            </th>
                                        @endif
                                        <th style="text-align:center">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Initialize total variables
                                        $totalStokAwal = 0;
                                        $totalJumlahMasuk = 0;
                                        $totalJumlahKeluar = 0;
                                        $totalStok = 0;

                                        // Group data by category
                                        $groupedData = [];
                                        foreach ($summaryBarang as $item) {
                                            // Check if the selected item matches or if no item is selected
                                            if (is_null($selectedBarangId) || $selectedBarangId == $item['barang_id']) {
                                                $kategori = $item['kategori'];

                                                // Initialize category array if not set
                                                if (!isset($groupedData[$kategori])) {
                                                    $groupedData[$kategori] = [];
                                                }

                                                // Add item to the corresponding category
                                                $groupedData[$kategori][] = $item;
                                            }
                                        }
                                    @endphp

                                    @foreach ($groupedData as $kategori => $items)
                                        <!-- Category Header Row -->
                                        <tr style="background-color: rgb(11, 153, 219); font-weight:bold">
                                            <td colspan="4" class="fw-bold">
                                                {{ $kategori }}
                                            </td>
                                        </tr>

                                        @foreach ($items as $item)
                                            <tr>
                                                <td>{{ $item['nama'] }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-danger">
                                                        {{ number_format($item['jumlah_keluar'], 0, ',', '.') }}
                                                    </span>
                                                </td>
                                                <td class="text-center">{{ $item['satuan'] }}</td>
                                            </tr>

                                            @php
                                                // Accumulate totals for the footer
                                                $totalStokAwal += $item['stok_awal'];
                                                $totalJumlahMasuk += $item['jumlah_masuk'];
                                                $totalJumlahKeluar += $item['jumlah_keluar'];
                                                $totalStok += $item['total_stok'];
                                            @endphp
                                        @endforeach
                                    @endforeach
                                </tbody>

                                <tfoot class="table-light">
                                    <tr>
                                        <th style="text-align: center; font-size:10pt">TOTAL</th>
                                        <th style="text-align:center; font-size:10pt" class="text-center">
                                            {{ number_format($totalJumlahKeluar, 0, ',', '.') }}
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        @else
                            <p>Tidak ada data untuk ditampilkan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($barangkeluars->isEmpty())
        <div style="text-align: center; padding: 20px; border: 1px solid #ccc; background-color: #f8f9fa;">
            Tidak ada data barang keluar pada periode yang dipilih.
        </div>
    @else
        <table class="detail-table">
            <thead>
                <tr class="text-center">
                    <th style="width: 4%">No</th>
                    <th style="width: 10%">No. PO</th>
                    <th style="width: 10%">No. DO</th>
                    <th style="width: 10%">Tanggal Keluar</th>
                    <th style="width: 12%">Customer</th>
                    <th style="width: 20%">Nama Barang</th>
                    <th style="width: 8%">Jumlah</th>
                    <th style="width: 6%">Satuan</th>
                    @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                        <th style="width: 10%">Harga Beli (Rata-Rata)</th>
                        <th style="width: 10%">Total</th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-center">
                {{-- Loop utama untuk setiap transaksi barang keluar --}}
                @foreach ($barangkeluars as $brg)
                    {{-- Loop untuk setiap detail barang dalam satu transaksi --}}
                    @foreach ($brg->details as $detail)
                        {{-- Tambahkan garis bawah tebal di baris terakhir setiap grup untuk pemisah visual --}}
                        <tr class="@if ($loop->last) border-b-2 border-gray-300 @endif">

                            {{-- DIUBAH: Logika terpusat. Cek HANYA SEKALI jika ini baris pertama dari grup --}}
                            @if ($loop->first)
                                {{-- Semua kolom master ditampilkan di sini --}}
                                <td class="align-top text-center">{{ $loop->parent->iteration }}</td>
                                <td class="align-top text-center">{{ $brg->no_po }}</td>
                                <td class="align-top text-center">{{ $brg->no_do }}</td>
                                <td class="align-top text-center">
                                    {{ \Carbon\Carbon::parse($brg->tgl_keluar)->format('d-m-Y') }}
                                </td>
                                {{-- DIUBAH: Menggunakan nullsafe operator untuk mencegah error jika customer tidak ada --}}
                                <td class="align-top">{{ $brg->customer?->nama ?? 'N/A' }}</td>
                            @else
                                {{-- Jika bukan baris pertama, render 5 sel kosong untuk menjaga alignment kolom --}}
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            @endif

                            <td class="text-start">
                                {{-- DIUBAH: Menggunakan nullsafe operator untuk data barang dan satuan --}}
                                {{ $detail->barang?->nm_barang ?? 'N/A' }}
                            </td>
                            <td class="text-center">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->barang?->satuan?->nm_satuan ?? 'N/A' }}</td>

                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($detail->total, 0, ',', '.') }}</td>
                            @endif
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="6" style="font-size: 10pt" class="text-end">TOTAL</td>
                    <td style="text-align: center; font-size: 10pt" class="number">
                        {{ number_format($totalBarang, 0, ',', '.') }}</td>
                    <td></td>
                    @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                        <td></td>
                        <td style="font-size: 10pt;" class="number" width="13%">Rp
                            {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    @endif
                </tr>

            </tfoot>
        </table>

    @endif


</body>

</html>
