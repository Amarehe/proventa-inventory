<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Detail Barang Keluar - {{ $brgKeluar->kd_transaksi }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: white;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        .company-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px double #000;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .company-address {
            font-size: 11px;
            margin-bottom: 0;
        }

        .document-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 25px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .info-table .label {
            font-weight: bold;
            width: 150px;
        }

        .info-table .separator {
            width: 20px;
            text-align: center;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #000;
            padding: 8px 5px;
            text-align: left;
            vertical-align: middle;
        }

        .detail-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .detail-table .text-center {
            text-align: center;
        }

        .detail-table .text-right {
            text-align: right;
        }

        .total-row {
            background-color: #f8f8f8;
            font-weight: bold;
        }

        .signature-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }

        .signature-table {
            width: 100%;
        }

        .signature-table td {
            text-align: center;
            vertical-align: top;
            padding: 10px;
            width: 33.33%;
        }

        .signature-box {
            border: none;
            height: 80px;
            margin-bottom: 10px;
        }

        .signature-name {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-weight: bold;
        }

        .signature-title {
            font-size: 10px;
            color: #666;
        }

        .print-info {
            margin-top: 20px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
            }

            .no-print {
                display: none !important;
            }

            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Company Header -->
        <div class="company-header">
            <div class="company-name">PT. PROVENTA PESADA PROTEKSI</div>
            <div class="company-address">
                Pergudangan Surya Grand Cisoka E21<br>
                Jl. Raya Cisoka, Kp Cibugel Tugu, Kel. Cibugel, Kec. Cisoka<br>
                Kabupaten Tanegrang, banten 15730 - INDONESIA <br>
                {{ $printData['company_email'] }}
            </div>
        </div>

        <!-- Document Title -->
        <div class="document-title">
            Laporan Detail Barang Keluar
        </div>

        <!-- Transaction Information -->
        <div class="info-section">
            <div class="row">
                <div class="col-6">
                    <table class="info-table">
                        <tr>
                            <td class="label">No. PO</td>
                            <td class="separator">:</td>
                            <td><strong>{{ $brgKeluar->no_po }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">No. DO</td>
                            <td class="separator">:</td>
                            <td><strong>{{ $brgKeluar->no_do }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Tanggal Keluar</td>
                            <td class="separator">:</td>
                            <td>{{ date('d/m/Y', strtotime($brgKeluar->tgl_keluar)) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Customer</td>
                            <td class="separator">:</td>
                            <td>{{ ($brgKeluar->customer->nama) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Keterangan</td>
                            <td class="separator">:</td>
                            <td>{{ $brgKeluar->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-6">
                    <table class="info-table">
                        <tr>
                            <td class="label">Penginput</td>
                            <td class="separator">:</td>
                            <td>{{ $brgKeluar->author->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Dibuat</td>
                            <td class="separator">:</td>
                            <td>{{ date('d/m/Y H:i', strtotime($brgKeluar->created_at)) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Terakhir Diubah</td>
                            <td class="separator">:</td>
                            <td>{{ $brgKeluar->updated_at ? date('d/m/Y H:i', strtotime($brgKeluar->updated_at)) : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detail Items Table -->
        <table class="detail-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="28%">Nama Barang</th>
                    <th width="10%">Satuan</th>
                    <th width="10%">Jumlah</th>
                    <th width="15%">Harga</th>
                    <th width="20%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
              @php
                    $rowNumber = 1; // Initialize a counter
                @endphp
                @foreach ($brgKeluar->details as $key => $detail)
                    <tr>
                        <td class="text-center">{{ $rowNumber++ }}</td>
                        <td>{{ $detail->barang->nm_barang }}</td>
                        <td class="text-center">{{ $detail->barang->satuan->nm_satuan }}</td>
                        <td class="text-center">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($detail->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-center">TOTAL</td>
                    <td class="text-center">{{ number_format($totalQuantity, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($brgKeluar->details->sum('total'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <style>
            .total-row {
                font-weight: bold;
                /* Make the text bold */
                background-color: #f9f9f9;
                /* Light background color for distinction */
            }

            .text-center {
                text-align: center;
                /* Align text to the center */
            }
        </style>

        {{-- <!-- Signature Section -->
        <div class="signature-section">
            <table class="signature-table">
                <tr>
                    <td>
                        <div class="signature-box"></div>
                        <div class="signature-name">Mengetahui</div>
                        <div class="signature-title">Manager Gudang</div>
                    </td>
                    <td>
                        <div class="signature-box"></div>
                        <div class="signature-name">Menyetujui</div>
                        <div class="signature-title">Kepala Gudang</div>
                    </td>
                    <td>
                        <div class="signature-box"></div>
                        <div class="signature-name">{{ $brgKeluar->author->name ?? 'Penginput' }}</div>
                        <div class="signature-title">Admin Gudang</div>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Print Information -->
        <div class="print-info">
            Dicetak pada: {{ $printData['printed_at'] }} oleh {{ $printData['printed_by'] }}
        </div> --}}
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        }

        // Close window after printing
        window.onafterprint = function() {
            window.close();
        }
    </script>
</body>

</html>
