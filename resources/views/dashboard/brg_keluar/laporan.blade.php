@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner"> @include('dashboard.layouts.header') </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card shadow">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div> <!-- Tombol kembali ke form laporan --> <a href="{{ route('barangkeluar.laporanForm') }}"
                                    class="btn btn-secondary"> <i class="fas fa-arrow-left"></i> Kembali </a>

                                <!-- Tombol baru untuk download PDF -->
                                <a href="{{ route('barangkeluar.downloadPDF', $filter) }}" class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h5>Informasi Laporan:</h5>
                                <p>
                                    @if (isset($isBulanan) && $isBulanan)
                                        <strong>Bulan:</strong> {{ $periodTitle }}<br>
                                    @else
                                        <strong>Periode:</strong> {{ $startDate }} s/d {{ $endDate }}<br>
                                    @endif
                                    <strong>Customer:</strong>
                                    {{ $selectedCustomer ? $selectedCustomer->nama : 'Semua Customer' }}<br>
                                    <strong>Barang:</strong>
                                    {{ $selectedBarang ? $selectedBarang->nama : 'Semua Barang' }}
                                </p>
                            </div>

                            @if ($barangkeluars->isEmpty())
                                <div class="alert alert-info">
                                    Tidak ada data barang keluar pada periode yang dipilih.
                                </div>
                            @else
                                <!-- Ringkasan Barang -->
                                <div class="mb-4">
                                    <h5>Ringkasan Barang Keluar:</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card border-info">
                                                <div class="card-body">
                                                    @if (!empty($summaryBarang))
                                                        <table class="table table-sm">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th>Nama Barang</th>
                                                                    {{-- <th class="text-center">Stok Akhir Bulan Sebelumnya</th> --}}
                                                                    @if (isset($isBulanan) && $isBulanan)
                                                                        <th class="text-center">Barang Keluar Bulan
                                                                            <strong>({{ $periodTitle }})</strong>
                                                                        </th>
                                                                    @else
                                                                        <th class="text-center">Barang Keluar Periode
                                                                            <strong>({{ $startDate }} s/d
                                                                                {{ $endDate }})</strong>
                                                                        </th>
                                                                    @endif
                                                                    
                                                                    <th class="text-center">Satuan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $totalStokAwal = 0;
                                                                    $totalJumlahMasuk = 0;
                                                                    $totalJumlahKeluar = 0;
                                                                    $totalStok = 0;

                                                                    // Group data by category
                                                                    $groupedData = [];
                                                                    foreach ($summaryBarang as $item) {
                                                                        if (
                                                                            is_null($selectedBarangId) ||
                                                                            $selectedBarangId == $item['barang_id']
                                                                        ) {
                                                                            $kategori = $item['kategori'];
                                                                            if (!isset($groupedData[$kategori])) {
                                                                                $groupedData[$kategori] = [];
                                                                            }
                                                                            $groupedData[$kategori][] = $item;
                                                                        }
                                                                    }
                                                                @endphp

                                                                @foreach ($groupedData as $kategori => $items)
                                                                    <!-- Category Header Row -->
                                                                    <tr class="table-info">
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
                                                                            <td class="text-center">{{ $item['satuan'] }}
                                                                            </td>
                                                                        </tr>

                                                                        @php
                                                                            // Accumulate totals for the footer
                                                                            $totalStokAwal += $item['stok_awal'];
                                                                            $totalJumlahMasuk += $item['jumlah_masuk'];
                                                                            $totalJumlahKeluar +=
                                                                                $item['jumlah_keluar'];
                                                                            $totalStok += $item['total_stok'];
                                                                        @endphp
                                                                    @endforeach
                                                                @endforeach
                                                            </tbody>

                                                            <tfoot class="table-dark">
                                                                <tr>
                                                                    <th>TOTAL</th>
                                                                    {{-- <th class="text-center">
                                                                        {{ number_format($totalStokAwal, 0, ',', '.') }}
                                                                    </th> --}}
                                                                    {{-- <th class="text-center">
                                                                        {{ number_format($totalJumlahMasuk, 0, ',', '.') }}
                                                                    </th> --}}
                                                                    <th class="text-center">
                                                                        {{ number_format($totalJumlahKeluar, 0, ',', '.') }}
                                                                    </th>
                                                                    {{-- <th class="text-center">
                                                                        {{ number_format($totalStok, 0, ',', '.') }}
                                                                    </th> --}}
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

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr class="text-center">
                                                <th>No</th>
                                                <th>No. PO</th>
                                                <th>No. DO</th>
                                                <th>Tanggal Keluar</th>
                                                <th>Customer</th>
                                                <th>Nama Barang</th>
                                                <th width="5%">Jumlah</th>
                                                <th width="5%">Satuan</th>
                                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                    <th>Harga Beli (Rata-Rata)</th>
                                                    <th>Total</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $rowNumber = 1; // Initialize a counter
                                            @endphp
                                            @foreach ($barangkeluars as $index => $brg)
                                                @php
                                                    $detailCount = $brg->details->count(); // Hitung jumlah detail untuk merge
                                                    $currentRowNumber = $rowNumber; // Simpan nomor baris untuk merge
                                                @endphp

                                                @foreach ($brg->details as $detailIndex => $detail)
                                                    <tr class="text-center">
                                                        <!-- Merge cell untuk nomor urut -->
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">{{ $currentRowNumber }}</td>
                                                        @endif

                                                        <!-- Merge cell untuk kode transaksi -->
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">{{ $brg->no_po }}
                                                            </td>
                                                        @endif

                                                        {{-- Merge cell untuk no DO --}}
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">{{ $brg->no_do }}</td>
                                                        @endif

                                                        {{-- Merge Cell untk Tanggal Keluar --}}
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">
                                                                {{ date('d-m-Y', strtotime($brg->tgl_keluar)) }}</td>
                                                        @endif

                                                        {{-- Merge Cell untk Customer --}}
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">{{ $brg->customer->nama }}
                                                            </td>
                                                        @endif

                                                        <!-- Data detail barang (tidak di-merge) -->
                                                        <td>{{ $detail->barang->nm_barang }}</td>
                                                        <td>{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                                        <td>{{ $detail->barang->satuan->nm_satuan }}</td>
                                                        @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                                            <td>Rp {{ number_format($detail->total, 0, ',', '.') }}</td>
                                                        @endif
                                                    </tr>
                                                @endforeach

                                                @php
                                                    $rowNumber++; // Increment nomor setelah semua detail transaksi selesai
                                                @endphp
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-secondary">
                                            <tr>
                                                <th colspan="6" class="text-center">TOTAL</th>
                                                <th class="text-center">{{ number_format($totalBarang, 0, ',', '.') }}</th>
                                                <th></th>
                                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                    <th></th>
                                                    <th class="text-center" width="13%">Rp
                                                        {{ number_format($totalNilai, 0, ',', '.') }}</th>
                                                @endif
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
