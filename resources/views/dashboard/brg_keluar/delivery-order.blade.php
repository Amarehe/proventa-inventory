{{-- File: resources/views/dashboard/brg_keluar/delivery-order.blade.php --}}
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
                                <h3 class="card-title">Delivery Order - {{ $brgKeluar->no_do }}</h3>
                            </div>
                            <div>
                                <a href="{{ route('barangkeluar.delivery-order.pdf', $brgKeluar->id) }}"
                                    class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                                <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="delivery-order-content">
                                <!-- Header dengan Logo -->
                                <div class="row mb-4">
                                    <div class="col-2">
                                        <img src="{{ asset('assets/img/kaiadmin/proventa.png') }}" alt="Logo Proventa"
                                            style="max-width: 250px; height: auto;">
                                    </div>
                                    <div class="col-12">
                                        <h2 class="text-right font-weight-bold">DELIVERY ORDER</h2>
                                        <div class="text-right">
                                            <strong>PT. PROVENTA PERSADA PROTEKSI</strong><br>
                                            Pergudangan Surya Grand Cisoka E21<br>
                                            Jl. Raya Cisoka, Kp Cibugel Tugu, Kel. Cibugel, Kec. Cisoka<br>
                                            Kabupaten Tangerang, Banten 15730 - INDONESIA<br>
                                            sales@proventapersada.com
                                        </div>
                                    </div>
                                </div>

                                <!-- Informasi DO dan Tanggal -->
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="100"><strong>No. DO</strong></td>
                                                <td>: {{ $brgKeluar->no_do }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tanggal</strong></td>
                                                <td>: {{ date('d/m/Y', strtotime($brgKeluar->tgl_keluar)) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. PO</strong></td>
                                                <td>: {{ $brgKeluar->no_po ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Informasi Customer -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5><strong>KEPADA:</strong></h5>
                                        <div class="border p-3">
                                            <table class="table table-borderless">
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
                                </div>

                                <!-- Tabel Barang -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th width="5%" class="text-center">No</th>
                                                        <th>Nama Barang</th>
                                                        <th width="15%" class="text-center">Jumlah</th>
                                                        <th width="15%" class="text-center">Satuan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($brgKeluar->details as $key => $detail)
                                                        <tr>
                                                            <td class="text-center">{{ $key + 1 }}</td>
                                                            <td>{{ $detail->barang->nm_barang }}</td>
                                                            <td class="text-center">
                                                                {{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                                            <td class="text-center">
                                                                {{ $detail->barang->satuan->nm_satuan ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Tanda Tangan -->
                                <div class="row mb-4">
                                    <div class="col-4">
                                        <div class="border p-3">
                                            <h6><strong>PENERIMA BARANG</strong></h6>
                                            <br>
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="80">Nama</td>
                                                    <td>: ....................................</td>
                                                </tr>
                                                <tr>
                                                    <td>Jabatan</td>
                                                    <td>: ....................................</td>
                                                </tr>
                                                <tr>
                                                    <td>Tanggal</td>
                                                    <td>: ....................................</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><br></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        Tanda Tangan<br><br><br><br>
                                                        (..............................)
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border p-3">
                                            <h6><strong>YANG MENYERAHKAN</strong></h6>
                                            <br>
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="80">Nama</td>
                                                    <td>: ....................................</td>
                                                </tr>
                                                <tr>
                                                    <td>Jabatan</td>
                                                    <td>: Driver/Kurir</td>
                                                </tr>
                                                <tr>
                                                    <td>Tanggal</td>
                                                    <td>: {{ date('d/m/Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><br></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        Tanda Tangan<br><br><br><br>
                                                        (..............................)
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border p-3">
                                            <h6><strong>PENGIRIM</strong></h6>
                                            <br>
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td width="80">Nama</td>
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
                                                <tr>
                                                    <td colspan="2"><br></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        Tanda Tangan<br><br><br><br>
                                                        {{ $brgKeluar->author->name ?? '-' }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Catatan -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="border p-3">
                                            <small>
                                                <strong>Catatan:</strong><br>
                                                1. Barang yang sudah diterima tidak dapat dikembalikan kecuali ada
                                                kesepakatan khusus<br>
                                                2. Mohon periksa kondisi barang saat penerimaan<br>
                                                3. Dokumen ini adalah bukti sah pengiriman barang
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .delivery-order-content {
                background: white;
                padding: 20px;
            }

            @media print {
                .delivery-order-content {
                    font-size: 12px;
                }

                .card-header,
                .card-tools,
                .breadcrumb,
                .content-header {
                    display: none !important;
                }
            }
        </style>
    @endsection
