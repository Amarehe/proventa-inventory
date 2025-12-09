@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Filter Laporan Stok</h5>
                    </div>
                    <div class="card-body">
                        @if (session()->has('error'))
                            <div class="alert alert-danger" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('laporan-stok.generate') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="bulan" class="form-label">Bulan <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('bulan') is-invalid @enderror" id="bulan"
                                        name="bulan" required>
                                        <option value="">Pilih Bulan</option>
                                        <option value="1" {{ old('bulan') == '1' ? 'selected' : '' }}>Januari</option>
                                        <option value="2" {{ old('bulan') == '2' ? 'selected' : '' }}>Februari</option>
                                        <option value="3" {{ old('bulan') == '3' ? 'selected' : '' }}>Maret</option>
                                        <option value="4" {{ old('bulan') == '4' ? 'selected' : '' }}>April</option>
                                        <option value="5" {{ old('bulan') == '5' ? 'selected' : '' }}>Mei</option>
                                        <option value="6" {{ old('bulan') == '6' ? 'selected' : '' }}>Juni</option>
                                        <option value="7" {{ old('bulan') == '7' ? 'selected' : '' }}>Juli</option>
                                        <option value="8" {{ old('bulan') == '8' ? 'selected' : '' }}>Agustus</option>
                                        <option value="9" {{ old('bulan') == '9' ? 'selected' : '' }}>September
                                        </option>
                                        <option value="10" {{ old('bulan') == '10' ? 'selected' : '' }}>Oktober
                                        </option>
                                        <option value="11" {{ old('bulan') == '11' ? 'selected' : '' }}>November
                                        </option>
                                        <option value="12" {{ old('bulan') == '12' ? 'selected' : '' }}>Desember
                                        </option>
                                    </select>

                                    @error('bulan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tahun" class="form-label">Tahun <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('tahun') is-invalid @enderror" id="tahun"
                                        name="tahun" required>
                                        <option value="">Pilih Tahun</option>
                                        @for ($i = date('Y'); $i >= 2020; $i--)
                                            <option value="{{ $i }}"
                                                {{ old('tahun') == $i ? 'selected' : '' }}>
                                                {{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('tahun')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3" id="stokbarang">
                                <label for="barang_id" class="form-label">Barang</label>
                                <select class="form-control select2" id="laporanstok" name="barang_id">
                                    <option value="all" {{ old('barang_id') == 'all' ? 'selected' : '' }}>Semua Barang
                                    </option>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}"
                                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                            {{ $barang->nm_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-eye"></i> Tampilkan Laporan
                                </button>

                                {{-- <button type="submit" formaction="{{ route('laporan-stok.print') }}"
                                class="btn btn-secondary">
                                <i class="bi bi-printer"></i> Print Laporan
                            </button> --}}

                                <button type="submit" formaction="{{ route('laporan-stok.download-pdf') }}"
                                    class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Cara Menggunakan:</h6>
                            <ul class="mb-0">
                                <li>Pilih bulan dan tahun untuk periode laporan</li>
                                <li>Pilih barang spesifik atau "Semua Barang"</li>
                                <li>Stok awal diambil dari stok akhir bulan sebelumnya</li>
                                <li>Laporan menampilkan pergerakan stok dalam periode tersebut</li>
                            </ul>
                        </div>

                        <div class="alert alert-secondary">
                            <h6 class="alert-heading">Keterangan Kolom:</h6>
                            <ul class="mb-0">
                                <li><strong>Stok Awal:</strong> Stok di awal bulan</li>
                                <li><strong>Barang Masuk:</strong> Jumlah barang masuk dalam bulan tersebut</li>
                                <li><strong>Barang Keluar:</strong> Jumlah barang keluar dalam bulan tersebut</li>
                                <li><strong>Stok Akhir:</strong> Stok di akhir bulan</li>
                                <li><strong>Harga Satuan:</strong> Harga rata-rata (average cost)</li>
                                <li><strong>Total Nilai:</strong> Stok akhir × Harga satuan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
