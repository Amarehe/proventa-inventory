@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header') {{-- Asumsi header menampilkan $title --}}
        </div>

        {{-- Baris 1: Stat Cards Utama --}}
        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-arrow-down"></i> {{-- Icon untuk Barang Masuk --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Barang Masuk Hari Ini</p>
                                    <h4 class="card-title">{{ number_format($barangMasukHariIni, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-arrow-up"></i> {{-- Icon untuk Barang Keluar --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Barang Keluar Hari Ini</p>
                                    <h4 class="card-title">{{ number_format($barangKeluarHariIni, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-danger bubble-shadow-small">
                                    <i class="fas fa-exclamation-triangle"></i> {{-- Icon untuk Stok Menipis --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Stok Menipis</p>
                                    <h4 class="card-title">{{ count($stokMenipis) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-history"></i> {{-- Icon untuk Transaksi Terakhir --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Transaksi Terakhir</p>
                                    <h4 class="card-title">{{ count($transaksiTerakhir) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 2: Riwayat Transaksi Personal --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        {{-- Judul diubah menjadi bulanan --}}
                        <div class="card-title">Riwayat Transaksi (12 Bulan Terakhir)</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        {{-- Kolom diubah dari Tanggal & Hari menjadi Bulan --}}
                                        <th scope="col">Bulan</th>
                                        <th scope="col" class="text-end">Barang Masuk</th>
                                        <th scope="col" class="text-end">Barang Keluar</th>
                                        <th scope="col" class="text-end">Total Transaksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayatTransaksi as $item)
                                        <tr>
                                            {{-- Menampilkan data bulan, bukan lagi tanggal dan hari --}}
                                            <td>{{ $item['bulan'] }}</td>
                                            <td class="text-end">{{ number_format($item['masuk'], 0, ',', '.') }}</td>
                                            <td class="text-end">{{ number_format($item['keluar'], 0, ',', '.') }}</td>
                                            <td class="text-end">{{ number_format($item['total_transaksi'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada riwayat transaksi dalam 12
                                                bulan terakhir.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 3: Notifikasi Stok Menipis --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Notifikasi Stok Menipis</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col" class="text-end">Stok</th>
                                        <th scope="col" class="text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($stokMenipis as $item)
                                        <tr>
                                            <td>{{ $item['nm_barang'] }}</td>
                                            <td class="text-end">{{ $item['stok'] }} {{ $item['satuan'] }}</td>
                                            <td class="text-end">
                                                <span
                                                    class="badge badge-{{ $item['status'] == 'Kritis' ? 'danger' : 'warning' }}">
                                                    {{ $item['status'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Semua stok aman.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 4: Transaksi Terakhir --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Transaksi Terakhir yang Diinput Sendiri</div>
                    </div>
                    <div class="card-body">
                        <div class="card-list py-4">
                            @forelse ($transaksiTerakhir as $aktivitas)
                                <div class="item-list">
                                    <div class="avatar">
                                        <span
                                            class="avatar-title rounded-circle border border-white bg-{{ $aktivitas['color'] }}">
                                            <i class="{{ $aktivitas['icon'] }}"></i>
                                        </span>
                                    </div>
                                    <div class="info-user ms-3">
                                        <div class="username">{{ $aktivitas['title'] }}</div>
                                        <div class="status">{{ $aktivitas['description'] }}</div>
                                    </div>
                                    <div class="ms-auto">
                                        <small>{{ $aktivitas['time'] }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center">
                                    <p>Tidak ada transaksi terbaru.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
