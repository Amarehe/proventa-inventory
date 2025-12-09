@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner"> @include('dashboard.layouts.header') </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card shadow">
                        <div class="card-body">
                            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation"> <button class="nav-link active" id="month-tab"
                                        data-bs-toggle="tab" data-bs-target="#month" type="button" role="tab"
                                        aria-controls="month" aria-selected="false">Bulanan</button> </li>
                                <li class="nav-item" role="presentation"> <button class="nav-link"
                                        id="date-range-tab" data-bs-toggle="tab" data-bs-target="#date-range" type="button"
                                        role="tab" aria-controls="date-range" aria-selected="true">Rentang
                                        Tanggal</button> </li>
                            </ul>

                            <div class="tab-content" id="myTabContent">
                                <!-- Tab Bulanan -->
                                <div class="tab-pane fade show active" id="month" role="tabpanel" aria-labelledby="month-tab">
                                    <form action="{{ route('barangkeluar.generateLaporan') }}" method="GET"
                                        id="bulanForm">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="customer_id_bulan">Pilih Customer</label>
                                                    <select
                                                        class="form-control select2 @error('customer_id') is-invalid @enderror"
                                                        name="customer_id" id="laporanbrgkeluar_customer2">
                                                        <option value="all">Semua Customer</option>
                                                        @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}">{{ $customer->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="barang_id_bulan">Pilih Barang</label>
                                                    <select
                                                        class="form-control select2 @error('barang_id') is-invalid @enderror"
                                                        name="barang_id" id="laporanbrgkeluar_barang2">
                                                        <option value="all">Semua Barang</option>
                                                        @foreach ($barangs as $barang)
                                                            <option value="{{ $barang->id }}">{{ $barang->nm_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="bulan">Pilih Bulan</label>
                                                    <select class="form-control" id="bulan" name="bulan">
                                                        <option value="01">Januari</option>
                                                        <option value="02">Februari</option>
                                                        <option value="03">Maret</option>
                                                        <option value="04">April</option>
                                                        <option value="05">Mei</option>
                                                        <option value="06">Juni</option>
                                                        <option value="07">Juli</option>
                                                        <option value="08">Agustus</option>
                                                        <option value="09">September</option>
                                                        <option value="10">Oktober</option>
                                                        <option value="11">November</option>
                                                        <option value="12">Desember</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="tahun">Pilih Tahun</label>
                                                    <select class="form-control" id="tahun" name="tahun">
                                                        @php
                                                            $currentYear = date('Y');
                                                            $startYear = $currentYear - 5;
                                                        @endphp
                                                        @for ($year = $currentYear; $year >= $startYear; $year--)
                                                            <option value="{{ $year }}">{{ $year }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Hidden fields untuk tanggal awal dan akhir -->
                                        <input type="hidden" name="start_date" id="hidden_start_date">
                                        <input type="hidden" name="end_date" id="hidden_end_date">

                                        <div class="form-group mt-3">
                                            <button type="button" class="btn btn-primary" id="btnBulanSubmit">
                                                <i class="fas fa-search"></i> Tampilkan Laporan
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Tab Rentang Tanggal -->
                                <div class="tab-pane fade" id="date-range" role="tabpanel"
                                    aria-labelledby="date-range-tab">
                                    <form action="{{ route('barangkeluar.generateLaporan') }}" method="GET">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="customer_id">Pilih Customer</label>
                                                    <select
                                                        class="form-control select2 @error('customer_id') is-invalid @enderror"
                                                        name="customer_id" id="laporanbrgkeluar_customer">
                                                        <option value="all">Semua Customer</option>
                                                        @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}">{{ $customer->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('customer_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="barang_id">Pilih Barang</label>
                                                    <select
                                                        class="form-control select2 @error('barang_id') is-invalid @enderror"
                                                        name="barang_id" id="laporanbrgkeluar_barang">
                                                        <option value="all">Semua Barang</option>
                                                        @foreach ($barangs as $barang)
                                                            <option value="{{ $barang->id }}">{{ $barang->nm_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('barang_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="start_date">Tanggal Awal</label>
                                                    <input type="date"
                                                        class="form-control @error('start_date') is-invalid @enderror"
                                                        id="start_date" name="start_date"
                                                        value="{{ old('start_date') }}">
                                                    @error('start_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="end_date">Tanggal Akhir</label>
                                                    <input type="date"
                                                        class="form-control @error('end_date') is-invalid @enderror"
                                                        id="end_date" name="end_date" value="{{ old('end_date') }}">
                                                    @error('end_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mt-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Tampilkan Laporan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            @if (session('error'))
                                <div class="alert alert-danger mt-3">
                                    {{ session('error') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Handler untuk form bulanan
                document.getElementById('btnBulanSubmit').addEventListener('click', function() {
                    const bulan = document.getElementById('bulan').value;
                    const tahun = document.getElementById('tahun').value;

                    // Set tanggal awal (hari pertama bulan)
                    const startDate = `${tahun}-${bulan}-01`;
                    document.getElementById('hidden_start_date').value = startDate;

                    // Set tanggal akhir (hari terakhir bulan)
                    const lastDay = new Date(tahun, bulan, 0)
                        .getDate(); // 0 untuk bulan berikutnya - 1 hari = hari terakhir bulan ini
                    const endDate = `${tahun}-${bulan}-${lastDay}`;
                    document.getElementById('hidden_end_date').value = endDate;

                    // Submit form
                    document.getElementById('bulanForm').submit();
                });

                // Handler untuk input tanggal awal
                document.getElementById('start_date').addEventListener('change', function() {
                    const startDateValue = this.value;
                    if (startDateValue) {
                        // Set tanggal minimum untuk tanggal akhir
                        document.getElementById('end_date').setAttribute('min', startDateValue);
                    } else {
                        // Jika tidak ada tanggal awal, hapus atribut min
                        document.getElementById('end_date').removeAttribute('min');
                    }
                });
            });
        </script>
    @endpush
@endsection
