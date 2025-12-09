<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Laporan Stok Barang - {{ $periodTitle }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .table-container {
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #333;
            border-collapse: collapse;
        }

        table {
            width: 100%;
            margin-bottom: 10px;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
            padding: 8px;
            font-size: 12px;
        }

        td {
            padding: 6px;
            vertical-align: top;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .large-text {
            font-size: 14px;
            /* Atur ukuran font sesuai kebutuhan */
        }


        .text-right {
            text-align: right;
        }

        .total-row {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        /* Summary section horizontal layout */
        .summary-section {
            margin-top: 25px;
            padding: 15px 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            border: 2px solid #dee2e6;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: flex-start;
            /* align to left */
            flex-wrap: nowrap;
            /* <- penting supaya tidak turun */
            overflow-x: auto;
            /* Scroll horizontal jika penuh */
            gap: 12px;
        }

        .summary-item {
            background: white;
            padding: 12px 16px;
            border-radius: 6px;
            border-left: 6px solid #3498db;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            min-width: 180px;
            flex: 0 0 auto;
            /* tidak melebar dan tidak wrap */
            display: flex;
            flex-direction: column;
            align-items: center;
            white-space: nowrap;
        }

        .summary-label {
            font-weight: bold;
            color: #2c3e50;
            font-size: 12px;
            margin-bottom: 6px;
            text-align: center;
        }

        .summary-value {
            color: #e74c3c;
            font-weight: 700;
            font-size: 16px;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }

        .badge-info {
            background-color: #d4edda;
            color: #0084ff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-success {
            background-color: #d4edda;
            color: #05b423;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 8px;
            color: #6c757d;
            font-size: 14px;
            margin: 20px 0;
        }

        /* Print optimizations */
        @media print {
            body {
                padding: 10px;
                font-size: 10px;
            }

            .header {
                page-break-inside: avoid;
            }

            .table-container {
                page-break-inside: avoid;
            }

            .summary-section {
                page-break-inside: avoid;
            }
        }

        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .summary-section {
                flex-direction: column;
                align-items: center;
            }

            .summary-item {
                flex-basis: 90%;
                margin: 6px 0;
            }

            th,
            td {
                padding: 8px 4px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>PT. PROVENTA PERSADA PROTEKSI</h1>
        <h2>LAPORAN STOK BARANG</h2>
        <h3>Periode: {{ $periodTitle }}</h3>
        @if ($selectedBarang)
            <p>Barang: {{ $selectedBarang->nm_barang }}</p>
        @else
            <p>Semua Barang</p>
        @endif
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if ($selectedBarang)
        {{-- TAMPILKAN RIWAYAT TRANSAKSI SAJA JIKA ADA BARANG DIPILIH --}}
        @if (count($transaksiGabungan) > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-dark sticky-top">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="15%">Jenis</th>
                            <th class="text-end" width="15%">Jumlah</th>
                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <th class="text-end">Harga Average</th>
                                <th class="text-end">Total Nilai</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Tampilkan Stok Awal --}}
                        <tr class="table-info">
                            <td class="text-center">#</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($lastDateOfPrevMonth)->format('d/m/Y') }}
                            </td>
                            <td class="text-center">
                                <span style="font-weight: bold; color:#0084ff">STOK AWAL</span>
                            </td>
                            <td class="text-center fw-bold">
                                {{ number_format($selectedBarangStokAwal, 0, ',', '.') }}
                            </td>
                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <td class="text-center">
                                    Rp{{ number_format($hargaRataRataStokAwal, 0, ',', '.') }}
                                </td>
                                <td class="text-right fw-bold">
                                    Rp{{ number_format($selectedBarangStokAwal * $hargaRataRataStokAwal, 0, ',', '.') }}
                                </td>
                            @endif
                        </tr>

                        {{-- Tampilkan Transaksi Bulan yang Dipilih --}}
                        @foreach ($transaksiGabungan as $index => $trans)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($trans['tanggal'])->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <span style="font-weight: bold; color: {{ $trans['text_color'] }}">
                                        {{ $trans['jenis'] }}
                                    </span>
                                </td>
                                <td class="text-center" style="font-weight: bold; color:{{ $trans['text_color'] }}">
                                    {{ $trans['formatted_jumlah'] }}
                                </td>
                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                    <td class="text-center">
                                        Rp{{ number_format($trans['harga_satuan'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-right" style="font-weight: bold; color:{{ $trans['text_color'] }}">
                                        Rp{{ number_format($trans['total_nilai'], 0, ',', '.') }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <th colspan="3" class="">
                                <span class="badge bg-info">STOK AKHIR</span>
                            </th>
                            <th class="text-end">
                                {{ number_format($stokAkhir, 0, ',', '.') }}
                            </th>
                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <th class="text-end">Rp{{ number_format($hargaRataRataAkhir, 0, ',', '.') }}
                                </th>
                                <th class="text-right">Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                </th>
                            @endif
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="summary-section" role="region" aria-label="Ringkasan Laporan">
                <div class="summary-item">
                    <span class="summary-label">Total Stok Awal:</span>
                    <span class="summary-value"> {{ number_format($selectedBarangStokAwal, 0, ',', '.') }}
                        unit</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Total Barang Masuk:</span>
                    <span
                        class="summary-value">{{ number_format(
                            array_sum(
                                array_column(
                                    array_filter($transaksiGabungan, function ($trans) {
                                        return $trans['jenis'] === 'MASUK';
                                    }),
                                    'jumlah',
                                ),
                            ),
                            0,
                            ',',
                            '.',
                        ) }}
                        unit</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Total Barang Keluar:</span>
                    <span
                        class="summary-value">{{ number_format(
                            array_sum(
                                array_column(
                                    array_filter($transaksiGabungan, function ($trans) {
                                        return $trans['jenis'] === 'KELUAR';
                                    }),
                                    'jumlah',
                                ),
                            ),
                            0,
                            ',',
                            '.',
                        ) }}
                        unit</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Total Stok Akhir:</span>
                    <span
                        class="summary-value">{{ number_format(end($transaksiGabungan)['stok_sesudah'], 0, ',', '.') }}
                        unit</span>
                </div>
                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                    <div class="summary-item">
                        <span class="summary-label">Total Nilai Keseluruhan:</span>
                        <span class="summary-value">Rp
                            {{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        @else
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <h4>Tidak ada data transaksi</h4>
                <p class="mb-0">Tidak ada riwayat transaksi untuk {{ $selectedBarang->nm_barang }} pada
                    periode {{ $periodTitle }}</p>
            </div>
        @endif
    @else
        {{-- TAMPILKAN LAPORAN STOK UTAMA JIKA TIDAK ADA BARANG DIPILIH --}}
        @if (count($laporanData) > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th class="text-end">Stok Awal</th>
                            <th class="text-end">Barang Masuk</th>
                            <th class="text-end">Barang Keluar</th>
                            <th class="text-end">Stok Akhir</th>
                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <th class="text-end">Harga Beli (Rata-Rata)</th>
                                <th class="text-end">Total Nilai</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $groupedData = [];

                            foreach ($laporanData as $index => $data) {
                                // Ambil nama kategori dari relasi barang, sesuaikan jika beda
                                $kategori = $data['barang']->kategori->nm_kategori ?? 'Tanpa Kategori';
                                if (!isset($groupedData[$kategori])) {
                                    $groupedData[$kategori] = [];
                                }
                                $groupedData[$kategori][] = $data;
                            }
                        @endphp
                        @php $no = 1; @endphp

                        @foreach ($groupedData as $kategori => $items)
                            <!-- Baris Judul Kategori -->
                            <tr class="table-info">
                                <td
                                    colspan="{{ auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support' ? 10 : 8 }}">
                                    <strong>{{ $kategori }}</strong>
                                </td>
                            </tr>

                            @foreach ($items as $index => $data)
                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td class="text-center">{{ $lastDateOfMonth }}</td>
                                    <td>{{ $data['barang']->nm_barang }}</td>
                                    <td class="text-center">{{ $data['barang']->satuan->nm_satuan ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ number_format($data['stok_awal'], 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <span style="color: #05b423; font-weight:bold">
                                            +{{ number_format($data['barang_masuk'], 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span style="color: red; font-weight:bold">
                                            -{{ number_format($data['barang_keluar'], 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge {{ $data['stok_akhir'] <= 0 ? 'bg-danger' : ($data['stok_akhir'] <= 10 ? 'bg-warning' : 'bg-info') }}">
                                            {{ number_format($data['stok_akhir'], 0, ',', '.') }}
                                        </span>
                                    </td>
                                    @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                        <td class="text-right">
                                            Rp{{ number_format($data['harga_satuan'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-right">
                                            Rp{{ number_format($data['total_nilai'], 0, ',', '.') }}
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <th colspan="4" class="text-center">TOTAL</th>
                            <th class="text-end">{{ number_format($totalStokAwal, 0, ',', '.') }}</th>
                            <th class="text-end">{{ number_format($totalBarangMasuk, 0, ',', '.') }}</th>
                            <th class="text-end">{{ number_format($totalBarangKeluar, 0, ',', '.') }}</th>
                            <th class="text-end">{{ number_format($totalStokAkhir, 0, ',', '.') }}</th>
                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                <th class="text-end">-</th>
                                <th class="text-right">Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                </th>
                            @endif
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div style="overflow-x:auto;">
                <div class="summary-section" role="region" aria-label="Ringkasan Laporan">
                    <div class="summary-item">
                        <span class="summary-label">Total Item Barang:</span>
                        <span class="summary-value">{{ count($laporanData) }} item</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Stok Awal:</span>
                        <span class="summary-value">{{ number_format($totalStokAwal, 0, ',', '.') }} unit</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Barang Masuk:</span>
                        <span class="summary-value">{{ number_format($totalBarangMasuk, 0, ',', '.') }} unit</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Barang Keluar:</span>
                        <span class="summary-value">{{ number_format($totalBarangKeluar, 0, ',', '.') }} unit</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Stok Akhir:</span>
                        <span class="summary-value">{{ number_format($totalStokAkhir, 0, ',', '.') }} unit</span>
                    </div>
                    @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                        <div class="summary-item">
                            <span class="summary-label">Total Nilai Keseluruhan:</span>
                            <span class="summary-value">Rp
                                {{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @else
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle fs-1"></i>
                    <h4>Tidak ada data</h4>
                    <p class="mb-0">Tidak ada data stok untuk periode {{ $periodTitle }}</p>
                </div>
        @endif
    @endif






</body>

</html>
