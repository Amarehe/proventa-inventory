@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-tools">
                            <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <a href="{{ route('barangkeluar.pdf', $brgKeluar->id) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Download PDF
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">No. PO</th>
                                        <td width="5%">:</td>
                                        <td>{{ $brgKeluar->no_po }}</td>
                                    </tr>
                                    <tr>
                                        <th>No. DO</th>
                                        <td>:</td>
                                        <td>{{ $brgKeluar->no_do }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Keluar</th>
                                        <td>:</td>
                                        <td>{{ date('d/m/Y', strtotime($brgKeluar->tgl_keluar)) }}</td>
                                    </tr>
                                    <tr>
                                        <th width="30%">Customer</th>
                                        <td width="5%">:</td>
                                        <td>{{ $brgKeluar->customer->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan</th>
                                        <td>:</td>
                                        <td>{{ $brgKeluar->keterangan ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Penginput</th>
                                        <td width="5%">:</td>
                                        <td>{{ $brgKeluar->author->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>:</td>
                                        <td>{{ date('d/m/Y H:i', strtotime($brgKeluar->created_at)) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Diubah</th>
                                        <td>:</td>
                                        <td>{{ $brgKeluar->updated_at ? date('d/m/Y H:i', strtotime($brgKeluar->updated_at)) : '-' }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>
                        <h5>Detail Barang</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th width="5%">No</th>
                                        <th>Nama Barang</th>
                                        <th>Satuan</th>
                                        <th>Jumlah</th>
                                        <th>Harga Beli (Rata-Rata)</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $rowNumber = 1; // Initialize a counter
                                    @endphp
                                    @foreach ($brgKeluar->details as $key => $detail)
                                        <tr class="text-center">
                                            <td>{{ $rowNumber++ }}</td>
                                            <td>{{ $detail->barang->nm_barang }}</td>
                                            <td>{{ $detail->barang->satuan->nm_satuan }}</td>
                                            <td>{{ $detail->jumlah }}</td>
                                            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($detail->total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-secondary">
                                    <tr class="total-row">
                                        <td colspan="3" class="text-center">TOTAL</td>
                                        <td class="text-center">{{ number_format($totalQuantity, 0, ',', '.') }}</td>
                                        <td></td>
                                        <td class="text-center">Rp {{ number_format($brgKeluar->total, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <style>
                                .total-row {
                                    font-weight: bold;
                                    /* Make the text bold */
                                }

                            </style>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <style>
        @media print {

            .card-tools,
            .navbar,
            .main-sidebar,
            .main-footer {
                display: none !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
            }
        }
    </style>
@endsection
