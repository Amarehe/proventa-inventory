@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card-header d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <a href="{{ route('laporan-stok.form') }}" class="btn btn-md btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Form
                        </a>

                        <form action="{{ route('laporan-stok.download-pdf') }}" method="POST" class="d-inline">
                            @csrf
                            @foreach ($filter as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <button type="submit" class="btn btn-md btn-danger">
                                <i class="fas fa-file-pdf"></i>Download PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                Laporan Stok Barang - {{ $periodTitle }}
                                @if ($selectedBarang)
                                    <br><small class="text-muted">{{ $selectedBarang->nm_barang }}</small>
                                @endif
                            </h5>
                        </div>
                        <div class="col-auto">
                            <small class="text-muted">
                                Dicetak pada: {{ date('d/m/Y H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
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
                                            <td></td>
                                            <td>{{ \Carbon\Carbon::parse($lastDateOfPrevMonth)->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge bg-primary">STOK AWAL</span>
                                            </td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($selectedBarangStokAwal, 0, ',', '.') }}
                                            </td>
                                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                <td class="text-end">
                                                    Rp{{ number_format($hargaRataRataStokAwal, 0, ',', '.') }}
                                                </td>
                                                <td class="text-end fw-bold">
                                                    Rp{{ number_format($selectedBarangStokAwal * $hargaRataRataStokAwal, 0, ',', '.') }}
                                                </td>
                                            @endif
                                        </tr>

                                        {{-- Tampilkan Transaksi Bulan yang Dipilih --}}
                                        @foreach ($transaksiGabungan as $index => $trans)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ \Carbon\Carbon::parse($trans['tanggal'])->format('d/m/Y') }}</td>
                                                <td>
                                                    <span class="badge {{ $trans['badge_class'] }}">
                                                        {{ $trans['jenis'] }}
                                                    </span>
                                                </td>
                                                <td class="text-end {{ $trans['text_color'] }} fw-bold">
                                                    {{ $trans['formatted_jumlah'] }}
                                                </td>
                                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                    <td class="text-end">
                                                        Rp{{ number_format($trans['harga_satuan'], 0, ',', '.') }}
                                                    </td>
                                                    <td class="text-end {{ $trans['text_color'] }} fw-bold">
                                                        Rp{{ number_format($trans['total_nilai'], 0, ',', '.') }}
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-secondary">
                                        <tr>
                                            <th colspan="2"></th>
                                            <th>
                                                <span class="badge bg-info">STOK AKHIR</span>
                                            </th>
                                            <th class="text-end">
                                                {{ number_format($stokAkhir, 0, ',', '.') }}
                                            </th>
                                            @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                <th class="text-end">
                                                    Rp{{ number_format($hargaRataRataAkhir, 0, ',', '.') }}
                                                </th>
                                                <th class="text-end">
                                                    Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                                </th>
                                            @endif
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            {{-- SUMMARY CARD UNTUK BARANG TERTENTU --}}
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Stok Awal</h6>
                                                    <h4>
                                                        {{ number_format($selectedBarangStokAwal, 0, ',', '.') }}
                                                    </h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-boxes" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Masuk</h6>
                                                    <h4>
                                                        {{ number_format(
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
                                                    </h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-arrow-down" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card bg-danger text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Keluar</h6>
                                                    <h4>
                                                        {{ number_format(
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
                                                    </h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-arrow-up" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Stok Akhir</h6>
                                                    <h4>
                                                        {{ number_format(end($transaksiGabungan)['stok_sesudah'], 0, ',', '.') }}
                                                    </h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-boxes" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                    <div class="col-md-3">
                                        <div class="card bg-secondary text-white">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="card-title font-bold">Total Nilai Stok</h6>
                                                        <h4>Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                                        </h4>
                                                    </div>
                                                    <div class="align-self-center">
                                                        <i class="fas fa-dollar-sign" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                                <table class="table table-hover">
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

                                        @php
                                            $no = 1;
                                        @endphp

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
                                                    <td>{{ $no++ }}</td>
                                                    <td>{{ $lastDateOfMonth }}</td>
                                                    <td>{{ $data['barang']->nm_barang }}</td>
                                                    <td>{{ $data['barang']->satuan->nm_satuan ?? '-' }}</td>
                                                    <td class="text-end">
                                                        {{ number_format($data['stok_awal'], 0, ',', '.') }}</td>
                                                    <td class="text-end">
                                                        <span class="badge bg-success">
                                                            {{ number_format($data['barang_masuk'], 0, ',', '.') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <span class="badge bg-danger">
                                                            {{ number_format($data['barang_keluar'], 0, ',', '.') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <span
                                                            class="badge {{ $data['stok_akhir'] <= 0 ? 'bg-danger' : ($data['stok_akhir'] <= 10 ? 'bg-warning' : 'bg-info') }}">
                                                            {{ number_format($data['stok_akhir'], 0, ',', '.') }}
                                                        </span>
                                                    </td>
                                                    @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                                        <td class="text-end">
                                                            Rp{{ number_format($data['harga_satuan'], 0, ',', '.') }}
                                                        </td>
                                                        <td class="text-end">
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
                                                <th class="text-end">
                                                    Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                                </th>
                                            @endif
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            {{-- SUMMARY CARDS UNTUK SEMUA BARANG --}}
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Stok Awal</h6>
                                                    <h4>{{ number_format($totalStokAwal, 0, ',', '.') }}</h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-box" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Barang Masuk</h6>
                                                    <h4>{{ number_format($totalBarangMasuk, 0, ',', '.') }}</h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-arrow-down" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card bg-danger text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Barang Keluar</h6>
                                                    <h4>{{ number_format($totalBarangKeluar, 0, ',', '.') }}</h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-arrow-up" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">Total Stok Akhir</h6>
                                                    <h4>{{ number_format($totalStokAkhir, 0, ',', '.') }}</h4>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-boxes" style="font-size: 2rem;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if (auth()->user()->role->role === 'Administrator' || auth()->user()->role->role === 'Admin Support')
                                    <div class="col-md-3">
                                        <div class="card bg-secondary text-white">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="card-title font-bold">Total Nilai Stok</h6>
                                                        <h4>Rp{{ number_format($totalNilaiKeseluruhan, 0, ',', '.') }}
                                                        </h4>
                                                    </div>
                                                    <div class="align-self-center">
                                                        <i class="fas fa-dollar-sign" style="font-size: 2rem;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning text-center">
                                <i class="bi bi-exclamation-triangle fs-1"></i>
                                <h4>Tidak ada data</h4>
                                <p class="mb-0">Tidak ada data stok untuk periode {{ $periodTitle }}</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
