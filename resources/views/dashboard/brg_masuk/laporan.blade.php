@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card shadow">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <!-- Tombol kembali ke form laporan -->
                                <a href="{{ route('barangMasuk.laporanForm') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>

                                <!-- Tombol baru untuk download PDF -->
                                <a href="{{ route('barangMasuk.downloadPDF', $filter) }}" class="btn btn-danger">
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
                                    <strong>Barang:</strong>
                                    {{ $selectedBarang ? $selectedBarang->nm_barang : 'Semua Barang' }}
                                </p>
                            </div>

                            @if ($barangmasuks->isEmpty())
                                <div class="alert alert-info">
                                    Tidak ada data barang masuk pada periode yang dipilih.
                                </div>
                            @else
                                <!-- Ringkasan Barang -->
                                <div class="mb-4">
                                    <h5>Ringkasan Barang Masuk:</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card border-info">
                                                <div class="card-body">
                                                    @if (!empty($summaryBarang))
                                                        <table class="table table-sm">
                                                            <thead class="table-dark">
                                                                <tr>
                                                                    <th>Nama Barang</th>
                                                                    @if (isset($isBulanan) && $isBulanan)
                                                                        <th class="text-center">Barang Masuk Bulan
                                                                            <strong>({{ $periodTitle }})</strong></th>
                                                                    @else
                                                                        <th class="text-center">Barang Masuk Periode
                                                                            <strong>({{ $startDate }} s/d
                                                                                {{ $endDate }})</strong></th>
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
                                                                                <span class="badge badge-success">
                                                                                    {{ number_format($item['jumlah_masuk'], 0, ',', '.') }}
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
                                                                    <th class="text-center">
                                                                        {{ number_format($totalJumlahMasuk, 0, ',', '.') }}
                                                                    </th>
                                                                    {{-- <th class="text-center">
                                                                        {{ number_format($totalJumlahKeluar, 0, ',', '.') }}
                                                                    </th> --}}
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
                                                <th>No. PIB</th>
                                                <th>Tanggal Masuk</th>
                                                <th>Nama Barang</th>
                                                <th>Jumlah</th>
                                                <th>Satuan</th>
                                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                    <th>Harga Beli (Satuan)</th>
                                                    <th>Total</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $rowNumber = 1; // Initialize a counter
                                            @endphp

                                            @foreach ($barangmasuks as $index => $brg)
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

                                                        <!-- Merge cell untuk no_po -->
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">{{ $brg->no_pib }}
                                                            </td>
                                                        @endif

                                                        <!-- Merge cell untuk tanggal -->
                                                        @if ($detailIndex == 0)
                                                            <td rowspan="{{ $detailCount }}">
                                                                {{ date('d-m-Y', strtotime($brg->tgl_masuk)) }}</td>
                                                        @endif

                                                        <!-- Data detail barang (tidak di-merge) -->
                                                        <td>{{ $detail->barang ? $detail->barang->nm_barang : 'N/A' }}</td>
                                                        <td>{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                                        <td>{{ $detail->barang->satuan ? $detail->barang->satuan->nm_satuan : 'N/A' }}
                                                        </td>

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
                                                <th colspan="4" class="text-center">TOTAL</th>
                                                <th class="text-center">{{ number_format($totalBarang, 0, ',', '.') }}</th>
                                                <th></th>
                                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                    <th></th>
                                                    <th class="text-center">Rp
                                                        {{ number_format($totalNilai, 0, ',', '.') }}
                                                @endif
                                                </th>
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
