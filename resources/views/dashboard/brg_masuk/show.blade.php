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
                            <a href="{{ route('barangMasuk.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            {{-- <a href="{{ route('barangMasuk.print', $brgMasuk->id) }}" class="btn btn-primary"
                                target="_blank">
                                <i class="fas fa-print"></i> Cetak
                            </a> --}}
                            <a href="{{ route('barangMasuk.pdf', $brgMasuk->id) }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Download PDF
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">No. PIB</th>
                                        <td width="5%">:</td>
                                        <td>{{ $brgMasuk->no_pib }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Masuk</th>
                                        <td>:</td>
                                        <td>{{ date('d/m/Y', strtotime($brgMasuk->tgl_masuk)) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan</th>
                                        <td>:</td>
                                        <td>{{ $brgMasuk->keterangan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Supplier</th>
                                        <td>:</td>
                                        <td>{{ $brgMasuk->details->first()->barang->supplier->nama ?? '-' }}</td>
                                    </tr>

                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Penginput</th>
                                        <td width="5%">:</td>
                                        <td>{{ $brgMasuk->author->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>:</td>
                                        <td>{{ date('d/m/Y H:i', strtotime($brgMasuk->created_at)) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Terakhir Diubah</th>
                                        <td>:</td>
                                        <td>{{ $brgMasuk->updated_at ? date('d/m/Y H:i', strtotime($brgMasuk->updated_at)) : '-' }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>
                        <h5>Detail Barang Masuk</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th width="5%">No</th>
                                        <th>Nama Barang</th>
                                        <th>Satuan</th>
                                        <th>Jumlah</th>
                                        <th>Harga Beli (Satuan)</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $rowNumber = 1; // Initialize a counter
                                    @endphp
                                    @foreach ($brgMasuk->details as $key => $detail)
                                        <tr>
                                            <td>{{ $rowNumber++ }}</td>
                                            <td>{{ $detail->barang->nm_barang }}</td>
                                            <td class="text-center">{{ $detail->barang->satuan->nm_satuan }}</td>
                                            <td class="text-center">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($detail->total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-secondary">
                                    <tr class="total-row">
                                        <td colspan="3" class="text-center">TOTAL</td>
                                        <td class="text-center">{{ number_format($totalQuantity, 0, ',', '.') }}</td>
                                        <td></td>
                                        <td class="text-right">Rp
                                            {{ number_format($brgMasuk->details->sum('total'), 0, ',', '.') }}</td>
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

                                .text-right {
                                    text-align: center;
                                    /* Align text to the right */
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
