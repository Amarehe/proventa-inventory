{{-- File: resources/views/dashboard/brg_keluar/delivery-order-pdf.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Delivery Order - {{ $brgKeluar->no_do }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .header-left {
            display: table-cell;
            width: 30%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 70%;
            text-align: right;
            vertical-align: top;
        }

        .logo {
            max-width: 150px;
            height: auto;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .company-info {
            font-size: 11px;
            line-height: 1.4;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 3px 5px;
            border: none;
        }

        .customer-box {
            border: 1px solid #000;
            padding: 15px;
            margin-bottom: 20px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .items-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .items-table .text-center {
            text-align: center;
        }

        .signature-section {
            display: table;
            width: 100%;
            margin-top: 30px;
            table-layout: fixed;
        }

        .signature-box {
            display: table-cell;
            width: 33.33%;
            border: 1px solid #000;
            padding: 15px;
            vertical-align: top;
            box-sizing: border-box;
        }

        .signature-box:not(:last-child) {
            border-right: none;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
            font-size: 11px;
        }

        .signature-content {
            font-size: 10px;
        }

        .signature-line {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
        }

        .notes-box {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 20px;
            font-size: 10px;
        }

        .logo-placeholder {
            width: 150px;
            height: 80px;
            border: 1px solid #ccc;
            text-align: center;
            line-height: 80px;
            color: #ccc;
            font-size: 10px;
        }

        .signature-table {
            width: 100%;
            border: none;
            border-collapse: collapse;
        }

        .signature-table td {
            border: none;
            padding: 2px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    @php
        $logoPath = public_path('assets/img/kaiadmin/proventa.png');
        $logoBase64 = '';

        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
        }
    @endphp

    <!-- Header dengan Logo -->
    <div class="header">
        <div class="header-left">
            @if ($logoBase64)
                <img src="{{ $logoBase64 }}" alt="Logo Proventa" class="logo">
            @else
                <div class="logo-placeholder">
                    LOGO PROVENTA
                </div>
            @endif
        </div>
        <div class="header-right">
            <div class="title">DELIVERY ORDER</div>
            <div class="company-info">
                <strong>PT. PROVENTA PERSADA PROTEKSI</strong><br>
                Pergudangan Surya Grand Cisoka E21<br>
                Jl. Raya Cisoka, Kp Cibugel Tugu, Kel. Cibugel, Kec. Cisoka<br>
                Kabupaten Tangerang, Banten 15730 - INDONESIA<br>
                sales@proventapersada.com
            </div>
        </div>
    </div>

    <!-- Informasi DO -->
    <div class="info-section">
        <table class="info-table">
            <tr>
                <td width="100"><strong>No. DO</strong></td>
                <td width="200">: {{ $brgKeluar->no_do }}</td>
                <td width="100"></td>
                <td></td>
            </tr>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td>: {{ date('d/m/Y', strtotime($brgKeluar->tgl_keluar)) }}</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><strong>No. PO</strong></td>
                <td>: {{ $brgKeluar->no_po ?? '-' }}</td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

    <!-- Informasi Customer -->
    <div class="info-section">
        <h4 style="margin-bottom: 10px;"><strong>KEPADA:</strong></h4>
        <div class="customer-box">
            <table class="info-table">
                <tr>
                    <td width="120"><strong>Nama Customer</strong></td>
                    <td>: {{ $brgKeluar->customer->nama }}</td>
                </tr>
                <tr>
                    <td><strong>Alamat</strong></td>
                    <td>: {{ $brgKeluar->customer->alamat ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>No. Telepon</strong></td>
                    <td>: {{ $brgKeluar->customer->no_telepon ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Contact Person</strong></td>
                    <td>: {{ $brgKeluar->customer->contact_person ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Tabel Barang -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="15%">Jumlah</th>
                <th width="15%">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($brgKeluar->details as $key => $detail)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $detail->barang->nm_barang }}</td>
                    <td class="text-center">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->barang->satuan->nm_satuan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-title">PENERIMA BARANG</div>
            <div class="signature-content">
                <table class="signature-table">
                    <tr>
                        <td width="50">Nama</td>
                        <td>: ...........................</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>: ...........................</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: ...........................</td>
                    </tr>
                </table>
                <div class="signature-line">
                    Tanda Tangan<br><br><br><br>
                    (............................)
                </div>
            </div>
        </div>
        <div class="signature-box">
            <div class="signature-title">YANG MENYERAHKAN</div>
            <div class="signature-content">
                <table class="signature-table">
                    <tr>
                        <td width="50">Nama</td>
                        <td>: ...........................</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>: Driver/Kurir</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: {{ date('d/m/Y') }}</td>
                    </tr>
                </table>
                <div class="signature-line">
                    Tanda Tangan<br><br><br><br>
                    (............................)
                </div>
            </div>
        </div>
        <div class="signature-box">
            <div class="signature-title">PENGIRIM</div>
            <div class="signature-content">
                <table class="signature-table">
                    <tr>
                        <td width="50">Nama</td>
                        <td>: {{ $brgKeluar->author->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Divisi</td>
                        <td>: Warehouse</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: {{ date('d/m/Y') }}</td>
                    </tr>
                </table>
                <div class="signature-line">
                    Tanda Tangan<br><br><br><br>
                    {{ $brgKeluar->author->name ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Catatan -->
    <div class="notes-box">
        <strong>Catatan:</strong><br>
        1. Barang yang sudah diterima tidak dapat dikembalikan kecuali ada kesepakatan khusus<br>
        2. Mohon periksa kondisi barang saat penerimaan<br>
        3. Dokumen ini adalah bukti sah pengiriman barang
    </div>
</body>

</html>
