@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header') {{-- Asumsi header menampilkan $title --}}
        </div>

        {{-- Baris 1: Stat Cards Utama --}}
        <div class="row">
            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-warehouse"></i> {{-- Icon untuk Total Barang --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total Barang di Gudang</p>
                                    <h4 class="card-title">{{ number_format($totalBarang, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-arrow-down"></i> {{-- Icon untuk Barang Masuk --}}
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Barang Masuk Bulan Ini</p>
                                    <h4 class="card-title">{{ number_format($totalBarangMasukBulanIni, 0, ',', '.') }}</h4>
                                    {{-- Trend Data Masuk --}}
                                    <span
                                        class="text-{{ $trendData['masuk']['direction'] == 'up' ? 'success' : 'danger' }}">
                                        {{ number_format($trendData['masuk']['value'], 1) }}%
                                        <i class="fas fa-arrow-{{ $trendData['masuk']['direction'] }}"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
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
                                    <p class="card-category">Barang Keluar Bulan Ini</p>
                                    <h4 class="card-title">{{ number_format($totalBarangKeluarBulanIni, 0, ',', '.') }}</h4>
                                    {{-- Trend Data Keluar --}}
                                    <span
                                        class="text-{{ $trendData['keluar']['direction'] == 'up' ? 'success' : 'danger' }}">
                                        {{ number_format($trendData['keluar']['value'], 1) }}%
                                        <i class="fas fa-arrow-{{ $trendData['keluar']['direction'] }}"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-dollar-sign"></i> 
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Nilai Inventori (Bulan Ini)</p>
                                    <h4 class="card-title">Rp {{ number_format($nilaiTotalInventori, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>

        {{-- Baris 2: Chart Bulanan & Aktivitas Terbaru --}}
        <div class="row">
            <div class="col-md-8">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Grafik Barang Masuk & Keluar (6 Bulan Terakhir)</div>
                            <div class="card-tools">
                                {{-- <a href="#" class="btn btn-label-success btn-round btn-sm">
                                    <span class="btn-label">
                                        <i class="fa fa-print"></i>
                                    </span>
                                    Cetak Laporan
                                </a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="min-height: 375px">
                            <canvas id="monthlyChart"></canvas> {{-- Canvas untuk chart --}}
                        </div>
                        <div id="myChartLegend"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-head-row card-tools-still-right">
                            <div class="card-title">Aktivitas Terbaru</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-list py-4">
                            @forelse ($aktivitasTerbaru as $aktivitas)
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
                                        <div class="text-muted small">
                                            <i class="fas fa-user"></i>
                                            <span>{{ $aktivitas['author'] }}</span>
                                        </div>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <small>{{ $aktivitas['time'] }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center">
                                    <p>Tidak ada aktivitas terbaru.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 3: Top Barang & Stok Menipis --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Top 5 Barang Terbanyak</div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col" class="text-end">Stok</th>
                                        <th scope="col" class="text-end">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- GANTI INI --}}
                                    @forelse ($topBarang as $item)
                                        <tr>
                                            <td>{{ $item['nm_barang'] }}</td>
                                            <td class="text-end">{{ $item['stok'] }} {{ $item['satuan'] }}</td>
                                            <td class="text-end">{{ $item['kategori'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Data tidak ditemukan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Barang Stok Menipis (< 10)</div>
                        </div>
                        <div class="card-body p-0">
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
                                        {{-- GANTI INI --}}
                                        @forelse ($stokMenipis as $item)
                                            <tr>
                                                <td>{{ $item['nama_barang'] }}</td>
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

            <div class="row">
                {{-- ... (bagian status gudang & transaksi hari ini tetap sama) ... --}}
                <div class="col-md-4">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Transaksi Hari Ini</div>
                        </div>
                        <div class="card-body">
                            <h5><i class="fas fa-arrow-down text-success"></i> Masuk: {{ $barangMasukHariIni }} Item</h5>
                            <hr>
                            <h5><i class="fas fa-arrow-up text-warning"></i> Keluar: {{ $barangKeluarHariIni }} Item</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Stok Berdasarkan Kategori</div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Kategori</th>
                                            <th class="text-end">Jumlah Item</th>
                                            <th class="text-end">Total Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- GANTI INI --}}
                                        @forelse ($barangByKategori as $item)
                                            <tr>
                                                <td>{{ $item['kategori'] }}</td>
                                                <td class="text-end">{{ $item['jumlah_item'] }}</td>
                                                <td class="text-end">{{ $item['total_stok'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Data Kategori tidak tersedia.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Script untuk Chart.js (Pastikan library Chart.js sudah dimuat di layout utama) --}}
        @push('scripts')
            <script>
                // Pastikan Chart.js sudah terload
                document.addEventListener('DOMContentLoaded', function() {
                    var ctx = document.getElementById('monthlyChart').getContext('2d');

                    var chartData = @json($chartData); // Ambil data dari controller

                    var myChart = new Chart(ctx, {
                        type: 'line', // Atau 'bar'
                        data: {
                            labels: chartData.labels,
                            datasets: [{
                                label: 'Barang Masuk',
                                data: chartData.barangMasuk,
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1,
                                fill: true,
                            }, {
                                label: 'Barang Keluar',
                                data: chartData.barangKeluar,
                                backgroundColor: 'rgba(255, 159, 64, 0.2)',
                                borderColor: 'rgba(255, 159, 64, 1)',
                                borderWidth: 1,
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: false, // Judul sudah ada di card header
                                    text: 'Grafik Bulanan'
                                }
                            }
                        }
                    });
                });
            </script>
        @endpush
    @endsection
