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
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-round ml-3 ms-auto" id="btnTambahBarangKeluar">
                                <i class="fas fa-plus"></i> Tambah Barang Keluar
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Date Range Search Form -->
                        <!-- Improved Date Range Search Form -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card shadow-none bg-light">
                                    <div class="card-body">
                                        <h5 class="mb-3">Filter Berdasarkan Tanggal</h5>
                                        <form id="dateRangeForm" action="{{ route('barangkeluar.index') }}" method="GET">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><b>Dari Tanggal</b></label>
                                                        <input type="date" id="start_date" name="start_date"
                                                            class="form-control" value="{{ request('start_date') }}"
                                                            required>
                                                        <small class="form-text text-muted">Pilih tanggal awal</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><b>Sampai Tanggal</b></label>
                                                        <input type="date" id="end_date" name="end_date"
                                                            class="form-control" value="{{ request('end_date') }}" required>
                                                        <small class="form-text text-muted" id="endDateHelp">Pilih tanggal
                                                            akhir</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group d-flex align-items-end h-75">
                                                        <button type="submit" class="btn btn-primary me-2">
                                                            <i class="fa fa-search"></i> Cari
                                                        </button>
                                                        <a href="{{ route('barangMasuk.index') }}"
                                                            class="btn btn-secondary">
                                                            <i class="fa fa-sync"></i> Reset
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Error alert placeholder -->
                                            <div id="dateValidationAlert" class="mt-2" style="display: none;">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Display Search Result Info (if filtering is active) -->
                        @if (request('start_date') || request('end_date'))
                            <div class="alert alert-info mb-4">
                                <h5 class="mb-1">Hasil Pencarian:</h5>
                                <p class="mb-0">
                                    @if (request('start_date') && request('end_date'))
                                        Menampilkan data dari tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('start_date'))) }}</strong>
                                        sampai <strong>{{ date('d-m-Y', strtotime(request('end_date'))) }}</strong>
                                    @elseif(request('start_date'))
                                        Menampilkan data mulai dari tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('start_date'))) }}</strong>
                                    @elseif(request('end_date'))
                                        Menampilkan data sampai tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('end_date'))) }}</strong>
                                    @endif
                                </p>
                            </div>
                        @endif

                        <table id="tabelBrgKeluar" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>No. PO</th>
                                    <th>No. DO</th>
                                    <th>Tanggal Keluar</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($brgKeluar as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->no_po }}</td>
                                        <td>{{ $item->no_do }}</td>
                                        <td>{{ date('d/m/Y', strtotime($item->tgl_keluar)) }}</td>
                                        <td>{{ $item->customer->nama }}</td>
                                        <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('barangkeluar.show', $item->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-eye">
                                                    <span style="font-size: 10pt">Detail</span>
                                                </i>
                                            </a>
                                            {{-- Administrator dapat edit semua data --}}
                                            @if (auth()->user()->role->role === 'Administrator')
                                                <button type="button"
                                                    class="btn btn-warning btn-edit btn-sm text-white mt-2"
                                                    data-id="{{ $item->id }}">
                                                    <i class="fas fa-edit">
                                                        <span style="font-size: 10pt">Edit</span>
                                                    </i>
                                                </button>
                                            @elseif (auth()->user()->role->role === 'Admin Support' && $item->author_id === auth()->user()->id)
                                                <button type="button"
                                                    class="btn btn-warning btn-edit btn-sm mt-2 text-white"
                                                    data-id="{{ $item->id }}">
                                                    <i class="fas fa-edit">
                                                        <span style="font-size: 10pt">Edit</span>
                                                    </i>
                                                </button>
                                            @endif
                                            <a href="{{ route('barangkeluar.delivery-order', $item->id) }}"
                                                class="btn btn-success btn-sm mt-2" title="Delivery Order">
                                                <i class="fas fa-truck">
                                                    <span style="font-size: 10pt">DO</span>
                                                </i>
                                            </a>
                                            @if (auth()->user()->role->role === 'Administrator')
                                                <form action="{{ route('barangkeluar.destroy', $item->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm mt-2">
                                                        <i class="fas fa-trash">
                                                            <span style="font-size: 10pt">Hapus</span>
                                                        </i>
                                                    </button>
                                                </form>
                                            @elseif (auth()->user()->role->role === 'Admin Support' && $item->author_id === auth()->user()->id)
                                                <form action="{{ route('barangkeluar.destroy', $item->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm mt-2">
                                                        <i class="fas fa-trash">
                                                            <span style="font-size: 10pt">Hapus</span>
                                                        </i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal Tambah Barang Keluar -->
    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang Keluar</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('barangkeluar.store') }}" method="POST" id="formBrgKeluar">
                    @csrf
                    {{-- TAMBAHKAN BARIS INI --}}
                    <input type="hidden" name="form_action" value="create">

                    <div class="modal-body">

                        {{-- Menampilkan Ringkasan Error di Atas (Opsional tapi direkomendasikan) --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Oops!</strong> Ada beberapa masalah dengan data yang Anda masukkan.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_po">No. PO</label>
                                    <input type="text" class="form-control @error('no_po') is-invalid @enderror"
                                        id="no_po" name="no_po" value="{{ old('no_po', $no_po ?? '') }}">
                                    @error('no_po')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tgl_keluar">Tanggal Keluar</label>
                                    <input type="date" class="form-control @error('tgl_keluar') is-invalid @enderror"
                                        id="tgl_keluar" name="tgl_keluar" value="{{ old('tgl_keluar', date('Y-m-d')) }}"
                                        required>
                                    @error('tgl_keluar')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_do">No. DO</label>
                                    <input type="text" class="form-control @error('no_do') is-invalid @enderror"
                                        id="no_do" name="no_do" value="{{ old('no_do', $no_do ?? '') }}" readonly>
                                    @error('no_do')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer</label>
                                    <select class="form-control select2 @error('customer_id') is-invalid @enderror"
                                        id="customer_id" name="customer_id" required>
                                        <option value="">-- Pilih Customer --</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}"
                                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->nama }}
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="1">{{ old('keterangan') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5>Detail Barang</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabelDetail">
                                <thead>
                                    <tr>
                                        <th width="35%">Barang</th>
                                        <th width="10%">Stok Tersedia</th>
                                        <th width="13%">Jumlah</th>
                                        <th width="20%">Harga Beli (Rata-Rata)</th>
                                        <th width="20%">Subtotal</th>
                                        <th width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Logika untuk menampilkan kembali baris yang sudah diisi jika validasi gagal --}}
                                    @if (old('barang_id'))
                                        @foreach (old('barang_id') as $key => $id)
                                            <tr id="row_{{ $key }}">
                                                <td>
                                                    {{-- Tambahkan class is-invalid jika ada error di baris ini --}}
                                                    <select
                                                        class="form-control select2 barang-select @error('barang_id.' . $key) is-invalid @enderror"
                                                        name="barang_id[]" data-row="{{ $key }}" required>
                                                        <option value="">-- Pilih Barang --</option>
                                                        @foreach ($barang as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ old('barang_id.' . $key) == $item->id ? 'selected' : '' }}>
                                                                {{ $item->nm_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    {{-- Tampilkan pesan error untuk barang di baris ini --}}
                                                    @error('barang_id.' . $key)
                                                        <div class="text-danger mt-1" style="font-size: 0.875em;">
                                                            {{ $message }}</div>
                                                    @enderror
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control stok"
                                                        id="stok_{{ $key }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="number"
                                                        class="form-control jumlah @error('jumlah.' . $key) is-invalid @enderror"
                                                        name="jumlah[]" id="jumlah_{{ $key }}" min="1"
                                                        data-row="{{ $key }}"
                                                        value="{{ old('jumlah.' . $key) }}" required>
                                                    @error('jumlah.' . $key)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control harga"
                                                            id="harga_{{ $key }}" readonly>
                                                        <div class="input-group-append"
                                                            style="margin-left:3px; margin-top:3px">
                                                            <button type="button"
                                                                class="btn btn-info btn-sm btn-riwayat-harga"
                                                                data-barang-id="{{ old('barang_id.' . $key) }}"
                                                                data-row="{{ $key }}"
                                                                style="{{ old('barang_id.' . $key) ? '' : 'display: none;' }}">
                                                                <i class="fas fa-info"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control subtotal"
                                                        id="subtotal_{{ $key }}" readonly>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-danger btn-hapus"
                                                        {{ $key == 0 ? 'disabled' : '' }}>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        {{-- Baris default jika form dibuka pertama kali --}}
                                        <tr id="row_0">
                                            <td>
                                                <select class="form-control select2 barang-select" id="barangselect_0"
                                                    name="barang_id[]" data-row="0" required>
                                                    <option value="">-- Pilih Barang --</option>
                                                    @foreach ($barang as $item)
                                                        <option value="{{ $item->id }}">
                                                            {{ $item->nm_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control stok" id="stok_0" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control jumlah" name="jumlah[]"
                                                    id="jumlah_0" min="1" data-row="0" required>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" class="form-control harga" id="harga_0"
                                                        readonly>
                                                    <div class="input-group-append"
                                                        style="margin-left:3px; margin-top:3px">
                                                        <button type="button"
                                                            class="btn btn-info btn-sm btn-riwayat-harga"
                                                            data-barang-id="" data-row="0" style="display: none;">
                                                            <i class="fas fa-info"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control subtotal" id="subtotal_0"
                                                    readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-danger btn-hapus" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6">
                                            <button type="button" class="btn btn-sm btn-success" id="tambahBaris">
                                                <i class="fas fa-plus"></i> Tambah Barang
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-right">Total:</th>
                                        <th>
                                            <input type="text" class="form-control" id="total_all" readonly>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        <button type="reset" class="btn btn-warning text-white">
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Barang Keluar -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Barang Keluar</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="formEditBrgKeluar">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_no_po">No. PO</label>
                                    <input type="text" class="form-control" id="edit_no_po" name="no_po">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_tgl_keluar">Tanggal Keluar</label>
                                    <input type="date" class="form-control" id="edit_tgl_keluar" name="tgl_keluar"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_no_do">No. DO</label>
                                    <input type="text" class="form-control" id="edit_no_do" name="no_do">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_customer_id">Customer</label>
                                    <select class="form-control select2" id="edit_customer_id" name="customer_id"
                                        required>
                                        <option value="">-- Pilih Customer --</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_keterangan">Keterangan</label>
                                    <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="1"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5>Detail Barang</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabelDetailEdit">
                                <thead>
                                    <tr>
                                        <th width="35%">Barang</th>
                                        <th width="15%">Stok Tersedia</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Harga Beli (Rata-Rata)</th>
                                        <th width="15%">Subtotal</th>
                                        <th width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="edit_detail_body">
                                    <!-- Detail barang akan diisi melalui Ajax -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6">
                                            <button type="button" class="btn btn-sm btn-success" id="tambahBarisEdit">
                                                <i class="fas fa-plus"></i> Tambah Barang
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-right">Total:</th>
                                        <th>
                                            <input type="text" class="form-control" id="edit_total_all" readonly>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btnUpdate">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Riwayat Harga - Letakkan sebelum closing body tag -->
    <div class="modal fade" id="modalRiwayatHarga" tabindex="-1" role="dialog"
        aria-labelledby="modalRiwayatHargaLabel" aria-hidden="true" data-backdrop="true" data-keyboard="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalRiwayatHargaLabel">
                        <i class="fas fa-chart-line mr-2"></i>Riwayat Harga Rata-Rata
                    </h5>
                </div>
                <div class="modal-body">
                    <!-- Info Barang -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Nama Barang:</strong>
                                    <p id="info-nama-barang" class="mb-1">-</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Stok Saat Ini:</strong>
                                    <p id="info-stok-current" class="mb-1">-</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Harga Rata-Rata Saat Ini:</strong>
                                    <p id="info-avg-current" class="mb-1 text-primary font-weight-bold">-</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div id="loading-riwayat" class="text-center py-4" style="display: none;">
                        <div class="spinner-border text-info" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data riwayat...</p>
                    </div>

                    <!-- Empty state -->
                    <div id="empty-riwayat" class="text-center py-4" style="display: none;">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada riwayat transaksi dalam 12 bulan terakhir</p>
                    </div>

                    <!-- Tabs -->
                    <div class="tab-content-wrapper">
                        <ul class="nav nav-tabs mb-3" id="riwayatTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="transaksi-tab" data-toggle="tab" href="#transaksi"
                                    role="tab" aria-controls="transaksi" aria-selected="true">
                                    <i class="fas fa-list mr-1"></i>Riwayat Transaksi
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="riwayatTabContent">
                            <!-- Tab Riwayat Transaksi -->
                            <div class="tab-pane fade show active" id="transaksi" role="tabpanel"
                                aria-labelledby="transaksi-tab">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm" id="tabelRiwayatTransaksi">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>No. PIB</th>
                                                <th>Qty</th>
                                                <th>Harga Satuan</th>
                                                <th>Total Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data akan diisi via JavaScript -->
                                        </tbody>
                                        <tfoot class="table-secondary">
                                            <tr>
                                                <th colspan="2" class="text-center">TOTAL</th>
                                                <th class="text-right" id="total-qty">0</th>
                                                <th class="text-center">-</th>
                                                <th class="text-right" id="total-value">Rp 0</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Initialize DataTable
                $('#tabelBrgKeluar').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    "pageLength": 5,
                });

                // Counter for row IDs
                let rowCount = 1;
                let editRowCount = 0;

                // Format Rupiah
                function formatRupiah(angka) {
                    if (!angka || angka === '') return '';
                    let cleanNumber = angka.toString();
                    if (cleanNumber.includes('Rp')) {
                        cleanNumber = cleanNumber.replace(/[^\d.,]/g, '');
                    }
                    if (cleanNumber.includes('.')) {
                        let parts = cleanNumber.split('.');
                        cleanNumber = parts[0];
                    }
                    let numericValue = parseInt(cleanNumber);
                    if (isNaN(numericValue)) return '';
                    return 'Rp ' + numericValue.toLocaleString('id-ID').split(',')[0];
                }

                // Close modal button fixes
                $('.close, .btn-danger[data-dismiss="modal"]').on('click', function() {
                    $('#modalTambah, #modalEdit').modal('hide');
                });

                // Show modal Tambah Barang Keluar
                $('#btnTambahBarangKeluar').click(function() {
                    $('#modalTambah').modal('show');
                });

                // Add new row function for Add modal
                $('#tambahBaris').click(function() {
                    let newRow = `
            <tr id="row_${rowCount}">
                <td>
                    <select class="form-control select2 barang-select" name="barang_id[]" data-row="${rowCount}" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barang as $item)
                        <option value="{{ $item->id }}">{{ $item->nm_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control stok" id="stok_${rowCount}" readonly>
                </td>
                <td>
                    <input type="number" class="form-control jumlah" name="jumlah[]" id="jumlah_${rowCount}" min="1" data-row="${rowCount}" required>
                </td>
                
                <td>
                    <div class="input-group">
                                                <input type="text" class="form-control harga" id="harga_${rowCount}" readonly>
                                                <div class="input-group-append" style="margin-left:3px; margin-top:3px">
                                                    <button type="button" class="btn btn-info btn-sm btn-riwayat-harga"
                                                        data-barang-id="" data-row="0" style="display: none;">
                                                        <i class="fas fa-info"></i>
                                                    </button>
                                                </div>
                </td>
                <td>
                    <input type="text" class="form-control subtotal" id="subtotal_${rowCount}" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

                    $('#tabelDetail tbody').append(newRow);

                    // Reinit select2 for new row
                    $(`#row_${rowCount} .select2`).select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#modalTambah'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });

                    rowCount++;

                    $('.btn-hapus').prop('disabled', false);
                });

                // Add new row function for Edit modal
                $('#tambahBarisEdit').click(function() {
                    let newRow = `
            <tr id="edit_row_${editRowCount}">
                <td>
                    <select class="form-control select2 edit-barang-select" name="barang_id[]" data-row="${editRowCount}" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barang as $item)
                        <option value="{{ $item->id }}">{{ $item->nm_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control edit-stok" id="edit_stok_${editRowCount}" readonly>
                </td>
                <td>
                    <input type="number" class="form-control edit-jumlah" name="jumlah[]" id="edit_jumlah_${editRowCount}" min="1" data-row="${editRowCount}" required>
                </td>
                <td>
    <div class="input-group">
        <input type="text" class="form-control edit-harga" id="edit_harga_${editRowCount}" readonly>
        <div class="input-group-append" style="margin-left:3px; margin-top:3px">
            <button type="button" class="btn btn-info btn-sm btn-riwayat-harga"
                    data-barang-id="" data-row="${editRowCount}" style="display: none;">
                <i class="fas fa-info"></i>
            </button>
        </div>
    </div>
</td>
                <td>
                    <input type="text" class="form-control edit-subtotal" id="edit_subtotal_${editRowCount}" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus-edit">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

                    $('#edit_detail_body').append(newRow);

                    // Reinit select2 for new row
                    $(`#edit_row_${editRowCount} .select2`).select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#modalEdit'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });

                    editRowCount++;

                    $('.btn-hapus-edit').prop('disabled', false);
                });

                // Event when selecting barang in Add modal
                $(document).on('change', '.barang-select', function() {
                    let row = $(this).data('row');
                    let barangId = $(this).val();

                    if (barangId) {
                        $.ajax({
                            url: "{{ url('/dashboard/barangkeluar/get-barang') }}/" + barangId,

                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                console.log("Data barang diterima:", data);
                                $(`#stok_${row}`).val(data.stok);
                                $(`#harga_${row}`).val(formatRupiah(data.harga));
                                $(`#jumlah_${row}`).attr('max', data.stok);
                                $(`#jumlah_${row}`).val('');
                                $(`#subtotal_${row}`).val('');
                                hitungTotal();
                            },
                            error: function(xhr) {
                                console.log("Error mengambil data barang:", xhr.responseText);
                                console.log("Status:", xhr.status);
                                console.log("Response:", xhr);
                                alert("Gagal mengambil data barang. Silahkan coba lagi.");
                            }
                        });
                    } else {
                        $(`#stok_${row}`).val('');
                        $(`#harga_${row}`).val('');
                        $(`#jumlah_${row}`).val('');
                        $(`#subtotal_${row}`).val('');
                        hitungTotal();
                    }
                });

                // Event when selecting barang in Edit modal
                $(document).on('change', '.edit-barang-select', function() {
                    let row = $(this).data('row');
                    let barangId = $(this).val();

                    if (barangId) {
                        $.ajax({
                            url: "{{ url('/dashboard/barangkeluar/get-barang') }}/" + barangId,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                $(`#edit_stok_${row}`).val(data.stok);
                                $(`#edit_harga_${row}`).val(formatRupiah(data.harga));
                                $(`#edit_jumlah_${row}`).attr('max', data.stok);
                                $(`#edit_jumlah_${row}`).val('');
                                $(`#edit_subtotal_${row}`).val('');
                                hitungTotalEdit();
                            },
                            error: function(xhr) {
                                console.log("Error mengambil data barang:", xhr.responseText);
                                alert("Gagal mengambil data barang. Silahkan coba lagi.");
                            }
                        });
                    } else {
                        $(`#edit_stok_${row}`).val('');
                        $(`#edit_harga_${row}`).val('');
                        $(`#edit_jumlah_${row}`).val('');
                        $(`#edit_subtotal_${row}`).val('');
                        hitungTotalEdit();
                    }
                });

                // Event input jumlah in Add modal
                $(document).on('input', '.jumlah', function() {
                    let row = $(this).data('row');
                    let jumlah = parseFloat($(this).val()) || 0;
                    let harga = parseFloat($(`#harga_${row}`).val().replace(/[^\d]/g, '')) || 0;
                    let stok = parseFloat($(`#stok_${row}`).val()) || 0;

                    if (jumlah > stok) {
                        alert('Jumlah tidak boleh melebihi stok tersedia!');
                        $(this).val(stok);
                        jumlah = stok;
                    }

                    let subtotal = jumlah * harga;
                    $(`#subtotal_${row}`).val(formatRupiah(subtotal));

                    hitungTotal();
                });


                // Event input jumlah in Edit modal
                $(document).on('input', '.edit-jumlah', function() {
                    let row = $(this).data('row');
                    let jumlah = parseFloat($(this).val()) || 0;
                    let harga = parseFloat($(`#edit_harga_${row}`).val().replace(/[^\d]/g, '')) || 0;

                    // Hitung subtotal
                    let subtotal = jumlah * harga;
                    $(`#edit_subtotal_${row}`).val(formatRupiah(subtotal));

                    hitungTotalEdit(); // Update total
                });


                // Delete row in Add modal
                $(document).on('click', '.btn-hapus', function() {
                    $(this).closest('tr').remove();
                    hitungTotal();

                    if ($('#tabelDetail tbody tr').length === 1) {
                        $('.btn-hapus').prop('disabled', true);
                    }
                });

                // Delete row in Edit modal
                $(document).on('click', '.btn-hapus-edit', function() {
                    $(this).closest('tr').remove();
                    hitungTotalEdit();

                    if ($('#edit_detail_body tr').length === 1) {
                        $('.btn-hapus-edit').prop('disabled', true);
                    }
                });

                // Calculate total for Add modal
                function hitungTotal() {
                    let total = 0;
                    $('.subtotal').each(function() {
                        let subtotal = $(this).val().replace(/[^\d]/g, '');
                        if (subtotal) {
                            total += parseFloat(subtotal);
                        }
                    });
                    $('#total_all').val(formatRupiah(total));

                    if ($('#total_numeric').length > 0) {
                        $('#total_numeric').val(total);
                    } else {
                        $('#formBrgKeluar').append(
                            '<input type="hidden" id="total_numeric" name="total" value="' + total + '">');
                    }
                }

                // Calculate total for Edit modal
                function hitungTotalEdit() {
                    let total = 0;
                    $('.edit-subtotal').each(function() {
                        let subtotal = $(this).val().replace(/[^\d]/g, '');
                        if (subtotal) {
                            total += parseFloat(subtotal);
                        }
                    });
                    $('#edit_total_all').val(formatRupiah(total));

                    if ($('#edit_total_numeric').length > 0) {
                        $('#edit_total_numeric').val(total);
                    } else {
                        $('#formEditBrgKeluar').append(
                            '<input type="hidden" id="edit_total_numeric" name="total" value="' + total + '">');
                    }
                }

                // Reset form
                $('form').on('reset', function(e) {
                    setTimeout(function() {
                        $('select.select2').val('').trigger('change');
                        hitungTotal();
                    }, 10);
                });

                // Modal tambah shown initialization
                $('#modalTambah').on('shown.bs.modal', function() {
                    @if (isset($no_do))
                        $('#no_do').val("{{ $no_do }}");
                    @endif

                    $('#total_all').val('');
                    $('.jumlah').val('');
                    $('.subtotal').val('');
                    hitungTotal();
                });

                // Form submit validation for Add modal
                $('#formBrgKeluar').submit(function(e) {
                    let isValid = true;
                    let errorMessage = '';

                    if ($('.barang-select').filter(function() {
                            return this.value !== '';
                        }).length === 0) {
                        isValid = false;
                        errorMessage = 'Harap pilih minimal satu barang!';
                    }

                    $('.jumlah').each(function() {
                        let row = $(this).data('row');
                        let barangId = $(`#row_${row} .barang-select`).val();

                        if (barangId && ($(this).val() === '' || parseFloat($(this).val()) <= 0)) {
                            isValid = false;
                            errorMessage = 'Harap isi jumlah untuk semua barang yang dipilih!';
                            return false;
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        alert(errorMessage);
                    }
                });

                // Form submit validation for Edit modal
                $('#formEditBrgKeluar').submit(function(e) {
                    let isValid = true;
                    let errorMessage = '';

                    if ($('.edit-barang-select').filter(function() {
                            return this.value !== '';
                        }).length === 0) {
                        isValid = false;
                        errorMessage = 'Harap pilih minimal satu barang!';
                    }

                    $('.edit-jumlah').each(function() {
                        let row = $(this).data('row');
                        let barangId = $(`#edit_row_${row} .edit-barang-select`).val();

                        if (barangId && ($(this).val() === '' || parseFloat($(this).val()) <= 0)) {
                            isValid = false;
                            errorMessage = 'Harap isi jumlah untuk semua barang yang dipilih!';
                            return false;
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        alert(errorMessage);
                    }
                });

                // Edit button click handler
                $(document).on('click', '.btn-edit', function() {
                    let id = $(this).data('id');

                    // Clear existing rows in edit modal
                    $('#edit_detail_body').empty();
                    editRowCount = 0;

                    // Set form action URL
                    $('#formEditBrgKeluar').attr('action', `{{ url('/dashboard/barangkeluar') }}/${id}`);

                    // Get data from server
                    $.ajax({
                        url: `{{ url('/dashboard/barangkeluar/${id}/edit-json') }}`,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            console.log("Data edit diterima:", response);

                            // Populate form fields
                            $('#edit_no_po').val(response.barangKeluar.no_po);
                            $('#edit_no_do').val(response.barangKeluar.no_do);
                            $('#edit_tgl_keluar').val(response.barangKeluar.tgl_keluar);
                            $('#edit_keterangan').val(response.barangKeluar.keterangan);

                            // Set customer dropdown
                            $('#edit_customer_id').val(response.barangKeluar.customer_id).trigger(
                                'change');

                            // Add detail rows
                            if (response.details && response.details.length > 0) {
                                response.details.forEach(function(detail, index) {
                                    addDetailRowEdit(detail, index);
                                });

                                // Enable delete buttons if more than one row
                                if (response.details.length > 1) {
                                    $('.btn-hapus-edit').prop('disabled', false);
                                } else {
                                    $('.btn-hapus-edit').prop('disabled', true);
                                }
                            }

                            hitungTotalEdit();
                            $('#modalEdit').modal('show');
                        },
                        error: function(xhr) {
                            console.log("Error mengambil data:", xhr.responseText);
                            alert("Gagal mengambil data barang keluar. Silahkan coba lagi.");
                        }
                    });
                });

                // Function to add detail row in edit modal
                // Function to add detail row in edit modal
                function addDetailRowEdit(detail, index) {
                    let subtotal = detail.jumlah * detail.harga; // Hitung subtotal
                    let row = `
    <tr id="edit_row_${index}">
        <td>
            <select class="form-control select2 edit-barang-select" name="barang_id[]" data-row="${index}" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($barang as $item)
                <option value="{{ $item->id }}" ${detail.barang_id == {{ $item->id }} ? 'selected' : ''}>
                    {{ $item->nm_barang }}
                </option>
                @endforeach
            </select>
            <input type="hidden" name="detail_id[]" value="${detail.id || ''}">
        </td>
        <td>
            <input type="text" class="form-control edit-stok" id="edit_stok_${index}" value="${detail.stok_tersedia || 0}" readonly>
        </td>
        <td>
            <input type="number" class="form-control edit-jumlah" name="jumlah[]" id="edit_jumlah_${index}" 
                min="1" data-row="${index}" value="${detail.jumlah}" data-original="${detail.jumlah}" required>
        </td>
        <td>
            <div class="input-group">
                <input type="text" class="form-control edit-harga" id="edit_harga_${index}" 
               value="${formatRupiah(detail.harga)}" readonly>
                <div class="input-group-append" style="margin-left:3px; margin-top:3px">
                    <button type="button" class="btn btn-info btn-sm btn-riwayat-harga"
                    data-barang-id="${detail.barang_id}" data-row="${index}">
                <i class="fas fa-info"></i>
                    </button>
        </div>
            </div>
        </td>
        <td>
            <input type="text" class="form-control edit-subtotal" id="edit_subtotal_${index}" 
                value="${formatRupiah(subtotal)}" readonly>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-danger btn-hapus-edit">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
    `;

                    $('#edit_detail_body').append(row);

                    // Initialize select2 for this row
                    $(`#edit_row_${index} .select2`).select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#modalEdit'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });

                    editRowCount = index + 1;
                }

                // Initialize select2 for this row
                $(`#edit_row_${index} .select2`).select2({
                    width: '100%',
                    placeholder: '-- Pilih Barang --',
                    dropdownParent: $('#modalEdit'),
                    allowClear: true,
                    minimumResultsForSearch: 0
                });

                editRowCount = index + 1;

                
            }
            );
            // Handle date validation
            // Date validation elements
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const endDateHelp = document.getElementById('endDateHelp');
            const dateValidationAlert = document.getElementById('dateValidationAlert');

            if (startDateInput && endDateInput) {
                // Initial setup
                if (startDateInput.value) {
                    endDateInput.min = startDateInput.value;
                }

                // Update min attribute and help text whenever start date changes
                startDateInput.addEventListener('change', function() {
                    if (this.value) {
                        // Set min attribute on end date input
                        endDateInput.min = this.value;

                        // Update help text
                        endDateHelp.textContent = 'Harus setelah atau sama dengan ' +
                            new Date(this.value).toLocaleDateString('id-ID');

                        // If end date is now invalid, automatically update it
                        if (endDateInput.value && endDateInput.value < this.value) {
                            endDateInput.value = this.value;

                            // Show a temporary message
                            showTemporaryMessage(
                                'Tanggal akhir disesuaikan karena sebelumnya lebih awal dari tanggal mulai',
                                'warning'
                            );
                        }
                    } else {
                        // Reset if start date is cleared
                        endDateInput.min = '';
                        endDateHelp.textContent = 'Pilih tanggal akhir';
                    }
                });

                // Visual validation when end date changes
                endDateInput.addEventListener('change', function() {
                    if (startDateInput.value && this.value) {
                        if (this.value < startDateInput.value) {
                            this.value = startDateInput.value;
                            showTemporaryMessage(
                                'Tanggal akhir tidak boleh lebih awal dari tanggal mulai',
                                'danger'
                            );
                        }
                    }
                });

                // Form validation
                document.getElementById('dateRangeForm').addEventListener('submit', function(event) {
                    // Clear any existing alerts
                    dateValidationAlert.style.display = 'none';
                    dateValidationAlert.innerHTML = '';

                    // Check if both dates are provided
                    if (!startDateInput.value || !endDateInput.value) {
                        event.preventDefault();
                        showTemporaryMessage(
                            'Tanggal awal dan akhir harus diisi',
                            'danger'
                        );
                        return;
                    }

                    // Validate date range
                    if (endDateInput.value < startDateInput.value) {
                        event.preventDefault();
                        showTemporaryMessage(
                            'Tanggal akhir tidak boleh lebih awal dari tanggal mulai',
                            'danger'
                        );
                    }
                });
            }

            // Helper function to show temporary messages
            function showTemporaryMessage(message, type = 'danger') {
                if (dateValidationAlert) {
                    // Create alert
                    dateValidationAlert.innerHTML =
                        `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
                    dateValidationAlert.style.display = 'block';

                    // Auto hide after 5 seconds
                    setTimeout(() => {
                        $(dateValidationAlert).find('.alert').alert('close');
                    }, 5000);
                }
            }
        </script>

        {{-- Riwayat Harga --}}
        <script>
            $('.btn-secondary').on('click', function() {
                $('#modalRiwayatHarga').modal('hide'); // Explicitly hide the modal
            });


            $(document).ready(function() {
                // Event handler untuk tombol riwayat harga
                $(document).on('click', '.btn-riwayat-harga', function() {
                    const barangId = $(this).data('barang-id');
                    if (!barangId) {
                        Swal.fire('Error', 'ID Barang tidak ditemukan', 'error');
                        return;
                    }

                    showRiwayatHarga(barangId);
                });

                // Fungsi untuk menampilkan modal riwayat harga
                function showRiwayatHarga(barangId) {
                    // Reset modal state
                    resetModalState();

                    // Show modal dan loading
                    $('#modalRiwayatHarga').modal('show');
                    $('#loading-riwayat').show();
                    $('#empty-riwayat').hide();
                    $('.tab-content').hide();

                    // Ajax request
                    $.ajax({
                        url: '/dashboard/barangkeluar/get-barang/' + barangId +
                            '/riwayat-harga', // Route untuk BarangkeluarController
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            console.log('Ajax response:', response); // Debug log
                            if (response.success) {
                                populateRiwayatModal(response);
                            } else {
                                showEmptyState();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching riwayat harga:', error);
                            console.error('Response:', xhr.responseText); // Debug log
                            Swal.fire('Error', 'Gagal memuat data riwayat harga', 'error');
                            $('#modalRiwayatHarga').modal('hide');
                        },
                        complete: function() {
                            $('#loading-riwayat').hide();
                        }
                    });
                }

                // Fungsi untuk reset modal state
                function resetModalState() {
                    // Clear previous data
                    $('#tabelRiwayatTransaksi tbody').empty();
                    $('#tabelRiwayatAverage tbody').empty();

                    // Reset info
                    $('#info-nama-barang').text('-');
                    $('#info-stok-current').text('-');
                    $('#info-avg-current').text('-');

                    // Reset total di tfoot
                    $('#total-qty').text('0');
                    $('#total-value').text('Rp 0');

                    // Reset tabs to first tab
                    $('.nav-tabs .nav-link').removeClass('active');
                    $('.tab-pane').removeClass('show active');
                    $('#transaksi-tab').addClass('active');
                    $('#transaksi').addClass('show active');

                    // Hide states
                    $('#loading-riwayat').hide();
                    $('#empty-riwayat').hide();
                    $('.tab-content').show();
                }

                // Fungsi untuk mengisi data ke modal
                function populateRiwayatModal(data) {
                    console.log('Data received:', data); // Debug log

                    // Set info barang
                    $('#info-nama-barang').text(data.barang.nama);
                    $('#info-stok-current').text(formatNumber(data.barang.stok_current));
                    $('#info-avg-current').text('Rp ' + formatNumber(data.average_cost_current));

                    // Populate riwayat transaksi dan hitung total
                    if (data.riwayat_transaksi && data.riwayat_transaksi.length > 0) {
                        let transaksiHtml = '';
                        let totalQty = 0;
                        let totalValue = 0;

                        data.riwayat_transaksi.forEach(function(item) {
                            transaksiHtml += `
                <tr>
                    <td>${item.tanggal_formatted}</td>
                    <td>${item.no_po}</td>
                    <td class="text-right">${formatNumber(item.qty)}</td>
                    <td class="text-right">Rp ${formatNumber(item.harga_satuan)}</td>
                    <td class="text-right">Rp ${formatNumber(item.total_value)}</td>
                </tr>
            `;

                            // Akumulasi total
                            totalQty += parseFloat(item.qty) || 0;
                            totalValue += parseFloat(item.total_value) || 0;
                        });

                        // Set HTML tbody
                        $('#tabelRiwayatTransaksi tbody').html(transaksiHtml);

                        // Update tfoot dengan total
                        $('#total-qty').text(formatNumber(totalQty));
                        $('#total-value').text('Rp ' + formatNumber(totalValue));

                    } else {
                        $('#tabelRiwayatTransaksi tbody').html(
                            '<tr><td colspan="5" class="text-center text-muted">Tidak ada data transaksi</td></tr>'
                        );

                        // Reset total di tfoot
                        $('#total-qty').text('0');
                        $('#total-value').text('Rp 0');
                    }

                    // Show tab content and hide empty state
                    $('.tab-content').show();
                    $('#empty-riwayat').hide();

                    // Show active tab
                    $('.tab-content .tab-pane.active').show();
                }

                // Fungsi untuk menampilkan empty state
                function showEmptyState() {
                    $('#empty-riwayat').show();
                    $('.tab-content').hide();
                }

                // Event handler untuk modal close
                $('#modalRiwayatHarga').on('hidden.bs.modal', function() {
                    console.log('Modal closed'); // Debug log
                    resetModalState();
                });

                // Pastikan jQuery dan Bootstrap sudah dimuat dengan benar
                $(document).ready(function() {
                    // Test Bootstrap modal functionality
                    if (typeof $.fn.modal === 'undefined') {
                        console.error('Bootstrap modal plugin not loaded!');
                    }
                    if (typeof $.fn.tab === 'undefined') {
                        console.error('Bootstrap tab plugin not loaded!');
                    }
                });

                // Update existing barang select change handler
                $(document).on('change', '.barang-select', function() {
                    const row = $(this).data('row');
                    const barangId = $(this).val();

                    if (barangId) {
                        // Existing code untuk get data barang...
                        $.ajax({
                            url: '/dashboard/barangkeluar/get-barang/' +
                                barangId, // Route existing BarangkeluarController
                            method: 'GET',
                            dataType: 'json',
                            success: function(response) {

                                // Show tombol info dan set barang-id
                                const btnInfo = $(`#row_${row} .btn-riwayat-harga`);
                                btnInfo.data('barang-id', barangId);
                                btnInfo.show();

                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                // Hide tombol info jika error
                                $(`#row_${row} .btn-riwayat-harga`).hide();
                            }
                        });
                    } else {
                        // Reset fields dan hide tombol info
                        $(`#row_${row} .btn-riwayat-harga`).hide();
                    }
                });

                // Helper function untuk format number
                function formatNumber(num) {
                    if (num === null || num === undefined || num === '') return '0';
                    return parseFloat(num).toLocaleString('id-ID');
                }

            });
        </script>

        <script>
            $(document).ready(function() {
                // Event listener untuk perubahan tanggal
                $(document).on('change', '#tgl_keluar', function() {
                    var tanggalKeluar = $(this).val();
                    if (tanggalKeluar) {
                        generateDoNumber(tanggalKeluar);
                    }
                });

                // Load initial DO number
                var initialDate = $('#tgl_keluar').val();
                if (initialDate) {
                    generateDoNumber(initialDate);
                }

                function generateDoNumber(tanggal) {
                    $.ajax({
                        url: "{{ route('generate-do-number') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            'tgl_keluar': tanggal,
                            '_token': "{{ csrf_token() }}"
                        },
                        success: function(data) {
                            if (data.no_do) {
                                $('#no_do').val(data.no_do);
                            } else {
                                console.error('No DO number in response');
                            }
                        },
                    });
                }
            });
        </script>
    @endpush
@endsection
